<?php

class ProductController extends Controller
{
    private $productModel;
    private $categoryModel;
    private $activityLog;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->productModel = new Product();
        $this->categoryModel = new Category();
        $this->activityLog = new ActivityLog();
    }

    // Display all products
    public function index()
    {
        $sort = $_GET['sort'] ?? 'product_name';
        $order = $_GET['order'] ?? 'ASC';
        $products = $this->productModel->all($sort, $order);

        $this->view('products/index', [
            'page_title' => 'Products',
            'products' => $products,
            'sort' => $sort,
            'order' => strtoupper($order)
        ]);
    }

    // Show Add Product Form
    public function create()
    {
        $categories = $this->categoryModel->all();

        $this->view('products/create', [
            'page_title' => 'Add Product',
            'categories' => $categories
        ]);
    }

    // Save Product
    public function save()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        verify_csrf();

        $productName = trim($_POST['product_name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $brand = trim($_POST['brand'] ?? '');
        $unit = trim($_POST['unit'] ?? '');
        $buyingPrice = $_POST['buying_price'] ?? 0;
        $sellingPrice = $_POST['selling_price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $minimumStock = $_POST['minimum_stock'] ?? 0;
        $status = $_POST['status'] ?? 'Active';

        if ($productName === '') {
            $_SESSION['error'] = 'Product name is required.';
            header("Location: " . BASE_URL . "index.php?action=create_product");
            exit;
        }

        if (!$this->categoryModel->find($categoryId)) {
            $_SESSION['error'] = 'Please select a valid category.';
            header("Location: " . BASE_URL . "index.php?action=create_product");
            exit;
        }

        if ($unit === '') {
            $_SESSION['error'] = 'Unit is required.';
            header("Location: " . BASE_URL . "index.php?action=create_product");
            exit;
        }

        if (!is_numeric($buyingPrice) || (float)$buyingPrice < 0 ||
            !is_numeric($sellingPrice) || (float)$sellingPrice < 0 ||
            !is_numeric($stock) || (int)$stock < 0 ||
            !is_numeric($minimumStock) || (int)$minimumStock < 0) {
            $_SESSION['error'] = 'Prices and stock values must be valid non-negative numbers.';
            header("Location: " . BASE_URL . "index.php?action=create_product");
            exit;
        }

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            $status = 'Active';
        }

        $upload = $this->prepareImageUpload('image');
        if (!$upload['ok']) {
            $_SESSION['error'] = $upload['error'];
            header("Location: " . BASE_URL . "index.php?action=create_product");
            exit;
        }

        $imageName = null;

        if ($upload['has_file']) {
            $imageName = $upload['filename'];
        }

        $productId = $this->productModel->create([
            'product_name'  => $productName,
            'category_id'   => $categoryId,
            'brand'         => $brand,
            'unit'          => $unit,
            'buying_price'  => $buyingPrice,
            'selling_price' => $sellingPrice,
            'stock'         => (int)$stock,
            'minimum_stock' => (int)$minimumStock,
            'status'        => $status,
            'image'         => $imageName
        ]);

        if (!$productId) {
            $_SESSION['error'] = 'Product could not be created.';
            header("Location: " . BASE_URL . "index.php?action=create_product");
            exit;
        }

        if ($upload['has_file'] && !$this->moveUploadedImage($upload['tmp_name'], $upload['filename'])) {
            // The product can remain without an image if the database insert succeeded.
            $this->productModel->update($productId, [
                'product_name'  => $productName,
                'category_id'   => $categoryId,
                'brand'         => $brand,
                'unit'          => $unit,
                'buying_price'  => $buyingPrice,
                'selling_price' => $sellingPrice,
                'stock'         => (int)$stock,
                'minimum_stock' => (int)$minimumStock,
                'status'        => $status,
                'image'         => null
            ]);
            $_SESSION['error'] = 'Product was created, but the image could not be uploaded.';
        }

        $userId = $_SESSION['user']['id'];
        $userRole = $_SESSION['user']['role'] ?? 'Unknown';
        $username = $_SESSION['user']['username'] ?? 'Unknown';

        $this->activityLog->create(
            $userId,
            'Create Product',
            'Products',
            ucfirst($userRole) . ' user "' . $username . '" created product "' . $productName . '".'
        );

        if (!isset($_SESSION['error'])) {
            $_SESSION['success'] = 'Product created successfully.';
        }

        header("Location: " . BASE_URL . "index.php?action=products");
        exit;
    }

    // Show Edit Product
    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        $product = $this->productModel->find($id);

        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        $categories = $this->categoryModel->all();

        $this->view('products/edit', [
            'page_title' => 'Edit Product',
            'product' => $product,
            'categories' => $categories
        ]);
    }

    // Update Product
    public function update()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        verify_csrf();

        $id = (int)($_POST['id'] ?? 0);

        if (!$id) {
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        $existingProduct = $this->productModel->find($id);

        if (!$existingProduct) {
            $_SESSION['error'] = 'Product not found.';
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        $productName = trim($_POST['product_name'] ?? '');
        $categoryId = (int)($_POST['category_id'] ?? 0);
        $brand = trim($_POST['brand'] ?? '');
        $unit = trim($_POST['unit'] ?? '');
        $buyingPrice = $_POST['buying_price'] ?? 0;
        $sellingPrice = $_POST['selling_price'] ?? 0;
        $stock = $_POST['stock'] ?? 0;
        $minimumStock = $_POST['minimum_stock'] ?? 0;
        $status = $_POST['status'] ?? 'Active';

        if ($productName === '') {
            $_SESSION['error'] = 'Product name is required.';
            header("Location: " . BASE_URL . "index.php?action=edit_product&id=" . $id);
            exit;
        }

        if (!$this->categoryModel->find($categoryId)) {
            $_SESSION['error'] = 'Please select a valid category.';
            header("Location: " . BASE_URL . "index.php?action=edit_product&id=" . $id);
            exit;
        }

        if ($unit === '') {
            $_SESSION['error'] = 'Unit is required.';
            header("Location: " . BASE_URL . "index.php?action=edit_product&id=" . $id);
            exit;
        }

        if (!is_numeric($buyingPrice) || (float)$buyingPrice < 0 ||
            !is_numeric($sellingPrice) || (float)$sellingPrice < 0 ||
            !is_numeric($stock) || (int)$stock < 0 ||
            !is_numeric($minimumStock) || (int)$minimumStock < 0) {
            $_SESSION['error'] = 'Prices and stock values must be valid non-negative numbers.';
            header("Location: " . BASE_URL . "index.php?action=edit_product&id=" . $id);
            exit;
        }

        if (!in_array($status, ['Active', 'Inactive'], true)) {
            $status = 'Active';
        }

        $currentImage = $existingProduct['image'] ?? null;
        $newImage = $currentImage;
        $removeImage = isset($_POST['remove_image']) && $_POST['remove_image'] === '1';

        $upload = $this->prepareImageUpload('image');
        if (!$upload['ok']) {
            $_SESSION['error'] = $upload['error'];
            header("Location: " . BASE_URL . "index.php?action=edit_product&id=" . $id);
            exit;
        }

        if ($upload['has_file']) {
            $newImage = $upload['filename'];
        } elseif ($removeImage) {
            $newImage = null;
        }

        $result = $this->productModel->update($id, [
            'product_name'  => $productName,
            'category_id'   => $categoryId,
            'brand'         => $brand,
            'unit'          => $unit,
            'buying_price'  => $buyingPrice,
            'selling_price' => $sellingPrice,
            'stock'         => (int)$stock,
            'minimum_stock' => (int)$minimumStock,
            'status'        => $status,
            'image'         => $newImage
        ]);

        if (!$result) {
            $_SESSION['error'] = 'Product could not be updated.';
            header("Location: " . BASE_URL . "index.php?action=edit_product&id=" . $id);
            exit;
        }

        if ($upload['has_file']) {
            if ($this->moveUploadedImage($upload['tmp_name'], $upload['filename'])) {
                if ($currentImage && $currentImage !== $upload['filename']) {
                    $this->deleteProductImage($currentImage);
                }
            } else {
                // Keep the old image if the replacement could not be moved.
                $this->productModel->update($id, [
                    'product_name'  => $productName,
                    'category_id'   => $categoryId,
                    'brand'         => $brand,
                    'unit'          => $unit,
                    'buying_price'  => $buyingPrice,
                    'selling_price' => $sellingPrice,
                    'stock'         => (int)$stock,
                    'minimum_stock' => (int)$minimumStock,
                    'status'        => $status,
                    'image'         => $currentImage
                ]);
                $_SESSION['error'] = 'Product updated, but the new image could not be uploaded.';
            }
        } elseif ($removeImage && $currentImage) {
            $this->deleteProductImage($currentImage);
        }

        $userId = $_SESSION['user']['id'];
        $userRole = $_SESSION['user']['role'] ?? 'Unknown';
        $username = $_SESSION['user']['username'] ?? 'Unknown';

        $this->activityLog->create(
            $userId,
            'Update Product',
            'Products',
            ucfirst($userRole) . ' user "' . $username . '" updated product "' . $productName . '".'
        );

        if (!isset($_SESSION['error'])) {
            $_SESSION['success'] = 'Product updated successfully.';
        }

        header("Location: " . BASE_URL . "index.php?action=products");
        exit;
    }

    // Delete Product - ADMIN ONLY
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
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        $product = $this->productModel->find($id);

        if (!$product) {
            $_SESSION['error'] = 'Product not found.';
            header("Location: " . BASE_URL . "index.php?action=products");
            exit;
        }

        $productName = $product['product_name'];
        $productImage = $product['image'] ?? null;

        $result = $this->productModel->delete($id);

        $userId = $_SESSION['user']['id'];
        $userRole = $_SESSION['user']['role'] ?? 'Unknown';
        $username = $_SESSION['user']['username'] ?? 'Unknown';

        if ($result === 'inactive') {

            $this->activityLog->create(
                $userId,
                'Deactivate Product',
                'Products',
                ucfirst($userRole) . ' user "' . $username . '" marked product "' . $productName . '" as Inactive because it has transaction history.'
            );

            $_SESSION['success'] =
                'This product has transaction history, so it was marked as Inactive instead of being deleted.';

        } elseif ($result === 'deleted') {

            if ($productImage) {
                $this->deleteProductImage($productImage);
            }

            $this->activityLog->create(
                $userId,
                'Delete Product',
                'Products',
                ucfirst($userRole) . ' user "' . $username . '" deleted product "' . $productName . '".'
            );

            $_SESSION['success'] =
                'Product deleted successfully.';

        } else {
            $_SESSION['error'] = 'Product could not be deleted.';
        }

        header("Location: " . BASE_URL . "index.php?action=products");
        exit;
    }

    /**
     * Validate an optional product image upload without trusting the filename.
     */
    private function prepareImageUpload($field)
    {
        if (!isset($_FILES[$field]) || ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            return [
                'ok' => true,
                'has_file' => false,
                'tmp_name' => null,
                'filename' => null
            ];
        }

        $file = $_FILES[$field];

        if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            return ['ok' => false, 'error' => 'The product image could not be uploaded.'];
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            return ['ok' => false, 'error' => 'Product image must be 5 MB or smaller.'];
        }

        if (!is_uploaded_file($file['tmp_name'])) {
            return ['ok' => false, 'error' => 'Invalid product image upload.'];
        }

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);

        $allowed = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
            'image/gif'  => 'gif'
        ];

        if (!isset($allowed[$mime])) {
            return ['ok' => false, 'error' => 'Only JPG, PNG, WEBP, or GIF product images are allowed.'];
        }

        if (@getimagesize($file['tmp_name']) === false) {
            return ['ok' => false, 'error' => 'The selected file is not a valid image.'];
        }

        return [
            'ok' => true,
            'has_file' => true,
            'tmp_name' => $file['tmp_name'],
            'filename' => 'product_' . bin2hex(random_bytes(16)) . '.' . $allowed[$mime]
        ];
    }

    private function productImageDirectory()
    {
        $directory = ROOT_PATH . 'public' . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'products' . DIRECTORY_SEPARATOR;

        if (!is_dir($directory)) {
            @mkdir($directory, 0755, true);
        }

        return $directory;
    }

    private function moveUploadedImage($tmpName, $filename)
    {
        $directory = $this->productImageDirectory();

        if (!is_dir($directory)) {
            return false;
        }

        return move_uploaded_file($tmpName, $directory . $filename);
    }

    private function deleteProductImage($filename)
    {
        // Only delete generated product-image filenames; never accept a path from the browser.
        if (!is_string($filename) || !preg_match('/^product_[a-f0-9]{32}\.(jpg|png|webp|gif)$/', $filename)) {
            return;
        }

        $path = $this->productImageDirectory() . $filename;

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
