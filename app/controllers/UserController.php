<?php

class UserController extends Controller
{
    private $userModel;
    private $activityLog;

    public function __construct()
    {
        // Entire Users module is ADMIN ONLY
        AuthMiddleware::admin();

        $this->userModel = new User();
        $this->activityLog = new ActivityLog();
    }

    public function index()
    {
        $users = $this->userModel->all();

        $this->view('users/index', [
            'page_title' => 'Users',
            'users' => $users
        ]);
    }

    public function create()
    {
        $this->view('users/create', [
            'page_title' => 'Add User'
        ]);
    }

    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        verify_csrf();

        $fullName = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $role = trim($_POST['role'] ?? 'Staff');
        $language = trim($_POST['language'] ?? 'English');
        $status = trim($_POST['status'] ?? 'Active');

        $allowedRoles = ['Admin', 'Staff'];

        if (!in_array($role, $allowedRoles, true)) {
            $role = 'Staff';
        }

        $allowedLanguages = [
            'English',
            'Kinyarwanda',
            'French'
        ];

        if (!in_array($language, $allowedLanguages, true)) {
            $language = 'English';
        }

        $allowedStatuses = [
            'Active',
            'Inactive'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'Active';
        }

        if (
            $fullName === '' ||
            $username === '' ||
            $password === ''
        ) {
            $_SESSION['error'] =
                "Full name, username and password are required.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=create_user"
            );
            exit;
        }

        if ($this->userModel->findByUsername($username)) {
            $_SESSION['error'] =
                "Username already exists.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=create_user"
            );
            exit;
        }

        $hashedPassword = password_hash(
            $password,
            PASSWORD_DEFAULT
        );

        $result = $this->userModel->create([
            'full_name' => $fullName,
            'username' => $username,
            'password' => $hashedPassword,
            'role' => $role,
            'language' => $language,
            'status' => $status
        ]);

        if (!$result) {
            $_SESSION['error'] =
                "User could not be created.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=create_user"
            );
            exit;
        }

        $this->logActivity(
            'Create User',
            'Users',
            'created user "' . $username .
            '" with role "' . $role . '".'
        );

        $_SESSION['success'] =
            "User created successfully.";

        header(
            "Location: " . BASE_URL .
            "index.php?action=users"
        );
        exit;
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            $_SESSION['error'] = 'User not found.';

            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        $this->view('users/edit', [
            'page_title' => 'Edit User',
            'user' => $user
        ]);
    }

    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        verify_csrf();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        $existingUser = $this->userModel->find($id);

        if (!$existingUser) {
            $_SESSION['error'] =
                "User not found.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        $fullName = trim($_POST['full_name'] ?? '');
        $username = trim($_POST['username'] ?? '');

        $role = trim($_POST['role'] ?? 'Staff');
        $language = trim($_POST['language'] ?? 'English');
        $status = trim($_POST['status'] ?? 'Active');

        $allowedRoles = ['Admin', 'Staff'];

        if (!in_array($role, $allowedRoles, true)) {
            $role = 'Staff';
        }

        $allowedLanguages = [
            'English',
            'Kinyarwanda',
            'French'
        ];

        if (!in_array($language, $allowedLanguages, true)) {
            $language = 'English';
        }

        $allowedStatuses = [
            'Active',
            'Inactive'
        ];

        if (!in_array($status, $allowedStatuses, true)) {
            $status = 'Active';
        }

        if (
            $fullName === '' ||
            $username === ''
        ) {
            $_SESSION['error'] =
                "Full name and username are required.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=edit_user&id=" . (int)$id
            );
            exit;
        }

        $existingUsername =
            $this->userModel->findByUsername($username);

        if (
            $existingUsername &&
            $existingUsername['id'] != $id
        ) {
            $_SESSION['error'] =
                "Username already exists.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=edit_user&id=" . (int)$id
            );
            exit;
        }

        $data = [
            'full_name' => $fullName,
            'username' => $username,
            'role' => $role,
            'language' => $language,
            'status' => $status
        ];

        // Only change password if a new password was provided
        if (!empty($_POST['password'])) {
            $data['password'] = password_hash(
                $_POST['password'],
                PASSWORD_DEFAULT
            );
        }

        $result = $this->userModel->update(
            $id,
            $data
        );

        if (!$result) {
            $_SESSION['error'] =
                "User could not be updated.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=edit_user&id=" . (int)$id
            );
            exit;
        }

        $this->logActivity(
            'Update User',
            'Users',
            'updated user "' . $username .
            '" with role "' . $role . '".'
        );

        $_SESSION['success'] =
            "User updated successfully.";

        header(
            "Location: " . BASE_URL .
            "index.php?action=users"
        );
        exit;
    }

    public function delete()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=home");
            exit;
        }

        verify_csrf();
        // Constructor already requires Admin
        $id = $_POST['id'] ?? null;

        if (!$id) {
            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        // Prevent deleting yourself
        if (
            isset($_SESSION['user']['id']) &&
            $_SESSION['user']['id'] == $id
        ) {
            $_SESSION['error'] =
                "You cannot delete your own account.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        $user = $this->userModel->find($id);

        if (!$user) {
            $_SESSION['error'] =
                "User not found.";

            header(
                "Location: " . BASE_URL .
                "index.php?action=users"
            );
            exit;
        }

        $username = $user['username'];

        $result = $this->userModel->delete($id);

        if ($result === 'inactive') {

            $this->logActivity(
                'Deactivate User',
                'Users',
                'marked user "' . $username .
                '" as Inactive because the user has records linked to the account.'
            );

            $_SESSION['success'] =
                "This user has records linked to the account, so the account was marked as Inactive instead of being deleted.";

        } elseif ($result) {

            $this->logActivity(
                'Delete User',
                'Users',
                'deleted user "' . $username . '".'
            );

            $_SESSION['success'] =
                "User deleted successfully.";

        } else {

            $_SESSION['error'] =
                "User could not be deleted.";
        }

        header(
            "Location: " . BASE_URL .
            "index.php?action=users"
        );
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