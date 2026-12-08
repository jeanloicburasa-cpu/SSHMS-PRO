<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>

            <h1>Edit Customer</h1>

            <p>Update customer information.</p>

        </div>

        <a href="<?= BASE_URL ?>index.php?action=customers" class="secondary-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back

        </a>

    </div>

    <div class="panel">

        <div class="panel-body">

            <form method="POST" action="<?= BASE_URL ?>index.php?action=update_customer">
<?= csrf_field(); ?>

                <!-- CUSTOMER ID -->
                <input
                    type="hidden"
                    name="id"
                    value="<?= $customer['id']; ?>">

                <div class="form-grid">

                    <div class="form-group">

                        <label>Customer Name</label>

                        <input
                            type="text"
                            name="customer_name"
                            value="<?= htmlspecialchars($customer['customer_name']); ?>"
                            required>

                    </div>

                    <div class="form-group">

                        <label>Phone</label>

                        <input
                            type="text"
                            name="phone"
                            value="<?= htmlspecialchars($customer['phone']); ?>">

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            value="<?= htmlspecialchars($customer['email']); ?>">

                    </div>

                    <div class="form-group">

                        <label>Address</label>

                        <input
                            type="text"
                            name="address"
                            value="<?= htmlspecialchars($customer['address']); ?>">

                    </div>

                </div>

                <div class="form-actions">

                    <button
                        type="submit"
                        class="primary-btn">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Update Customer

                    </button>

                    <a
                        href="<?= BASE_URL ?>index.php?action=customers"
                        class="secondary-btn">

                        Cancel

                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
