<?php

class CategoryController extends Controller
{
    private $categoryModel;
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->categoryModel = new Category();
        $this->activityLog = new ActivityLog();
    }

    // Display all categories
    public function index()
    {
        $categories = $this->categoryModel->all();

        $this->view('categories/index', [
            'page_title' => 'Categories',
            'categories' => $categories
        ]);
    }

    // Show Add Category Form
    public function create()
    {
        $this->view('categories/create', [
            'page_title' => 'Add Category'
        ]);
    }

    // Save Category
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        verify_csrf();

        $categoryName = trim($_POST['category_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($categoryName === '') {
            $_SESSION['error'] = 'Category name is required.';
            header("Location: " . BASE_URL . "index.php?action=create_category");
            exit;
        }

        $data = [
            'category_name' => $categoryName,
            'description'   => $description
        ];

        try {

            $result = $this->categoryModel->create($data);

            if (!$result) {
                $_SESSION['error'] = 'Category could not be saved.';
                header("Location: " . BASE_URL . "index.php?action=create_category");
                exit;
            }

            // Activity log
            $userId = $_SESSION['user']['id'];
            $userRole = $_SESSION['user']['role'] ?? 'Unknown';
            $username = $_SESSION['user']['username'] ?? 'Unknown';

            $this->activityLog->create(
                $userId,
                'Create Category',
                'Categories',
                ucfirst($userRole) . ' user "' . $username . '" created category "' . $categoryName . '".'
            );

            $_SESSION['success'] = 'Category created successfully.';

            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;

        } catch (PDOException $e) {

            $_SESSION['error'] = 'Database error while saving category.';
            header("Location: " . BASE_URL . "index.php?action=create_category");
            exit;
        }
    }

    // Show Edit Form
    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        $category = $this->categoryModel->find($id);

        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        $this->view('categories/edit', [
            'page_title' => 'Edit Category',
            'category' => $category
        ]);
    }

    // Update Category
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        verify_csrf();

        $id = $_POST['id'] ?? null;

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        // Get existing category before updating
        $existingCategory = $this->categoryModel->find($id);

        if (!$existingCategory) {
            $_SESSION['error'] = 'Category not found.';
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        $categoryName = trim($_POST['category_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($categoryName === '') {
            $_SESSION['error'] = 'Category name is required.';
            header(
                "Location: " . BASE_URL .
                "index.php?action=edit_category&id=" . (int)$id
            );
            exit;
        }

        $data = [
            'category_name' => $categoryName,
            'description'   => $description
        ];

        $result = $this->categoryModel->update($id, $data);

        if (!$result) {
            $_SESSION['error'] = 'Category could not be updated.';
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        // Activity log
        $userId = $_SESSION['user']['id'];
        $userRole = $_SESSION['user']['role'] ?? 'Unknown';
        $username = $_SESSION['user']['username'] ?? 'Unknown';

        $this->activityLog->create(
            $userId,
            'Update Category',
            'Categories',
            ucfirst($userRole) . ' user "' . $username . '" updated category "' . $categoryName . '".'
        );

        $_SESSION['success'] = 'Category updated successfully.';

        header("Location: " . BASE_URL . "index.php?action=categories");
        exit;
    }

    // Delete Category - ADMIN ONLY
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
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        // Get category before deleting
        $category = $this->categoryModel->find($id);

        if (!$category) {
            $_SESSION['error'] = 'Category not found.';
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        $categoryName = $category['category_name'];

        $result = $this->categoryModel->delete($id);

        if ($result === 'in_use') {
            $userId = $_SESSION['user']['id'];
            $userRole = $_SESSION['user']['role'] ?? 'Unknown';
            $username = $_SESSION['user']['username'] ?? 'Unknown';

            $this->activityLog->create(
                $userId,
                'Category Delete Blocked',
                'Categories',
                ucfirst($userRole) . ' user "' . $username . '" attempted to delete category "' . $categoryName . '", but it was kept because products still reference it.'
            );

            $_SESSION['success'] = 'This category is still used by existing products, so it cannot be physically deleted. Remove or reassign those products first.';
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        if ($result !== 'deleted') {
            $_SESSION['error'] = 'Category could not be deleted.';
            header("Location: " . BASE_URL . "index.php?action=categories");
            exit;
        }

        // Activity log
        $userId = $_SESSION['user']['id'];
        $userRole = $_SESSION['user']['role'] ?? 'Unknown';
        $username = $_SESSION['user']['username'] ?? 'Unknown';

        $this->activityLog->create(
            $userId,
            'Delete Category',
            'Categories',
            ucfirst($userRole) . ' user "' . $username . '" deleted category "' . $categoryName . '".'
        );

        $_SESSION['success'] = 'Category deleted successfully.';

        header("Location: " . BASE_URL . "index.php?action=categories");
        exit;
    }
}