```php
<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>
            <h1>New Customer</h1>
            <p>Add a customer.</p>
        </div>

        <a href="<?= BASE_URL ?>index.php?action=customers" class="secondary-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>

    </div>

    <div class="panel">

        <div class="panel-body">

            <form method="POST" action="<?= BASE_URL ?>index.php?action=store_customer">

                <?= csrf_field(); ?>

                <div class="form-grid">

                    <div class="form-group">

                        <label>Customer Name</label>

                        <input
                            type="text"
                            name="customer_name"
                            required
                            autocomplete="name"
                        >

                    </div>

                    <div class="form-group">

                        <label>Phone <span style="color:red;">*</span></label>

                        <input
                            type="text"
                            name="phone"
                            required
                            autocomplete="tel"
                            placeholder="Enter customer phone number"
                        >

                        <small style="color:#666;">
                            Phone number must be unique.
                        </small>

                    </div>

                    <div class="form-group">

                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            autocomplete="email"
                        >

                    </div>

                    <div class="form-group">

                        <label>Address</label>

                        <input
                            type="text"
                            name="address"
                            autocomplete="street-address"
                        >

                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="primary-btn">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Save Customer

                    </button>

                    <a
                        href="<?= BASE_URL ?>index.php?action=customers"
                        class="secondary-btn"
                    >
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
```
