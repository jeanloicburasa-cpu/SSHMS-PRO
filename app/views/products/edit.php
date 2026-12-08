<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">
    <div class="page-header">
        <div>
            <h1>Edit Product</h1>
            <p>Update product information.</p>
        </div>

        <a href="<?= BASE_URL ?>index.php?action=products" class="secondary-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>
    </div>

    <div class="panel">
        <div class="panel-body">
            <form id="productForm" method="POST" action="<?= BASE_URL ?>index.php?action=update_product">
                <?= csrf_field(); ?>
                <input type="hidden" name="image_data" id="productImageData">

                <input type="hidden" name="id" value="<?= (int)$product['id']; ?>">

                <div class="form-grid">
                    <div class="form-group product-image-form-group">
                        <label>Product Image</label>

                        <div class="product-image-upload">
                            <div class="product-image-preview" id="productImagePreview">
                                <?php if (!empty($product['image'])): ?>
                                    <img
                                        src="<?= BASE_URL ?>public/uploads/products/<?= rawurlencode($product['image']); ?>"
                                        alt="<?= htmlspecialchars($product['product_name']); ?>">
                                <?php else: ?>
                                    <i class="fa-solid fa-image"></i>
                                    <span>No image selected</span>
                                <?php endif; ?>
                            </div>

                            <label for="productImage" class="secondary-btn image-upload-btn">
                                <i class="fa-solid fa-camera"></i>
                                <?= !empty($product['image']) ? 'Change Product Image' : 'Add Product Image'; ?>
                            </label>

                            <input
                                type="file"
                                id="productImage"
                                name="image"
                                accept="image/jpeg,image/png,image/webp,image/gif"
                                hidden>

                            <?php if (!empty($product['image'])): ?>
                                <label class="remove-image-option">
                                    <input type="checkbox" name="remove_image" value="1">
                                    Remove current image
                                </label>
                            <?php endif; ?>

                            <small>JPG, PNG, WEBP or GIF. Maximum 5 MB.</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name" value="<?= htmlspecialchars($product['product_name']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <?php foreach($categories as $category): ?>
                                <option
                                    value="<?= (int)$category['id']; ?>"
                                    <?= $product['category_id'] == $category['id'] ? 'selected' : ''; ?>>
                                    <?= htmlspecialchars($category['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Brand</label>
                        <input type="text" name="brand" value="<?= htmlspecialchars($product['brand'] ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <input type="text" name="unit" value="<?= htmlspecialchars($product['unit'] ?? ''); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Buying Price</label>
                        <input type="number" step="0.01" min="0" name="buying_price" value="<?= htmlspecialchars($product['buying_price']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Selling Price</label>
                        <input type="number" step="0.01" min="0" name="selling_price" value="<?= htmlspecialchars($product['selling_price']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label>Stock</label>
                        <input type="number" min="0" name="stock" value="<?= (int)$product['stock']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Minimum Stock</label>
                        <input type="number" min="0" name="minimum_stock" value="<?= (int)$product['minimum_stock']; ?>">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Active" <?= $product['status'] === 'Active' ? 'selected' : ''; ?>>Active</option>
                            <option value="Inactive" <?= $product['status'] === 'Inactive' ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Update Product
                    </button>

                    <a href="<?= BASE_URL ?>index.php?action=products" class="secondary-btn">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('productImage');
    const preview = document.getElementById('productImagePreview');

    if (!input || !preview) return;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            this.value = '';
            return;
        }

        const reader = new FileReader();
        reader.onload = function (event) {
            preview.innerHTML = '<img src="' + event.target.result + '" alt="Product preview">';
        };
        reader.readAsDataURL(file);
    });
});
</script>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
