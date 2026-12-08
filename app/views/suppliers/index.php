<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- PAGE HEADER -->

    <div class="page-header">

        <div>

            <h1>Suppliers</h1>

            <p>Manage all suppliers.</p>

        </div>


        <!-- NEW SUPPLIER -->

        <a
            href="<?= BASE_URL ?>index.php?action=create_supplier"
            class="primary-btn"
        >

            <i class="fa-solid fa-plus"></i>

            New Supplier

        </a>

    </div>


    <!-- SUPPLIERS PANEL -->

    <div class="panel">

        <!-- SEARCH -->

        <div class="panel-header">

            <input
                type="text"
                id="supplierSearch"
                class="search-input"
                placeholder="Search supplier..."
                autocomplete="off"
            >

        </div>


        <!-- TABLE -->

        <div class="panel-body">

            <table
                class="custom-table"
                id="supplierTable"
            >

                <thead>

                    <tr>

                        <th class="ui-row-no">No.</th>

                        <th>Supplier</th>

                        <th>Phone</th>

                        <th>Email</th>

                        <th>Address</th>

                        <th >Status</th>

                        <th width="250">Action</th>

                    </tr>

                </thead>


                <tbody>

                <?php if (!empty($suppliers)): ?>

                    <?php $rowNumber = 1; ?>

                <?php foreach ($suppliers as $supplier): ?>

                        <tr>

                            <!-- ID -->

                            <td class="ui-row-no">
                            <?= $rowNumber++; ?>
                        </td>


                            <!-- SUPPLIER -->

                            <td>
                                <?= htmlspecialchars(
                                    $supplier['supplier_name']
                                ); ?>
                            </td>


                            <!-- PHONE -->

                            <td>
                                <?= htmlspecialchars(
                                    $supplier['phone']
                                ); ?>
                            </td>


                            <!-- EMAIL -->

                            <td>
                                <?= htmlspecialchars(
                                    $supplier['email']
                                ); ?>
                            </td>


                            <!-- ADDRESS -->

                            <td>
                                <?= htmlspecialchars(
                                    $supplier['address']
                                ); ?>
                            </td>


                            <!-- STATUS -->

                            <td>

                                <?php if (
                                    ($supplier['status'] ?? 'Active')
                                    === 'Active'
                                ): ?>

                                    <span class="badge-success">
                                        Active
                                    </span>

                                <?php else: ?>

                                    <span class="badge-danger">
                                        Inactive
                                    </span>

                                <?php endif; ?>

                            </td>


                            <!-- ACTIONS -->

                            <td>

                                <div class="action-buttons">

                                    <!-- EDIT -->

                                    <a
                                        href="<?= BASE_URL ?>index.php?action=edit_supplier&id=<?= $supplier['id']; ?>"
                                        class="edit-btn"
                                    >

                                        <i class="fa-solid fa-pen"></i>

                                        Edit

                                    </a>


                                    <!-- DELETE - ADMIN ONLY -->

                                    <?php if (
                                        isset($_SESSION['user']['role']) &&
                                        $_SESSION['user']['role'] === 'Admin'
                                    ): ?>

                                        <form method="POST" action="<?= BASE_URL ?>index.php?action=delete_supplier" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this supplier?');">
<input type="hidden" name="id" value="<?= (int)$supplier['id']; ?>">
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

                    <!-- NO SUPPLIERS -->

                    <tr>

                        <td
                            colspan="7"
                            class="empty-state"
                        >

                            <i class="fa-solid fa-truck"></i>

                            <p>No suppliers found.</p>

                            <a
                                href="<?= BASE_URL ?>index.php?action=create_supplier"
                                class="primary-btn"
                            >

                                <i class="fa-solid fa-plus"></i>

                                Add First Supplier

                            </a>

                        </td>

                    </tr>

                <?php endif; ?>


                <!-- NO SEARCH RESULTS -->

                <tr
                    id="noSupplierResults"
                    style="display: none;"
                >

                    <td
                        colspan="7"
                        style="text-align: center; padding: 30px;"
                    >

                        <i
                            class="fa-solid fa-magnifying-glass"
                            style="font-size: 22px; margin-bottom: 10px;"
                        ></i>

                        <br>

                        No suppliers found matching your search.

                    </td>

                </tr>

                </tbody>

            </table>

        </div>

    </div>

</div>


<!-- =========================
     SUPPLIER SEARCH
========================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const supplierSearch =
            document.getElementById(
                'supplierSearch'
            );

        const supplierTable =
            document.getElementById(
                'supplierTable'
            );

        const noSupplierResults =
            document.getElementById(
                'noSupplierResults'
            );


        if (
            !supplierSearch ||
            !supplierTable
        ) {

            return;

        }


        supplierSearch.addEventListener(
            'input',
            function () {

                const searchTerm =
                    this.value
                        .toLowerCase()
                        .trim();


                const rows =
                    supplierTable.querySelectorAll(
                        'tbody tr:not(#noSupplierResults)'
                    );


                let visibleRows = 0;


                rows.forEach(
                    function (row) {

                        const rowText =
                            row.textContent
                                .toLowerCase();


                        /*
                         * Do not treat the
                         * "No suppliers found"
                         * database message as
                         * a searchable supplier.
                         */

                        if (
                            row.querySelector(
                                '.empty-state'
                            )
                        ) {

                            return;

                        }


                        if (
                            rowText.includes(
                                searchTerm
                            )
                        ) {

                            row.style.display = '';

                            visibleRows++;

                        } else {

                            row.style.display = 'none';

                        }

                    }
                );


                if (
                    visibleRows === 0 &&
                    searchTerm !== ''
                ) {

                    noSupplierResults.style.display =
                        'table-row';

                } else {

                    noSupplierResults.style.display =
                        'none';

                }

            }
        );

    }
);

</script>


<?php require APP_PATH . "views/layouts/footer.php"; ?>