<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- PAGE HEADER -->
    <div class="page-header">

        <div>
            <h1>Users</h1>
            <p>Manage system users and their accounts.</p>
        </div>

        <a
            href="<?= BASE_URL ?>index.php?action=create_user"
            class="primary-btn"
        >
            <i class="fa-solid fa-user-plus"></i>
            New User
        </a>

    </div>


    <!-- SUCCESS MESSAGE -->
    <?php if (!empty($_SESSION['success'])): ?>

        <div class="alert success">
            <i class="fa-solid fa-circle-check"></i>

            <?= htmlspecialchars($_SESSION['success']); ?>
        </div>

        <?php unset($_SESSION['success']); ?>

    <?php endif; ?>


    <!-- ERROR MESSAGE -->
    <?php if (!empty($_SESSION['error'])): ?>

        <div class="alert error">
            <i class="fa-solid fa-circle-exclamation"></i>

            <?= htmlspecialchars($_SESSION['error']); ?>
        </div>

        <?php unset($_SESSION['error']); ?>

    <?php endif; ?>


    <!-- USERS TABLE -->
    <div class="table-container">

        <table>

            <thead>

                <tr>
                    <th class="ui-row-no">No.</th>
                    <th>Full Name</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Language</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th>Last Login</th>
                    <th>Actions</th>
                </tr>

            </thead>


            <tbody>

                <?php if (!empty($users)): ?>

                    <?php $number = 1; ?>

                    <?php foreach ($users as $user): ?>

                        <tr>

                            <!-- NUMBER -->
                            <td class="ui-row-no">
                                <?= $number++; ?>
                            </td>

                            <!-- FULL NAME -->
                            <td>
                                <strong>
                                    <?= htmlspecialchars($user['full_name']); ?>
                                </strong>
                            </td>


                            <!-- USERNAME -->
                            <td>
                                <span class="username">
                                    @<?= htmlspecialchars($user['username']); ?>
                                </span>
                            </td>


                            <!-- ROLE -->
                            <td>

                                <?php if ($user['role'] === 'Admin'): ?>

                                    <span class="status-badge active">
                                        <i class="fa-solid fa-shield-halved"></i>
                                        Admin
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge">
                                        <i class="fa-solid fa-user"></i>
                                        <?= htmlspecialchars($user['role']); ?>
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- LANGUAGE -->
                            <td>
                                <?= htmlspecialchars($user['language']); ?>
                            </td>


                            <!-- STATUS -->
                            <td>

                                <?php if ($user['status'] === 'Active'): ?>

                                    <span class="status-badge active">
                                        <span class="status-dot"></span>
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="status-badge inactive">
                                        <span class="status-dot"></span>
                                        Inactive
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- CREATED -->
                            <td>

                                <?php if (!empty($user['created_at'])): ?>

                                    <?= date(
                                        'd M Y',
                                        strtotime($user['created_at'])
                                    ); ?>

                                <?php else: ?>

                                    -

                                <?php endif; ?>

                            </td>


                            <!-- LAST LOGIN -->
                            <td>

                                <?php if (!empty($user['last_login'])): ?>

                                    <?= date(
                                        'd M Y H:i',
                                        strtotime($user['last_login'])
                                    ); ?>

                                <?php else: ?>

                                    <span style="color:#999;">
                                        Never
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- ACTIONS -->
                            <td>

                                <div class="action-buttons">

                                    <!-- EDIT -->
                                    <a
                                        href="<?= BASE_URL ?>index.php?action=edit_user&id=<?= $user['id']; ?>"
                                        class="edit-btn"
                                    >
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        Edit
                                    </a>


                                    <!-- DELETE -->
                                    <?php if (
                                        !isset($_SESSION['user']['id']) ||
                                        $_SESSION['user']['id'] != $user['id']
                                    ): ?>

                                        <form method="POST" action="<?= BASE_URL ?>index.php?action=delete_user" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
<input type="hidden" name="id" value="<?= (int)$user['id']; ?>">
<?= csrf_field(); ?>
<button type="submit" class="delete-btn" style="border:0;">
<i class="fa-solid fa-trash"></i> Delete
</button>
</form>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="9"
                            style="text-align:center; padding:40px;"
                        >

                            <i
                                class="fa-solid fa-users"
                                style="font-size:32px; opacity:.4; margin-bottom:10px;"
                            ></i>

                            <br>

                            <strong>No users found.</strong>

                            <br>

                            <span style="color:#888;">
                                Add a new user to get started.
                            </span>

                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php require APP_PATH . "views/layouts/footer.php"; ?>