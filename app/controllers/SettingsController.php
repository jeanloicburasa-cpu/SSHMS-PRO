<?php

class SettingsController extends Controller
{
    private $settingModel;
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::admin();

        $this->settingModel = new Setting();
        $this->activityLog = new ActivityLog();
    }

    public function index()
    {
        $settings = $this->settingModel->get();

        if (!$settings) {
            $_SESSION['error'] =
                "Settings record not found.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=home"
            );
            exit;
        }

        $this->view('settings/index', [
            'page_title' => 'Settings',
            'settings' => $settings
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                "Location: " . BASE_URL .
                "index.php?action=settings"
            );
            exit;
        }

        verify_csrf();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            $_SESSION['error'] =
                "Settings record not found.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=settings"
            );
            exit;
        }

        $businessName =
            trim($_POST['business_name'] ?? '');

        $address =
            trim($_POST['address'] ?? '');

        $phone =
            trim($_POST['phone'] ?? '');

        $email =
            trim($_POST['email'] ?? '');

        $currency =
            trim($_POST['currency'] ?? 'RWF');

        $lowStockLimit =
            (int)($_POST['low_stock_limit'] ?? 5);

        if ($businessName === '') {
            $_SESSION['error'] =
                "Business name is required.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=settings"
            );
            exit;
        }

        if ($currency === '') {
            $currency = 'RWF';
        }

        if ($lowStockLimit < 0) {
            $lowStockLimit = 0;
        }

        if (
            $email !== '' &&
            !filter_var(
                $email,
                FILTER_VALIDATE_EMAIL
            )
        ) {
            $_SESSION['error'] =
                "Please enter a valid email address.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=settings"
            );
            exit;
        }

        $result =
            $this->settingModel->update(
                $id,
                [
                    'business_name' => $businessName,
                    'address' => $address,
                    'phone' => $phone,
                    'email' => $email,
                    'currency' => $currency,
                    'low_stock_limit' => $lowStockLimit
                ]
            );

        if (!$result) {
            $_SESSION['error'] =
                "Settings could not be updated.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=settings"
            );
            exit;
        }

        $userId =
            $_SESSION['user']['id'];

        $userRole =
            $_SESSION['user']['role'] ?? 'Unknown';

        $username =
            $_SESSION['user']['username'] ?? 'Unknown';

        $this->activityLog->create(
            $userId,
            'Update Settings',
            'Settings',
            ucfirst($userRole) .
            ' user "' .
            $username .
            '" updated system settings.'
        );

        $_SESSION['success'] =
            "Settings updated successfully.";

        header(
            "Location: " . BASE_URL .
            "index.php?action=settings"
        );
        exit;
    }
}