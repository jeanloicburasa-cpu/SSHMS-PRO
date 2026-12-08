<?php

class SaleController extends Controller
{
    private $saleModel;
    private $saleItemModel;
    private $customerModel;
    private $productModel;
    private $paymentModel;
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->saleModel = new Sale();
        $this->saleItemModel = new SaleItem();
        $this->customerModel = new Customer();
        $this->productModel = new Product();
        $this->paymentModel = new Payment();
        $this->activityLog = new ActivityLog();
    }

    public function index()
    {
        $sales = $this->saleModel->all();

        $this->view('sales/index', [
            'page_title' => 'Sales',
            'sales' => $sales
        ]);
    }

    public function create()
    {
        $customers = $this->customerModel->all();
        $products = $this->productModel->all();
        $saleNo = "SAL-" . date("YmdHis");

        $this->view('sales/create', [
            'page_title' => 'New Sale',
            'customers' => $customers,
            'products' => $products,
            'saleNo' => $saleNo
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=sales");
            exit;
        }

        verify_csrf();

        if (empty($_POST['product_id']) || !is_array($_POST['product_id'])) {
            $_SESSION['error'] = 'No products selected.';
            header("Location: " . BASE_URL . "index.php?action=create_sale");
            exit;
        }

        try {
            global $pdo;
            $pdo->beginTransaction();

            $saleNo = trim($_POST['sale_no'] ?? '');
            $customerId = (int)($_POST['customer_id'] ?? 0);
            $saleDate = trim($_POST['sale_date'] ?? '');
            $paymentMethod = $_POST['payment_method'] ?? 'Cash';
            $dueDate = trim($_POST['due_date'] ?? '');
            $notes = trim($_POST['notes'] ?? '');

            if ($saleNo === '') throw new Exception('Sale number is required.');
            if ($customerId <= 0 || !$this->customerModel->find($customerId)) {
                throw new Exception('A valid customer is required for every sale.');
            }
            if ($saleDate === '') $saleDate = date('Y-m-d');
            if (!in_array($paymentMethod, ['Cash', 'MoMo', 'Bank'], true)) {
                throw new Exception('Invalid payment method.');
            }
            if ($dueDate !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dueDate)) {
                throw new Exception('Invalid due date.');
            }

            $productIds = $_POST['product_id'];
        
            $productIds = $_POST['product_id'];
$quantities = $_POST['quantity'] ?? [];
$sellingPrices = $_POST['selling_price'] ?? [];

if (!is_array($quantities) || !is_array($sellingPrices)) {
    throw new Exception('Invalid product information submitted.');
}

$subtotal = 0.0;
$items = [];



            foreach ($productIds as $key => $rawProductId) {
                $productId = (int)$rawProductId;
                $quantity = isset($quantities[$key]) ? (int)$quantities[$key] : 0;

                if ($productId <= 0 || $quantity <= 0) {
                    throw new Exception('Every product row must have a valid product and quantity.');
                }

                $product = $this->productModel->find($productId);
                if (!$product || ($product['status'] ?? '') !== 'Active') {
                    throw new Exception('One of the selected products is not available.');
                }

                if ((int)$product['stock'] < $quantity) {
                    throw new Exception('Insufficient stock for ' . $product['product_name'] . '.');
                }

if (
    !isset($sellingPrices[$key]) ||
    !is_numeric($sellingPrices[$key])
) {
    throw new Exception('Please enter a valid selling price for every product.');
}

$price = round((float)$sellingPrices[$key], 2);

if (!is_finite($price) || $price < 0) {
    throw new Exception('Selling price cannot be negative.');
}

$lineTotal = round($price * $quantity, 2);

                $subtotal += $lineTotal;

                $items[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'selling_price' => $price,
                    'total' => $lineTotal
                ];
            }

            $discount = isset($_POST['discount']) && is_numeric($_POST['discount'])
                ? (float)$_POST['discount'] : 0.0;
            if ($discount < 0 || $discount > $subtotal) {
                throw new Exception('Discount must be between 0 and the subtotal.');
            }

            $totalAmount = round($subtotal - $discount, 2);
            $amountPaid = isset($_POST['amount_paid']) && is_numeric($_POST['amount_paid'])
                ? (float)$_POST['amount_paid'] : 0.0;
            $amountPaid = round($amountPaid, 2);

            if ($amountPaid < 0 || $amountPaid > $totalAmount) {
                throw new Exception('Amount paid cannot be negative or greater than the invoice total.');
            }

            $balance = round($totalAmount - $amountPaid, 2);
            $status = $amountPaid >= $totalAmount ? 'PAID' : ($amountPaid > 0 ? 'PARTIALLY_PAID' : 'UNPAID');

            if ($balance > 0 && $dueDate === '') {
                throw new Exception('Please enter a due date when the sale is not fully paid.');
            }

            $attachment = $this->prepareInvoiceAttachment('invoice_attachment');
            if (!$attachment['ok']) throw new Exception($attachment['error']);

            $saleId = $this->saleModel->create([
                'sale_no' => $saleNo,
                'customer_id' => $customerId,
                'user_id' => $_SESSION['user']['id'],
                'sale_date' => $saleDate . ' ' . date('H:i:s'),
                'due_date' => $balance > 0 ? $dueDate : null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'total_amount' => $totalAmount,
                'payment_method' => $paymentMethod,
                'notes' => $notes,
                'invoice_attachment' => $attachment['filename'],
                'payment_status' => $status
            ]);

            if (!$saleId) throw new Exception('Sale could not be created.');

            foreach ($items as $item) {
                if (!$this->saleItemModel->create([
                    'sale_id' => $saleId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'selling_price' => $item['selling_price'],
                    'total' => $item['total']
                ])) {
                    throw new Exception('Sale item could not be created.');
                }

                if (!$this->productModel->decreaseStock($item['product_id'], $item['quantity'])) {
                    throw new Exception('Could not update product stock.');
                }
            }

            if ($amountPaid > 0) {
                $paymentId = $this->paymentModel->create([
                    'sale_id' => $saleId,
                    'user_id' => $_SESSION['user']['id'],
                    'payment_date' => date('Y-m-d H:i:s'),
                    'amount' => $amountPaid,
                    'payment_method' => $paymentMethod,
                    'reference' => trim($_POST['payment_reference'] ?? '') ?: null,
                    'notes' => 'Initial payment with invoice'
                ]);
                if (!$paymentId) throw new Exception('Initial payment could not be recorded.');
            }

            if ($attachment['has_file'] && !$this->moveInvoiceAttachment($attachment['tmp_name'], $attachment['filename'])) {
                throw new Exception('Invoice attachment could not be saved.');
            }

            $pdo->commit();

            $this->logActivity('Create Sale', 'Sales', 'created sale "' . $saleNo . '".');
            $_SESSION['success'] = 'Sale created successfully.';
            header("Location: " . BASE_URL . "index.php?action=invoice_sale&id=" . $saleId);
            exit;
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            $_SESSION['error'] = $e->getMessage();
            header("Location: " . BASE_URL . "index.php?action=create_sale");
            exit;
        }
    }

    public function invoice()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid sale ID.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        $sale = $this->saleModel->find($id);
        if (!$sale) {
            $_SESSION['error'] = 'Sale not found.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        $items = $this->saleItemModel->getItems($id);
        $payments = $this->paymentModel->forSale($id);

        $this->view('sales/view', [
            'page_title' => 'Invoice',
            'sale' => $sale,
            'items' => $items,
            'payments' => $payments
        ]);
    }

    public function print()
    {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);
        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid sale ID.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        $sale = $this->saleModel->find($id);
        if (!$sale) {
            $_SESSION['error'] = 'Sale not found.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        $this->view('sales/print', [
            'sale' => $sale,
            'items' => $this->saleItemModel->getItems($id)
        ]);
    }

    public function recordPayment()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        verify_csrf();

        $saleId = (int)($_POST['sale_id'] ?? 0);
        $sale = $this->saleModel->find($saleId);
        if (!$sale) {
            $_SESSION['error'] = 'Sale not found.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        $amount = isset($_POST['amount']) && is_numeric($_POST['amount']) ? round((float)$_POST['amount'], 2) : 0;
        $balance = max(0, round((float)$sale['balance_amount'], 2));
        $method = $_POST['payment_method'] ?? 'Cash';

        if ($amount <= 0 || $amount > $balance) {
            $_SESSION['error'] = 'Payment must be greater than zero and cannot exceed the remaining balance.';
            header("Location: " . BASE_URL . "index.php?action=invoice_sale&id=" . $saleId); exit;
        }
        if (!in_array($method, ['Cash', 'MoMo', 'Bank'], true)) {
            $_SESSION['error'] = 'Invalid payment method.';
            header("Location: " . BASE_URL . "index.php?action=invoice_sale&id=" . $saleId); exit;
        }

        try {
            global $pdo;
            $pdo->beginTransaction();

            $paymentId = $this->paymentModel->create([
                'sale_id' => $saleId,
                'user_id' => $_SESSION['user']['id'],
                'payment_date' => date('Y-m-d H:i:s'),
                'amount' => $amount,
                'payment_method' => $method,
                'reference' => trim($_POST['reference'] ?? '') ?: null,
                'notes' => trim($_POST['notes'] ?? '') ?: null
            ]);
            if (!$paymentId) throw new Exception('Payment could not be recorded.');

            $newPaid = round((float)$sale['paid_amount'] + $amount, 2);
            $newBalance = max(0, round((float)$sale['total_amount'] - $newPaid, 2));
            $status = $newBalance <= 0 ? 'PAID' : ($newPaid > 0 ? 'PARTIALLY_PAID' : 'UNPAID');
            if ($newBalance > 0 && !empty($sale['due_date']) && $sale['due_date'] < date('Y-m-d')) $status = 'OVERDUE';
            $this->saleModel->updatePaymentStatus($saleId, $status);

            $pdo->commit();

            $this->logActivity('Record Payment', 'Sales', 'recorded payment of ' . number_format($amount, 2) . ' RWF for sale "' . $sale['sale_no'] . '".');
            $_SESSION['success'] = 'Payment recorded successfully.';
            header("Location: " . BASE_URL . "index.php?action=invoice_sale&id=" . $saleId); exit;
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            $_SESSION['error'] = $e->getMessage();
            header("Location: " . BASE_URL . "index.php?action=invoice_sale&id=" . $saleId); exit;
        }
    }

    public function paymentReceipt()
    {
        $paymentId = (int)($_GET['payment_id'] ?? 0);
        if ($paymentId <= 0) {
            $_SESSION['error'] = 'Invalid payment ID.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        global $pdo;
        $stmt = $pdo->prepare("SELECT sp.*, s.sale_no, s.total_amount, c.customer_name, c.phone, u.full_name FROM sale_payments sp JOIN sales s ON s.id=sp.sale_id LEFT JOIN customers c ON c.id=s.customer_id LEFT JOIN users u ON u.id=sp.user_id WHERE sp.id=?");
        $stmt->execute([$paymentId]);
        $payment = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$payment) {
            $_SESSION['error'] = 'Payment not found.';
            header("Location: " . BASE_URL . "index.php?action=sales"); exit;
        }

        $paidAfter = $this->paymentModel->totalForSale($payment['sale_id']);
        $payment['paid_after'] = $paidAfter;
        $payment['balance_after'] = max(0, (float)$payment['total_amount'] - $paidAfter);
        $this->view('sales/payment_receipt', ['payment' => $payment]);
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=sales");
            exit;
        }

        verify_csrf();
        AuthMiddleware::admin();

        $id = (int)($_POST['id'] ?? 0);
        $sale = $this->saleModel->find($id);

        if (!$sale) {
            $_SESSION['error'] = 'Sale not found.';
            header("Location: " . BASE_URL . "index.php?action=sales");
            exit;
        }

        try {
            global $pdo;
            $pdo->beginTransaction();

            // Restore stock before removing the transaction.
            foreach ($this->saleItemModel->getItems($id) as $item) {
                if (!$this->productModel->increaseStock($item['product_id'], $item['quantity'])) {
                    throw new Exception('Could not restore product stock.');
                }
            }

            // sale_payments uses RESTRICT, so payment records must be removed
            // explicitly before the sale itself can be deleted. This action is
            // restricted to administrators and is recorded in the activity log.
            $stmt = $pdo->prepare('DELETE FROM sale_payments WHERE sale_id = ?');
            $stmt->execute([$id]);

            $this->saleItemModel->deleteBySale($id);

            if (!$this->saleModel->delete($id)) {
                throw new Exception('Sale could not be deleted.');
            }

            $pdo->commit();

            // Remove the optional uploaded invoice attachment if it exists.
            if (!empty($sale['invoice_attachment'])) {
                $attachment = APP_PATH . '../public/uploads/invoices/' . basename($sale['invoice_attachment']);
                if (is_file($attachment)) {
                    @unlink($attachment);
                }
            }

            $this->logActivity(
                'Delete Sale',
                'Sales',
                'deleted sale "' . $sale['sale_no'] . '" and its payment history.'
            );

            $_SESSION['success'] = 'Sale deleted successfully and stock was restored.';
        } catch (Exception $e) {
            if (isset($pdo) && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $_SESSION['error'] = $e->getMessage();
        }

        header("Location: " . BASE_URL . "index.php?action=sales");
        exit;
    }

    private function prepareInvoiceAttachment($field)
    {
        if (empty($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return ['ok' => true, 'has_file' => false, 'filename' => null, 'tmp_name' => null];
        }
        $file = $_FILES[$field];
        if (($file['error'] ?? UPLOAD_ERR_OK) !== UPLOAD_ERR_OK) return ['ok'=>false,'error'=>'Invoice attachment upload failed.'];
        if (($file['size'] ?? 0) > 5 * 1024 * 1024) return ['ok'=>false,'error'=>'Invoice attachment must be 5 MB or smaller.'];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowed = [
            'application/pdf'=>'pdf', 'image/jpeg'=>'jpg', 'image/png'=>'png', 'image/webp'=>'webp'
        ];
        if (!isset($allowed[$mime])) return ['ok'=>false,'error'=>'Only PDF, JPG, PNG, and WEBP invoice attachments are allowed.'];

        $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];
        return ['ok'=>true,'has_file'=>true,'filename'=>$filename,'tmp_name'=>$file['tmp_name']];
    }

    private function moveInvoiceAttachment($tmpName, $filename)
    {
        $directory = ROOT_PATH . 'public/uploads/invoices';
        if (!is_dir($directory) && !mkdir($directory, 0755, true)) return false;
        return move_uploaded_file($tmpName, $directory . '/' . $filename);
    }

    private function logActivity($action, $module, $message)
    {
        $this->activityLog->create(
            $_SESSION['user']['id'], $action, $module,
            ucfirst($_SESSION['user']['role'] ?? 'Unknown') . ' user "' . ($_SESSION['user']['username'] ?? 'Unknown') . '" ' . $message
        );
    }
}
