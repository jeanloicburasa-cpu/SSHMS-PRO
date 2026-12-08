<?php

class AuthController extends Controller
{
    private $activityLog;

    public function __construct()
    {
        $this->activityLog = new ActivityLog();
    }


    public function login()
    {
        AuthMiddleware::guest();

        $this->view('auth/login');
    }

    public function authenticate()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL);
            exit;
        }

        verify_csrf();

        $username = trim($_POST['username'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if (empty($username) || empty($password)) {
            $_SESSION['error'] = "Username and Password are required.";
            header("Location: " . BASE_URL);
            exit;
        }

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if (!$user) {
            $_SESSION['error'] = "Invalid username or password.";
            header("Location: " . BASE_URL);
            exit;
        }

        if ($user['status'] != 'Active') {
            $_SESSION['error'] = "Your account is inactive.";
            header("Location: " . BASE_URL);
            exit;
        }

        if (!password_verify($password, $user['password'])) {
            $_SESSION['error'] = "Invalid username or password.";
            header("Location: " . BASE_URL);
            exit;
        }

        
        session_regenerate_id(true);

        $userModel->updateLastLogin($user['id']);


        $userId = $user['id'];
        $userRole = $user['role'] ?? 'Unknown';
        $loggedUsername = $user['username'] ?? 'Unknown';

        unset($user['password']);


        $_SESSION['user'] = $user;

        $_SESSION['login_date'] = date('Y-m-d');


        $this->activityLog->create(
            $userId,
            'Login',
            'Authentication',
            ucfirst($userRole) . ' user "' . $loggedUsername . '" logged into SSHMS PRO.'
        );

        header("Location: " . BASE_URL);
        exit;
    }

    public function updateLanguage()
    {
        AuthMiddleware::check();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL);
            exit;
        }

        verify_csrf();

        $language = $_POST['language'] ?? 'English';
        $allowed = ['English', 'Kinyarwanda', 'French'];

        if (!in_array($language, $allowed, true)) {
            $_SESSION['error'] = 'Invalid language selection.';
            header("Location: " . BASE_URL . "index.php?action=home");
            exit;
        }

        $userId = (int)$_SESSION['user']['id'];
        $userModel = new User();

        if ($userModel->updateLanguage($userId, $language)) {
            $_SESSION['user']['language'] = $language;
            $_SESSION['success'] = 'Language updated successfully.';
        } else {
            $_SESSION['error'] = 'Language could not be updated.';
        }

        header(
            "Location: " .
            ($_SERVER['HTTP_REFERER'] ?? (BASE_URL . 'index.php?action=home'))
        );
        exit;
    }


    public function logout()
    {
        if (isset($_SESSION['user']['id'])) {

            $userId = $_SESSION['user']['id'];
            $userRole = $_SESSION['user']['role'] ?? 'Unknown';
            $loggedUsername = $_SESSION['user']['username'] ?? 'Unknown';

            // Record logout before destroying the session
            $this->activityLog->create(
                $userId,
                'Logout',
                'Authentication',
                ucfirst($userRole) . ' user "' . $loggedUsername . '" logged out of SSHMS PRO.'
            );
        }


        $_SESSION = [];


        if (ini_get('session.use_cookies')) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }


        session_destroy();


        header("Location: " . BASE_URL);
        exit;
    }
}