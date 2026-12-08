<?php

class SupplierController extends Controller
{
    private $supplierModel;
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->supplierModel = new Supplier();
        $this->activityLog = new ActivityLog();
    }

    public function index()
    {
        $suppliers = $this->supplierModel->all();

        $this->view('suppliers/index', [
            'page_title' => 'Suppliers',
            'suppliers' => $suppliers
        ]);
    }

    public function create()
    {
        $this->view('suppliers/create', [
            'page_title' => 'Add Supplier'
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        verify_csrf();

        $supplierName = trim($_POST['supplier_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        if ($supplierName === '') {
            $_SESSION['error'] = 'Supplier name is required.';
            header("Location: " . BASE_URL . "index.php?action=create_supplier");
            exit;
        }

        $result = $this->supplierModel->create([
            'supplier_name' => $supplierName,
            'phone'         => $phone,
            'email'         => $email,
            'address'       => $address
        ]);

        if (!$result) {
            $_SESSION['error'] = 'Supplier could not be created.';
            header("Location: " . BASE_URL . "index.php?action=create_supplier");
            exit;
        }

        $this->logActivity(
            'Create Supplier',
            'Suppliers',
            'created supplier "' . $supplierName . '".'
        );

        $_SESSION['success'] = 'Supplier created successfully.';

        header("Location: " . BASE_URL . "index.php?action=suppliers");
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $supplier = $this->supplierModel->find($id);

        if (!$supplier) {
            $_SESSION['error'] = 'Supplier not found.';
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $this->view('suppliers/edit', [
            'page_title' => 'Edit Supplier',
            'supplier' => $supplier
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        verify_csrf();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $existingSupplier = $this->supplierModel->find($id);

        if (!$existingSupplier) {
            $_SESSION['error'] = 'Supplier not found.';
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $supplierName = trim($_POST['supplier_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $status = trim($_POST['status'] ?? 'Active');

        if ($supplierName === '') {
            $_SESSION['error'] = 'Supplier name is required.';
            header(
                "Location: " . BASE_URL .
                "index.php?action=edit_supplier&id=" . (int)$id
            );
            exit;
        }

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            $status = 'Active';
        }

        $result = $this->supplierModel->update($id, [
            'supplier_name' => $supplierName,
            'phone'         => $phone,
            'email'         => $email,
            'address'       => $address,
            'status'        => $status
        ]);

        if (!$result) {
            $_SESSION['error'] = 'Supplier could not be updated.';
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $this->logActivity(
            'Update Supplier',
            'Suppliers',
            'updated supplier "' . $supplierName . '".'
        );

        $_SESSION['success'] = 'Supplier updated successfully.';

        header("Location: " . BASE_URL . "index.php?action=suppliers");
        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=home");
            exit;
        }

        verify_csrf();
        AuthMiddleware::admin();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $supplier = $this->supplierModel->find($id);

        if (!$supplier) {
            $_SESSION['error'] = 'Supplier not found.';
            header("Location: " . BASE_URL . "index.php?action=suppliers");
            exit;
        }

        $supplierName = $supplier['supplier_name'];

        $result = $this->supplierModel->delete($id);

        if ($result === 'inactive') {

            $this->logActivity(
                'Deactivate Supplier',
                'Suppliers',
                'marked supplier "' . $supplierName . '" as Inactive because it has purchase history.'
            );

            $_SESSION['success'] =
                'This supplier has purchase history, so it was marked as Inactive instead of being deleted.';

        } elseif ($result) {

            $this->logActivity(
                'Delete Supplier',
                'Suppliers',
                'deleted supplier "' . $supplierName . '".'
            );

            $_SESSION['success'] =
                'Supplier deleted successfully.';

        } else {

            $_SESSION['error'] =
                'Supplier could not be deleted.';
        }

        header("Location: " . BASE_URL . "index.php?action=suppliers");
        exit;
    }

    private function logActivity($action, $module, $message)
    {
        $userId = $_SESSION['user']['id'];
        $userRole = $_SESSION['user']['role'] ?? 'Unknown';
        $username = $_SESSION['user']['username'] ?? 'Unknown';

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