<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

<div class="page-header">

<div>

<h1>New Category</h1>

<p>Create a new category.</p>

</div>

<a href="<?= BASE_URL ?>index.php?action=categories" class="secondary-btn">

<i class="fa-solid fa-arrow-left"></i>

Back

</a>

</div>

<div class="panel">

<div class="panel-body">

<form method="POST" action="<?= BASE_URL ?>index.php?action=store_category">
<?= csrf_field(); ?>

<div class="form-group">

<label>Category Name</label>

<input
type="text"
name="category_name"
required>

</div>

<div class="form-group">

<label>Description</label>

<textarea
name="description"
rows="4"></textarea>

</div>

<div class="form-actions">

<button class="primary-btn">

<i class="fa-solid fa-floppy-disk"></i>

Save Category

</button>

<a href="<?= BASE_URL ?>index.php?action=categories"
class="secondary-btn">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>