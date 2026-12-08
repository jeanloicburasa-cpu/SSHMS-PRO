<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

<div class="page-header">

<div>

<h1>New Supplier</h1>

<p>Add a new supplier.</p>

</div>

<a href="<?= BASE_URL ?>index.php?action=suppliers" class="secondary-btn">

<i class="fa-solid fa-arrow-left"></i>

Back

</a>

</div>

<div class="panel">

<div class="panel-body">

<form method="POST" action="<?= BASE_URL ?>index.php?action=store_supplier">
<?= csrf_field(); ?>

<div class="form-grid">

<div class="form-group">

<label>Supplier Name</label>

<input type="text" name="supplier_name" required>

</div>

<div class="form-group">

<label>Phone</label>

<input type="text" name="phone">

</div>

<div class="form-group">

<label>Email</label>

<input type="email" name="email">

</div>

<div class="form-group">

<label>Address</label>

<input type="text" name="address">

</div>

</div>

<div class="form-actions">

<button class="primary-btn">

<i class="fa-solid fa-floppy-disk"></i>

Save Supplier

</button>

<a href="<?= BASE_URL ?>index.php?action=suppliers" class="secondary-btn">

Cancel

</a>

</div>

</form>

</div>

</div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>