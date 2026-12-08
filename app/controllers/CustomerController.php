<?php

class CustomerController extends Controller
{
    private $customerModel;
    private $activityLog;
    private $saleModel;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->customerModel = new Customer();
        $this->activityLog = new ActivityLog();
        $this->saleModel = new Sale();
    }

    public function index()
    {
        $customers = $this->customerModel->all();

        $this->view('customers/index', [
            'page_title' => 'Customers',
            'customers' => $customers
        ]);
    }

    public function create()
    {
        $this->view('customers/create', [
            'page_title' => 'Add Customer'
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=customers");
            exit;
        }

        verify_csrf();

        $customerName = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Check customer name
        if ($customerName === '') {
            $_SESSION['error'] = 'Customer name is required.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=create_customer"
            );

            exit;
        }

        // Check duplicate phone number
        if ($phone !== '') {

            $existingCustomer = $this->customerModel->findByPhone($phone);

            if ($existingCustomer) {

                $_SESSION['error'] =
                    'This phone number is already registered to "' .
                    $existingCustomer['customer_name'] .
                    '".';

                header(
                    "Location: " .
                    BASE_URL .
                    "index.php?action=create_customer"
                );

                exit;
            }
        }

        // Create customer
        $result = $this->customerModel->create([
            'customer_name' => $customerName,
            'phone'         => $phone,
            'email'         => $email,
            'address'       => $address
        ]);

        if (!$result) {
            $_SESSION['error'] = 'Customer could not be created.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=create_customer"
            );

            exit;
        }

        $this->logActivity(
            'Create Customer',
            'Customers',
            'created customer "' . $customerName . '".'
        );

        $_SESSION['success'] = 'Customer created successfully.';

        header(
            "Location: " .
            BASE_URL .
            "index.php?action=customers"
        );

        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $customer = $this->customerModel->find($id);

        if (!$customer) {
            $_SESSION['error'] = 'Customer not found.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $this->view('customers/edit', [
            'page_title' => 'Edit Customer',
            'customer' => $customer
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        verify_csrf();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        // Find current customer
        $existingCustomer = $this->customerModel->find($id);

        if (!$existingCustomer) {
            $_SESSION['error'] = 'Customer not found.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $customerName = trim($_POST['customer_name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $address = trim($_POST['address'] ?? '');

        // Check customer name
        if ($customerName === '') {
            $_SESSION['error'] = 'Customer name is required.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=edit_customer&id=" .
                (int)$id
            );

            exit;
        }

        // Check duplicate phone number
        // Exclude the customer currently being edited
        if ($phone !== '') {

            $duplicateCustomer =
                $this->customerModel->findByPhoneExceptId(
                    $phone,
                    $id
                );

            if ($duplicateCustomer) {

                $_SESSION['error'] =
                    'This phone number is already registered to "' .
                    $duplicateCustomer['customer_name'] .
                    '".';

                header(
                    "Location: " .
                    BASE_URL .
                    "index.php?action=edit_customer&id=" .
                    (int)$id
                );

                exit;
            }
        }

        // Update customer
        $result = $this->customerModel->update($id, [
            'customer_name' => $customerName,
            'phone'         => $phone,
            'email'         => $email,
            'address'       => $address
        ]);

        if (!$result) {
            $_SESSION['error'] = 'Customer could not be updated.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $this->logActivity(
            'Update Customer',
            'Customers',
            'updated customer "' . $customerName . '".'
        );

        $_SESSION['success'] = 'Customer updated successfully.';

        header(
            "Location: " .
            BASE_URL .
            "index.php?action=customers"
        );

        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                "Location: " .
                BASE_URL .
                "index.php?action=home"
            );

            exit;
        }

        verify_csrf();
        AuthMiddleware::admin();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $customer = $this->customerModel->find($id);

        if (!$customer) {
            $_SESSION['error'] = 'Customer not found.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $customerName = $customer['customer_name'];

        $result = $this->customerModel->delete($id);

        if (!$result) {
            $_SESSION['error'] = 'Customer could not be deleted.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $this->logActivity(
            'Delete Customer',
            'Customers',
            'deleted customer "' . $customerName . '".'
        );

        $_SESSION['success'] = 'Customer deleted successfully.';

        header(
            "Location: " .
            BASE_URL .
            "index.php?action=customers"
        );

        exit;
    }

    public function account()
    {
        $id = (int)($_GET['id'] ?? 0);

        if ($id <= 0) {
            $_SESSION['error'] = 'Invalid customer ID.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $customer = $this->customerModel->find($id);

        if (!$customer) {
            $_SESSION['error'] = 'Customer not found.';

            header(
                "Location: " .
                BASE_URL .
                "index.php?action=customers"
            );

            exit;
        }

        $sales = $this->saleModel->customerAccount($id);

        $totalSales = 0.0;
        $totalPaid = 0.0;
        $totalBalance = 0.0;

        foreach ($sales as $sale) {
            $totalSales += (float)$sale['total_amount'];
            $totalPaid += (float)$sale['paid_amount'];
            $totalBalance += (float)$sale['balance_amount'];
        }

        $this->view('customers/account', [
            'page_title' => 'Customer Account',
            'customer' => $customer,
            'sales' => $sales,
            'totalSales' => $totalSales,
            'totalPaid' => $totalPaid,
            'totalBalance' => $totalBalance
        ]);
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