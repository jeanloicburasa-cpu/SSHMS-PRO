<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">
        <div>
            <h1>Add User</h1>
            <p>Create a new system user.</p>
        </div>

        <a href="<?= BASE_URL ?>index.php?action=users"
           class="secondary-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>
    </div>


    <?php if (!empty($_SESSION['error'])): ?>

        <div class="alert error">
            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <div class="form-container">

        <form method="POST"
              action="<?= BASE_URL ?>index.php?action=store_user">
            <?= csrf_field(); ?>

            <div class="form-grid">

                <!-- Full Name -->
                <div class="form-group">

                    <label for="full_name">
                        Full Name
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        placeholder="Enter full name"
                        required
                    >

                </div>


                <!-- Username -->
                <div class="form-group">

                    <label for="username">
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Enter username"
                        required
                    >

                </div>


                <!-- Password -->
                <div class="form-group">

                    <label for="password">
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter password"
                        required
                    >

                </div>


                <!-- Role -->
                <div class="form-group">

                    <label for="role">
                        Role
                    </label>

                    <select id="role" name="role" required>

                        <option value="Admin">
                            Admin
                        </option>

                        <option value="Staff" selected>
                            Staff
                        </option>

                    </select>

                </div>


                <!-- Language -->
                <div class="form-group">

                    <label for="language">
                        Language
                    </label>

                    <select id="language" name="language" required>

                        <option value="English" selected>
                            English
                        </option>

                        <option value="Kinyarwanda">
                            Kinyarwanda
                        </option>

                        <option value="French">
                            French
                        </option>

                    </select>

                </div>


                <!-- Status -->
                <div class="form-group">

                    <label for="status">
                        Status
                    </label>

                    <select id="status" name="status" required>

                        <option value="Active" selected>
                            Active
                        </option>

                        <option value="Inactive">
                            Inactive
                        </option>

                    </select>

                </div>

            </div>


            <div class="form-actions">

                <a href="<?= BASE_URL ?>index.php?action=users"
                   class="secondary-btn">
                    Cancel
                </a>

                <button type="submit"
                        class="primary-btn">
                    <i class="fa-solid fa-user-plus"></i>
                    Create User
                </button>

            </div>

        </form>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>