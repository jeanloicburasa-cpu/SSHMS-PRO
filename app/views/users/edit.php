<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>
            <h1>Edit User</h1>
            <p>Update this user's account information.</p>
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
              action="<?= BASE_URL ?>index.php?action=update_user">
            <?= csrf_field(); ?>

            <!-- IMPORTANT: User ID -->
            <input
                type="hidden"
                name="id"
                value="<?= $user['id']; ?>"
            >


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
                        value="<?= htmlspecialchars($user['full_name']); ?>"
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
                        value="<?= htmlspecialchars($user['username']); ?>"
                        required
                    >

                </div>


                <!-- New Password -->
                <div class="form-group">

                    <label for="password">
                        New Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Leave blank to keep current password"
                    >

                    <small>
                        Leave this field empty if you do not want to change
                        the current password.
                    </small>

                </div>


                <!-- Role -->
                <div class="form-group">

                    <label for="role">
                        Role
                    </label>

                    <select id="role" name="role" required>

                        <option value="Admin"
                            <?= $user['role'] === 'Admin' ? 'selected' : ''; ?>>
                            Admin
                        </option>

                        <option value="Staff"
                            <?= $user['role'] === 'Staff' ? 'selected' : ''; ?>>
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

                        <option value="English"
                            <?= $user['language'] === 'English' ? 'selected' : ''; ?>>
                            English
                        </option>

                        <option value="Kinyarwanda"
                            <?= $user['language'] === 'Kinyarwanda' ? 'selected' : ''; ?>>
                            Kinyarwanda
                        </option>

                        <option value="French"
                            <?= $user['language'] === 'French' ? 'selected' : ''; ?>>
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

                        <option value="Active"
                            <?= $user['status'] === 'Active' ? 'selected' : ''; ?>>
                            Active
                        </option>

                        <option value="Inactive"
                            <?= $user['status'] === 'Inactive' ? 'selected' : ''; ?>>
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
                    <i class="fa-solid fa-floppy-disk"></i>
                    Update User
                </button>

            </div>

        </form>

    </div>

</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>