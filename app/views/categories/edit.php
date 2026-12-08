<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>

            <h1>Edit Category</h1>

            <p>Update category information.</p>

        </div>

        <a href="<?= BASE_URL ?>index.php?action=categories" class="secondary-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="panel">

        <div class="panel-body">

            <form method="POST" action="<?= BASE_URL ?>index.php?action=update_category">
                <?= csrf_field(); ?>

                <!-- CATEGORY ID -->
                <input type="hidden" name="id" value="<?= $category['id']; ?>">

                <div class="form-group">

                    <label>Category Name</label>

                    <input
                        type="text"
                        name="category_name"
                        value="<?= htmlspecialchars($category['category_name']); ?>"
                        required>

                </div>

                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        name="description"
                        rows="4"><?= htmlspecialchars($category['description']); ?></textarea>

                </div>

                <div class="form-actions">

                    <button type="submit" class="primary-btn">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Update Category

                    </button>

                    <a
                        href="<?= BASE_URL ?>index.php?action=categories"
                        class="secondary-btn">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>