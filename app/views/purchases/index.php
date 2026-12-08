<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- PAGE HEADER -->
    <div class="page-header">

        <div>

            <h1>Purchases</h1>

            <p>Manage all purchase invoices.</p>

        </div>

        <div class="page-actions">

            <!-- BACK -->
            <a
                href="<?= BASE_URL ?>index.php?action=home"
                class="secondary-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>


            <!-- NEW PURCHASE -->
            <a
                href="<?= BASE_URL ?>index.php?action=create_purchase"
                class="primary-btn">

                <i class="fa-solid fa-plus"></i>

                New Purchase

            </a>

        </div>

    </div>


    <!-- PURCHASES PANEL -->
    <div class="panel">

        <div class="panel-header">

            <div>

                <h3>Purchases</h3>

                <p>List of all purchase invoices.</p>

            </div>

        </div>


        <div class="panel-body">

            <div class="table-wrapper">

                <table class="custom-table">

                    <thead>

                        <tr>

                            <th class="ui-row-no">No.</th>

                            <th width="90">Purchase No</th>

                            <th  width="90">Supplier</th>

                            <th  width="90">Date</th>

                            <th  width="90">Total</th>

                            <th  style="
                                    width: 280px;
                                    min-width: 280px;
                                    white-space: nowrap;
                                ">Actions</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (!empty($purchases)): ?>

                        <?php $rowNumber = 1; ?>

                        <?php foreach ($purchases as $purchase): ?>

                            <tr>

                                <!-- ROW NUMBER -->
                                <td class="ui-row-no">
                                    <?= $rowNumber++; ?>
                                </td>

                                <!-- PURCHASE NUMBER -->
                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $purchase['purchase_no']
                                        ); ?>
                                    </strong>

                                </td>


                                <!-- SUPPLIER -->
                                <td>

                                    <?= htmlspecialchars(
                                        $purchase['supplier_name']
                                    ); ?>

                                </td>


                                <!-- DATE -->
                                <td>

                                    <?= date(
                                        'd M Y',
                                        strtotime($purchase['purchase_date'])
                                    ); ?>

                                </td>


                                <!-- TOTAL -->
                                <td>

                                    <strong>

                                        <?= number_format(
                                            $purchase['total_amount'],
                                            2
                                        ); ?>

                                        RWF

                                    </strong>

                                </td>


                                <!-- ACTIONS -->
                             <td>

    <div class="action-buttons">

        <!-- VIEW -->

        <a
            href="<?= BASE_URL ?>index.php?action=view_purchase&id=<?= (int)$purchase['id']; ?>"
            class="view-btn"
        >

            <i class="fa-solid fa-eye"></i>

            View

        </a>


        <!-- EDIT -->

        <a
            href="<?= BASE_URL ?>index.php?action=edit_purchase&id=<?= (int)$purchase['id']; ?>"
            class="primary-btn"
        >

            <i class="fa-solid fa-pen"></i>

            Edit

        </a>


        <?php if (
            isset($_SESSION['user']['role']) &&
            $_SESSION['user']['role'] === 'Admin'
        ): ?>

            <!-- DELETE -->

            <form
                method="POST"
                action="<?= BASE_URL ?>index.php?action=delete_purchase"
                style="display:inline;"
                onsubmit="return confirm('Are you sure you want to delete this purchase? Stock will be adjusted. Continue?');"
            >

                <input
                    type="hidden"
                    name="id"
                    value="<?= (int)$purchase['id']; ?>"
                >

                <?= csrf_field(); ?>

                <button
                    type="submit"
                    class="delete-btn"
                    style="border:0;"
                >

                    <i class="fa-solid fa-trash"></i>

                    Delete

                </button>

            </form>

        <?php endif; ?>

    </div>

</td>

                            </tr>

                        <?php endforeach; ?>


                    <?php else: ?>

                        <!-- EMPTY STATE -->
                        <tr>

                            <td
                                colspan="5"
                                class="empty-state">

                                <i class="fa-solid fa-cart-shopping"></i>

                                <p>No purchases found.</p>

                                <a
                                    href="<?= BASE_URL ?>index.php?action=create_purchase"
                                    class="primary-btn">

                                    <i class="fa-solid fa-plus"></i>

                                    Create First Purchase

                                </a>

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<?php require APP_PATH . "views/layouts/footer.php"; ?>