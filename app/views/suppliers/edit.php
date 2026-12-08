<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>

            <h1>Edit Supplier</h1>

            <p>Update supplier information.</p>

        </div>

        <a href="<?= BASE_URL ?>index.php?action=suppliers" class="secondary-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="panel">

        <div class="panel-body">

            <form method="POST" action="<?= BASE_URL ?>index.php?action=update_supplier">
                <?= csrf_field(); ?>

                <!-- SUPPLIER ID -->
                <input
                    type="hidden"
                    name="id"
                    value="<?= $supplier['id']; ?>">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Supplier Name</label>

                        <input
                            type="text"
                            name="supplier_name"
                            value="<?= htmlspecialchars($supplier['supplier_name']); ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Phone</label>

                        <input
                            type="text"
                            name="phone"
                            value="<?= htmlspecialchars($supplier['phone']); ?>">

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            value="<?= htmlspecialchars($supplier['email']); ?>">

                    </div>

                    <div class="form-group">

                        <label>Address</label>

                        <input
                            type="text"
                            name="address"
                            value="<?= htmlspecialchars($supplier['address']); ?>">

                    </div>

                    <div class="form-group">

                        <label>Status</label>

                        <select name="status">

                            <option
                                value="Active"
                                <?= $supplier['status'] == 'Active' ? 'selected' : ''; ?>>

                                Active

                            </option>

                            <option
                                value="Inactive"
                                <?= $supplier['status'] == 'Inactive' ? 'selected' : ''; ?>>

                                Inactive

                            </option>

                        </select>

                    </div>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        class="primary-btn">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Update Supplier

                    </button>

                    <a
                        href="<?= BASE_URL ?>index.php?action=suppliers"
                        class="secondary-btn">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>