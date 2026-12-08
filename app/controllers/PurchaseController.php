<?php

class PurchaseController extends Controller
{
    private $purchaseModel;
    private $supplierModel;
    private $productModel;
    private $purchaseItemModel;
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->purchaseModel = new Purchase();
        $this->supplierModel = new Supplier();
        $this->productModel = new Product();
        $this->purchaseItemModel = new PurchaseItem();
        $this->activityLog = new ActivityLog();
    }

    /*
    |--------------------------------------------------------------------------
    | PURCHASE LIST
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $purchases = $this->purchaseModel->all();

        $this->view('purchases/index', [
            'page_title' => 'Purchases',
            'purchases' => $purchases
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PURCHASE FORM
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        $suppliers = $this->supplierModel->all();
        $products = $this->productModel->all();

        $purchaseNo = "PUR-" . date("YmdHis");

        $this->view('purchases/create', [
            'page_title' => 'New Purchase',
            'suppliers' => $suppliers,
            'products' => $products,
            'purchaseNo' => $purchaseNo
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | STORE PURCHASE
    |--------------------------------------------------------------------------
    */
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        verify_csrf();

        if (
            empty($_POST['product_id']) ||
            empty($_POST['quantity']) ||
            empty($_POST['buying_price'])
        ) {
            $_SESSION['error'] =
                'Please add at least one product to the purchase.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=create_purchase"
            );
            exit;
        }

        global $pdo;

        try {
            $pdo->beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | PURCHASE NUMBER
            |--------------------------------------------------------------------------
            */
            $purchaseNo = trim(
                $_POST['purchase_no'] ?? ''
            );

            if ($purchaseNo === '') {
                throw new Exception(
                    'Purchase number is required.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | PURCHASE DATE
            |--------------------------------------------------------------------------
            */
            $purchaseDate = $_POST['purchase_date'] ?? '';

            if ($purchaseDate === '') {
                throw new Exception(
                    'Purchase date is required.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | GET FORM ARRAYS
            |--------------------------------------------------------------------------
            */
            $productIds = $_POST['product_id'];
            $quantities = $_POST['quantity'];
            $buyingPrices = $_POST['buying_price'];

            if (
                !is_array($productIds) ||
                !is_array($quantities) ||
                !is_array($buyingPrices)
            ) {
                throw new Exception(
                    'Invalid purchase items.'
                );
            }

            if (
                count($productIds) === 0 ||
                count($productIds) !== count($quantities) ||
                count($productIds) !== count($buyingPrices)
            ) {
                throw new Exception(
                    'Purchase items are incomplete.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CALCULATE TOTAL
            |--------------------------------------------------------------------------
            */
            $grandTotal = 0;

            $purchaseItems = [];

            foreach ($productIds as $key => $productId) {

                $productId = (int) $productId;

                $quantity = (float) (
                    $quantities[$key] ?? 0
                );

                $buyingPrice = (float) (
                    $buyingPrices[$key] ?? 0
                );

                if ($productId <= 0) {
                    throw new Exception(
                        'Invalid product selected.'
                    );
                }

                if ($quantity <= 0) {
                    throw new Exception(
                        'Quantity must be greater than zero.'
                    );
                }

                if ($buyingPrice < 0) {
                    throw new Exception(
                        'Buying price cannot be negative.'
                    );
                }

                $itemTotal =
                    $quantity * $buyingPrice;

                $grandTotal += $itemTotal;

                $purchaseItems[] = [
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'buying_price' => $buyingPrice,
                    'total' => $itemTotal
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE PURCHASE
            |--------------------------------------------------------------------------
            */
            $purchaseId = $this->purchaseModel->create([
                'purchase_no' => $purchaseNo,
                'supplier_id' => $_POST['supplier_id'] ?? null,
                'user_id' => $_SESSION['user']['id'],
                'purchase_date' => $purchaseDate,
                'total_amount' => $grandTotal,
                'notes' => trim(
                    $_POST['notes'] ?? ''
                )
            ]);

            if (!$purchaseId) {
                throw new Exception(
                    'Purchase could not be created.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | CREATE PURCHASE ITEMS
            |--------------------------------------------------------------------------
            */
            foreach ($purchaseItems as $item) {

                $itemResult =
                    $this->purchaseItemModel->create([
                        'purchase_id' => $purchaseId,
                        'product_id' => $item['product_id'],
                        'quantity' => $item['quantity'],
                        'buying_price' => $item['buying_price'],
                        'total' => $item['total']
                    ]);

                if (!$itemResult) {
                    throw new Exception(
                        'Purchase item could not be created.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | INCREASE PRODUCT STOCK
                |--------------------------------------------------------------------------
                */
                $stockUpdated =
                    $this->productModel->increaseStock(
                        $item['product_id'],
                        $item['quantity']
                    );

                if ($stockUpdated === false) {
                    throw new Exception(
                        'Product stock could not be updated.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT
            |--------------------------------------------------------------------------
            */
            $pdo->commit();

            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG
            |--------------------------------------------------------------------------
            */
            $this->logActivity(
                'Create Purchase',
                'Purchases',
                'created purchase "' .
                $purchaseNo .
                '".'
            );

            $_SESSION['success'] =
                'Purchase created successfully.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'Purchase creation error: ' .
                $e->getMessage()
            );

            $_SESSION['error'] =
                'Purchase could not be completed.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=create_purchase"
            );
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW PURCHASE DETAILS
    |--------------------------------------------------------------------------
    */
   public function showPurchase()
    {
        $id = isset($_GET['id'])
            ? (int) $_GET['id']
            : (
                isset($_POST['id'])
                    ? (int) $_POST['id']
                    : 0
            );

        if ($id <= 0) {

            $_SESSION['error'] =
                'Invalid purchase ID.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        $purchase =
            $this->purchaseModel->find($id);

        if (!$purchase) {

            $_SESSION['error'] =
                'Purchase not found.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        $items =
            $this->purchaseItemModel->getItems($id);

        $this->view('purchases/view', [
            'page_title' => 'Purchase Details',
            'purchase' => $purchase,
            'items' => $items
        ]);
    }
public function edit()
{
    $id = isset($_GET['id'])
        ? (int) $_GET['id']
        : (
            isset($_POST['id'])
                ? (int) $_POST['id']
                : 0
        );

    if ($id <= 0) {
        $_SESSION['error'] = 'Invalid purchase ID.';

        header(
            "Location: " . BASE_URL .
            "index.php?action=purchases"
        );
        exit;
    }

    $purchase = $this->purchaseModel->find($id);

    if (!$purchase) {
        $_SESSION['error'] = 'Purchase not found.';

        header(
            "Location: " . BASE_URL .
            "index.php?action=purchases"
        );
        exit;
    }

    $items = $this->purchaseItemModel->getItems($id);

    $suppliers = $this->supplierModel->all();

    $products = $this->productModel->all();

    $this->view('purchases/edit', [
        'page_title' => 'Edit Purchase',
        'purchase' => $purchase,
        'items' => $items,
        'suppliers' => $suppliers,
        'products' => $products
    ]);
}

public function update()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header(
            "Location: " . BASE_URL .
            "index.php?action=purchases"
        );
        exit;
    }

    verify_csrf();

    $id = isset($_POST['id'])
        ? (int) $_POST['id']
        : 0;

    if ($id <= 0) {
        $_SESSION['error'] = 'Invalid purchase ID.';

        header(
            "Location: " . BASE_URL .
            "index.php?action=purchases"
        );
        exit;
    }

    if (
        empty($_POST['product_id']) ||
        empty($_POST['quantity']) ||
        empty($_POST['buying_price'])
    ) {
        $_SESSION['error'] =
            'Please add at least one product to the purchase.';

        header(
            "Location: " . BASE_URL .
            "index.php?action=edit_purchase&id=" . $id
        );
        exit;
    }

    global $pdo;

    try {

        $pdo->beginTransaction();

        /*
        |--------------------------------------------------------------------------
        | FIND EXISTING PURCHASE
        |--------------------------------------------------------------------------
        */

        $purchase = $this->purchaseModel->find($id);

        if (!$purchase) {
            throw new Exception(
                'Purchase not found.'
            );
        }

        $purchaseNo = $purchase['purchase_no'];


        /*
        |--------------------------------------------------------------------------
        | GET NEW PURCHASE INFORMATION
        |--------------------------------------------------------------------------
        */

        $supplierId = isset($_POST['supplier_id'])
            ? (int) $_POST['supplier_id']
            : 0;

        $purchaseDate =
            trim($_POST['purchase_date'] ?? '');

        $notes =
            trim($_POST['notes'] ?? '');


        if ($supplierId <= 0) {
            throw new Exception(
                'Please select a supplier.'
            );
        }

        if ($purchaseDate === '') {
            throw new Exception(
                'Purchase date is required.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | GET NEW ITEMS
        |--------------------------------------------------------------------------
        */

        $productIds = $_POST['product_id'];

        $quantities = $_POST['quantity'];

        $buyingPrices = $_POST['buying_price'];


        if (
            !is_array($productIds) ||
            !is_array($quantities) ||
            !is_array($buyingPrices)
        ) {
            throw new Exception(
                'Invalid purchase items.'
            );
        }


        if (
            count($productIds) === 0 ||
            count($productIds) !== count($quantities) ||
            count($productIds) !== count($buyingPrices)
        ) {
            throw new Exception(
                'Purchase items are incomplete.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CALCULATE NEW TOTAL
        |--------------------------------------------------------------------------
        */

        $grandTotal = 0;

        $newItems = [];


        foreach ($productIds as $key => $productId) {

            $productId = (int) $productId;

            $quantity =
                (int) ($quantities[$key] ?? 0);

            $buyingPrice =
                (float) ($buyingPrices[$key] ?? 0);


            if ($productId <= 0) {
                throw new Exception(
                    'Invalid product selected.'
                );
            }


            if ($quantity <= 0) {
                throw new Exception(
                    'Quantity must be greater than zero.'
                );
            }


            if ($buyingPrice < 0) {
                throw new Exception(
                    'Buying price cannot be negative.'
                );
            }


            $itemTotal =
                $quantity * $buyingPrice;


            $grandTotal += $itemTotal;


            $newItems[] = [
                'product_id' => $productId,
                'quantity' => $quantity,
                'buying_price' => $buyingPrice,
                'total' => $itemTotal
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | GET OLD ITEMS
        |--------------------------------------------------------------------------
        */

        $oldItems =
            $this->purchaseItemModel->getItems($id);


        /*
        |--------------------------------------------------------------------------
        | REVERSE OLD STOCK
        |--------------------------------------------------------------------------
        */

        foreach ($oldItems as $oldItem) {

            $stockUpdated =
                $this->productModel->decreaseStock(
                    $oldItem['product_id'],
                    $oldItem['quantity']
                );


            if (!$stockUpdated) {

                throw new Exception(
                    'The purchase cannot be edited because current stock is lower than the quantity originally added by this purchase.'
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | DELETE OLD PURCHASE ITEMS
        |--------------------------------------------------------------------------
        */

        if (
            !$this->purchaseItemModel
                ->deleteByPurchase($id)
        ) {

            throw new Exception(
                'Old purchase items could not be removed.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | UPDATE PURCHASE
        |--------------------------------------------------------------------------
        */

        $updated =
            $this->purchaseModel->update($id, [
                'supplier_id' => $supplierId,
                'purchase_date' => $purchaseDate,
                'total_amount' => $grandTotal,
                'notes' => $notes
            ]);


        if (!$updated) {

            throw new Exception(
                'Purchase could not be updated.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CREATE NEW ITEMS AND ADD NEW STOCK
        |--------------------------------------------------------------------------
        */

        foreach ($newItems as $item) {

            $itemResult =
                $this->purchaseItemModel->create([
                    'purchase_id' => $id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'buying_price' => $item['buying_price'],
                    'total' => $item['total']
                ]);


            if (!$itemResult) {

                throw new Exception(
                    'Purchase item could not be created.'
                );
            }


            $stockUpdated =
                $this->productModel->increaseStock(
                    $item['product_id'],
                    $item['quantity']
                );


            if (!$stockUpdated) {

                throw new Exception(
                    'Product stock could not be updated.'
                );
            }
        }


        /*
        |--------------------------------------------------------------------------
        | COMMIT
        |--------------------------------------------------------------------------
        */

        $pdo->commit();


        /*
        |--------------------------------------------------------------------------
        | ACTIVITY LOG
        |--------------------------------------------------------------------------
        */

        $this->logActivity(
            'Edit Purchase',
            'Purchases',
            'edited purchase "' .
            $purchaseNo .
            '".'
        );


        $_SESSION['success'] =
            'Purchase updated successfully.';


        header(
            "Location: " . BASE_URL .
            "index.php?action=purchases"
        );
        exit;


    } catch (Exception $e) {

        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }


        error_log(
            'Purchase update error: ' .
            $e->getMessage()
        );


        $_SESSION['error'] =
            'Purchase could not be updated.';


        header(
            "Location: " . BASE_URL .
            "index.php?action=edit_purchase&id=" .
            $id
        );
        exit;
    }
}
    /*
    |--------------------------------------------------------------------------
    | PRINT PURCHASE
    |--------------------------------------------------------------------------
    */
    public function print()
    {
        $id = isset($_GET['id'])
            ? (int) $_GET['id']
            : (
                isset($_POST['id'])
                    ? (int) $_POST['id']
                    : 0
            );

        if ($id <= 0) {

            $_SESSION['error'] =
                'Invalid purchase ID.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        $purchase =
            $this->purchaseModel->find($id);

        if (!$purchase) {

            $_SESSION['error'] =
                'Purchase not found.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        $items =
            $this->purchaseItemModel->getItems($id);

        $this->view('purchases/print', [
            'purchase' => $purchase,
            'items' => $items
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE PURCHASE
    |--------------------------------------------------------------------------
    */
    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

            header(
                "Location: " . BASE_URL .
                "index.php?action=home"
            );
            exit;
        }

        verify_csrf();

        AuthMiddleware::admin();

        $id = isset($_POST['id'])
            ? (int) $_POST['id']
            : 0;

        if ($id <= 0) {

            $_SESSION['error'] =
                'Invalid purchase ID.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        $purchase =
            $this->purchaseModel->find($id);

        if (!$purchase) {

            $_SESSION['error'] =
                'Purchase not found.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }

        $purchaseNo =
            $purchase['purchase_no'];

        global $pdo;

        try {

            $pdo->beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | GET PURCHASE ITEMS
            |--------------------------------------------------------------------------
            */
            $items =
                $this->purchaseItemModel->getItems($id);

            /*
            |--------------------------------------------------------------------------
            | REMOVE PURCHASE QUANTITY FROM STOCK
            |--------------------------------------------------------------------------
            */
            foreach ($items as $item) {

                $stockUpdated =
                    $this->productModel->decreaseStock(
                        $item['product_id'],
                        $item['quantity']
                    );

                if (!$stockUpdated) {

                    throw new Exception(
                        'Purchase cannot be deleted because current stock is lower than the quantity that purchase originally added.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | DELETE PURCHASE ITEMS
            |--------------------------------------------------------------------------
            */
            $this->purchaseItemModel
                ->deleteByPurchase($id);

            /*
            |--------------------------------------------------------------------------
            | DELETE PURCHASE
            |--------------------------------------------------------------------------
            */
            $stmt = $pdo->prepare("
                DELETE FROM purchases
                WHERE id = ?
            ");

            $stmt->execute([$id]);

            if ($stmt->rowCount() !== 1) {

                throw new Exception(
                    'Purchase could not be deleted.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | COMMIT
            |--------------------------------------------------------------------------
            */
            $pdo->commit();

            /*
            |--------------------------------------------------------------------------
            | ACTIVITY LOG
            |--------------------------------------------------------------------------
            */
            $this->logActivity(
                'Delete Purchase',
                'Purchases',
                'deleted purchase "' .
                $purchaseNo .
                '".'
            );

            $_SESSION['success'] =
                'Purchase deleted successfully.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;

        } catch (Exception $e) {

            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }

            error_log(
                'Purchase deletion error: ' .
                $e->getMessage()
            );

            $_SESSION['error'] =
                'Purchase could not be deleted.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=purchases"
            );
            exit;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ACTIVITY LOG
    |--------------------------------------------------------------------------
    */
    private function logActivity(
        $action,
        $module,
        $message
    ) {
        $userId =
            $_SESSION['user']['id'];

        $userRole =
            $_SESSION['user']['role']
            ?? 'Unknown';

        $username =
            $_SESSION['user']['username']
            ?? 'Unknown';

        $description =
            ucfirst($userRole) .
            ' user "' .
            $username .
            '" ' .
            $message;

        $this->activityLog->create(
            $userId,
            $action,
            $module,
            $description
        );
    }
}