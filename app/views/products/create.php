<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">
    <div class="page-header">
        <div>
            <h1>New Product</h1>
            <p>Add a new product to your inventory.</p>
        </div>

        <a href="<?= BASE_URL ?>index.php?action=products" class="secondary-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>
    </div>

    <div class="panel">
        <div class="panel-body">
           <form id="productForm" method="POST" action="<?= BASE_URL ?>index.php?action=save_product">
                <?= csrf_field(); ?>
               <input type="hidden" name="image_data" id="productImageData">

                <div class="form-grid">
                    <div class="form-group product-image-form-group">
                        <label for="productImage">Product Image</label>

                        <div class="product-image-upload">
                            <div class="product-image-preview" id="productImagePreview">
                                <i class="fa-solid fa-image"></i>
                                <span>No image selected</span>
                            </div>

                            <label for="productImage" class="secondary-btn image-upload-btn">
                                <i class="fa-solid fa-camera"></i>
                                Add Product Image
                            </label>

                            <input
                                type="file"
                                id="productImage"
                                name="image"
                                accept="image/jpeg,image/png,image/webp,image/gif"
                                hidden>

                            <small>JPG, PNG, WEBP or GIF. Maximum 5 MB.</small>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Product Name</label>
                        <input type="text" name="product_name" required>
                    </div>

                    <div class="form-group">
                        <label>Category</label>
                        <select name="category_id" required>
                            <option value="">Select Category</option>
                            <?php foreach($categories as $category): ?>
                                <option value="<?= (int)$category['id']; ?>">
                                    <?= htmlspecialchars($category['category_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Brand</label>
                        <input type="text" name="brand">
                    </div>

                    <div class="form-group">
                        <label>Unit</label>
                        <input type="text" name="unit" value="pcs" required>
                    </div>

                    <div class="form-group">
                        <label>Buying Price</label>
                        <input type="number" step="0.01" min="0" name="buying_price" required>
                    </div>

                    <div class="form-group">
                        <label>Selling Price</label>
                        <input type="number" step="0.01" min="0" name="selling_price" required>
                    </div>

                    <div class="form-group">
                        <label>Opening Stock</label>
                        <input type="number" min="0" name="stock" value="0">
                    </div>

                    <div class="form-group">
                        <label>Minimum Stock</label>
                        <input type="number" min="0" name="minimum_stock" value="0">
                    </div>

                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="primary-btn">
                        <i class="fa-solid fa-floppy-disk"></i>
                        Save Product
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
    const form = document.getElementById('productForm');
    const input = document.getElementById('productImage');
    const preview = document.getElementById('productImagePreview');
    const imageData = document.getElementById('productImageData');

    if (!form || !input || !preview || !imageData) return;

    let processing = false;
    let ready = true;

    input.addEventListener('change', function () {
        const file = input.files && input.files[0];

        imageData.value = '';
        ready = !file;

        if (!file) {
            preview.innerHTML =
                '<i class="fa-solid fa-image"></i><span>No image selected</span>';
            return;
        }

        if (!['image/jpeg', 'image/png', 'image/webp', 'image/gif'].includes(file.type)) {
            input.value = '';
            ready = true;
            preview.innerHTML =
                '<i class="fa-solid fa-image"></i><span>Invalid image type</span>';
            alert('Please select a JPG, PNG, WEBP, or GIF image.');
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            input.value = '';
            ready = true;
            preview.innerHTML =
                '<i class="fa-solid fa-image"></i><span>No image selected</span>';
            alert('The original image must be 5 MB or smaller.');
            return;
        }

        processing = true;
        ready = false;
        preview.innerHTML = '<span>Preparing image...</span>';

        const reader = new FileReader();

        reader.onerror = function () {
            processing = false;
            ready = false;
            alert('Could not read the selected image. Please try another image.');
        };

        reader.onload = function (event) {
            const img = new Image();

            img.onerror = function () {
                processing = false;
                ready = false;
                alert('The selected file is not a valid image.');
            };

            img.onload = function () {
                const maxDimension = 1400;
                const scale = Math.min(
                    1,
                    maxDimension / Math.max(img.width, img.height)
                );

                const canvas = document.createElement('canvas');
                canvas.width = Math.max(1, Math.round(img.width * scale));
                canvas.height = Math.max(1, Math.round(img.height * scale));

                const context = canvas.getContext('2d');

                if (!context) {
                    processing = false;
                    ready = false;
                    alert('Your browser could not prepare this image.');
                    return;
                }

                // Use a white background when converting transparent images to JPEG.
                context.fillStyle = '#ffffff';
                context.fillRect(0, 0, canvas.width, canvas.height);
                context.drawImage(img, 0, 0, canvas.width, canvas.height);

                let quality = 0.82;

                function encodeImage() {
                    canvas.toBlob(function (blob) {
                        if (!blob) {
                            processing = false;
                            ready = false;
                            alert('Could not prepare the image. Please try another.');
                            return;
                        }

                        if (blob.size > 1500 * 1024 && quality > 0.45) {
                            quality -= 0.1;
                            encodeImage();
                            return;
                        }

                        if (blob.size > 1500 * 1024) {
                            processing = false;
                            ready = false;
                            alert('This image is too large after compression. Please choose a smaller image.');
                            return;
                        }

                        const encodedReader = new FileReader();

                        encodedReader.onload = function () {
                            imageData.value = encodedReader.result;
                            preview.innerHTML =
                                '<img src="' + encodedReader.result +
                                '" alt="Product preview">';

                            processing = false;
                            ready = true;
                        };

                        encodedReader.onerror = function () {
                            processing = false;
                            ready = false;
                            alert('Could not prepare the image for upload.');
                        };

                        encodedReader.readAsDataURL(blob);
                    }, 'image/jpeg', quality);
                }

                encodeImage();
            };

            img.src = event.target.result;
        };

        reader.readAsDataURL(file);
    });

    form.addEventListener('submit', function (event) {
        if (processing || !ready) {
            event.preventDefault();
            alert('Please wait for the image to finish preparing, or select the image again.');
            return;
        }

        if (input.files && input.files.length && !imageData.value) {
            event.preventDefault();
            alert('The image is not ready. Please select it again.');
        }
    });
});
</script>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
