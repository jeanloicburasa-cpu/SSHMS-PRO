<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="card">

<h2>Edit Supplier</h2>

<form method="POST" action="<?= BASE_URL ?>?action=update_supplier">

<input
type="hidden"
name="id"
value="<?= $supplier['id']; ?>">

<label>Supplier Name</label>

<input
type="text"
name="supplier_name"
value="<?= htmlspecialchars($supplier['supplier_name']); ?>"
required>

<label>Phone</label>

<input
type="text"
name="phone"
value="<?= htmlspecialchars($supplier['phone']); ?>">

<label>Email</label>

<input
type="email"
name="email"
value="<?= htmlspecialchars($supplier['email']); ?>">

<label>Address</label>

<textarea
name="address"><?= htmlspecialchars($supplier['address']); ?></textarea>

<br>

<button class="btn">
Update Supplier
</button>

<a class="btn"
href="<?= BASE_URL ?>?action=suppliers">
Cancel
</a>

</form>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>