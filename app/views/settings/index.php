<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>
            <h1>Settings</h1>
            <p>Manage your business information and system preferences.</p>
        </div>

    </div>


    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert success">
            <i class="fa-solid fa-circle-check"></i>
            <?= htmlspecialchars($_SESSION['success']); ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <?php if (!empty($_SESSION['error'])): ?>

        <div class="alert error">
            <i class="fa-solid fa-circle-exclamation"></i>
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <div class="form-container">

        <form method="POST"
              action="<?= BASE_URL ?>index.php?action=update_settings">
            <?= csrf_field(); ?>

            <input
                type="hidden"
                name="id"
                value="<?= (int)$settings['id']; ?>"
            >


            <div class="form-grid">

                <!-- Business Name -->
                <div class="form-group">

                    <label for="business_name">
                        <i class="fa-solid fa-building"></i>
                        Business Name
                    </label>

                    <input
                        type="text"
                        id="business_name"
                        name="business_name"
                        value="<?= htmlspecialchars($settings['business_name'] ?? ''); ?>"
                        placeholder="Enter business name"
                        required
                    >

                </div>


                <!-- Address -->
                <div class="form-group">

                    <label for="address">
                        <i class="fa-solid fa-location-dot"></i>
                        Address
                    </label>

                    <input
                        type="text"
                        id="address"
                        name="address"
                        value="<?= htmlspecialchars($settings['address'] ?? ''); ?>"
                        placeholder="Enter business address"
                    >

                </div>


                <!-- Phone -->
                <div class="form-group">

                    <label for="phone">
                        <i class="fa-solid fa-phone"></i>
                        Phone
                    </label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="<?= htmlspecialchars($settings['phone'] ?? ''); ?>"
                        placeholder="Enter phone number"
                    >

                </div>


                <!-- Email -->
                <div class="form-group">

                    <label for="email">
                        <i class="fa-solid fa-envelope"></i>
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars($settings['email'] ?? ''); ?>"
                        placeholder="Enter email address"
                    >

                </div>


                <!-- Currency -->
                <div class="form-group">

                    <label for="currency">
                        <i class="fa-solid fa-money-bill"></i>
                        Currency
                    </label>

                    <select
                        id="currency"
                        name="currency"
                        required
                    >

                        <option value="RWF"
                            <?= ($settings['currency'] ?? 'RWF') === 'RWF'
                                ? 'selected'
                                : ''; ?>>
                            RWF — Rwandan Franc
                        </option>

                        <option value="USD"
                            <?= ($settings['currency'] ?? '') === 'USD'
                                ? 'selected'
                                : ''; ?>>
                            USD — US Dollar
                        </option>

                        <option value="EUR"
                            <?= ($settings['currency'] ?? '') === 'EUR'
                                ? 'selected'
                                : ''; ?>>
                            EUR — Euro
                        </option>

                    </select>

                </div>


                <!-- Low Stock Limit -->
                <div class="form-group">

                    <label for="low_stock_limit">
                        <i class="fa-solid fa-boxes-stacked"></i>
                        Low Stock Limit
                    </label>

                    <input
                        type="number"
                        id="low_stock_limit"
                        name="low_stock_limit"
                        value="<?= (int)($settings['low_stock_limit'] ?? 5); ?>"
                        min="0"
                        required
                    >

                    <small>
                        Products at or below this quantity will be considered low stock.
                    </small>

                </div>

            </div>


            <div class="form-actions">

                <button
                    type="submit"
                    class="primary-btn"
                >
                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Settings
                </button>

            </div>

        </form>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>