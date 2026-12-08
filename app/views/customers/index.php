<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- =========================
         PAGE HEADER
    ========================== -->

    <div class="page-header">

        <div>

            <h1>Customers</h1>

            <p>Manage all customers.</p>

        </div>


        <!-- NEW CUSTOMER -->

        <a
            href="<?= BASE_URL ?>index.php?action=create_customer"
            class="primary-btn"
        >

            <i class="fa-solid fa-plus"></i>

            New Customer

        </a>

    </div>


    <!-- =========================
         CUSTOMERS PANEL
    ========================== -->

    <div class="panel">

        <!-- SEARCH -->

        <div class="panel-header">

            <input
                type="text"
                id="customerSearch"
                class="search-input"
                placeholder="Search customer..."
                autocomplete="off"
            >

        </div>


        <!-- TABLE -->

        <div class="panel-body">

            <div class="table-wrapper">

                <table
                    class="custom-table"
                    id="customerTable"
                >

                    <thead>

                        <tr>

                            <!-- Small columns -->

                            <th
                                class="ui-row-no"
                                style="width: 45px;"
                            >
                                No.
                            </th>


                            <!-- Customer information -->

                            <th style="width: 150px;">
                                Name
                            </th>

                            <th style="width: 125px;">
                                Phone
                            </th>

                            <th style="width: 180px;">
                                Email
                            </th>

                            <th style="width: 100px;">
                                Address
                            </th>


                            <!-- Larger action column -->

                            <th
                                style="
                                    width: 280px;
                                    min-width: 280px;
                                    white-space: nowrap;
                                "
                            >
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php if (!empty($customers)): ?>

                        <?php $rowNumber = 1; ?>


                        <?php foreach ($customers as $customer): ?>

                            <tr class="customer-row">

                                <!-- =========================
                                     ROW NUMBER
                                ========================== -->

                                <td
                                    class="ui-row-no"
                                    style="text-align:center;"
                                >

                                    <?= $rowNumber++; ?>

                                </td>


                                <!-- =========================
                                     NAME
                                ========================== -->

                                <td>

                                    <?= htmlspecialchars(
                                        $customer['customer_name']
                                    ); ?>

                                </td>


                                <!-- =========================
                                     PHONE
                                ========================== -->

                                <td>

                                    <?= htmlspecialchars(
                                        $customer['phone']
                                    ); ?>

                                </td>


                                <!-- =========================
                                     EMAIL
                                ========================== -->

                                <td
                                    style="
                                        max-width:180px;
                                        overflow:hidden;
                                        text-overflow:ellipsis;
                                        white-space:nowrap;
                                    "
                                >

                                    <?= htmlspecialchars(
                                        $customer['email']
                                    ); ?>

                                </td>


                                <!-- =========================
                                     ADDRESS
                                ========================== -->

                                <td>

                                    <?= htmlspecialchars(
                                        $customer['address']
                                    ); ?>

                                </td>


                                <!-- =========================
                                     ACTIONS
                                ========================== -->

                                <td
                                    style="
                                        white-space:nowrap;
                                        min-width:280px;
                                    "
                                >

                                    <div
                                        class="action-buttons"
                                        style="
                                            display:flex;
                                            flex-wrap:nowrap;
                                            align-items:center;
                                            gap:6px;
                                            white-space:nowrap;
                                        "
                                    >

                                        <!-- ACCOUNT -->

                                        <a
                                            href="<?= BASE_URL ?>index.php?action=customer_account&id=<?= (int)$customer['id']; ?>"
                                            class="view-btn"
                                            style="white-space:nowrap;"
                                        >

                                            <i class="fa-solid fa-file-invoice-dollar"></i>

                                            Account

                                        </a>


                                        <!-- EDIT -->

                                        <a
                                            href="<?= BASE_URL ?>index.php?action=edit_customer&id=<?= (int)$customer['id']; ?>"
                                            class="edit-btn"
                                            style="white-space:nowrap;"
                                        >

                                            <i class="fa-solid fa-pen"></i>

                                            Edit

                                        </a>


                                        <!-- DELETE -->

                                        <?php if (
                                            isset($_SESSION['user']['role']) &&
                                            $_SESSION['user']['role'] === 'Admin'
                                        ): ?>

                                            <form
                                                method="POST"
                                                action="<?= BASE_URL ?>index.php?action=delete_customer"
                                                style="
                                                    display:inline;
                                                    margin:0;
                                                    padding:0;
                                                "
                                                onsubmit="return confirm('Are you sure you want to delete this customer?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= (int)$customer['id']; ?>"
                                                >

                                                <?= csrf_field(); ?>


                                                <button
                                                    type="submit"
                                                    class="delete-btn"
                                                    style="
                                                        border:0;
                                                        white-space:nowrap;
                                                        margin:0;
                                                    "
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


                        <!-- =========================
                             NO SEARCH RESULTS
                        ========================== -->

                        <tr
                            id="noCustomerResults"
                            style="display:none;"
                        >

                            <td
                                colspan="7"
                                style="
                                    text-align:center;
                                    padding:30px;
                                "
                            >

                                <i
                                    class="fa-solid fa-magnifying-glass"
                                    style="
                                        font-size:22px;
                                        margin-bottom:10px;
                                    "
                                ></i>

                                <br>

                                No customers found.

                            </td>

                        </tr>


                    <?php else: ?>


                        <!-- =========================
                             EMPTY DATABASE
                        ========================== -->

                        <tr>

                            <td
                                colspan="7"
                                class="empty-state"
                                style="
                                    text-align:center;
                                    padding:50px 20px;
                                "
                            >

                                <i
                                    class="fa-solid fa-user"
                                    style="font-size:40px;"
                                ></i>


                                <p>
                                    No customers found.
                                </p>


                                <a
                                    href="<?= BASE_URL ?>index.php?action=create_customer"
                                    class="primary-btn"
                                >

                                    <i class="fa-solid fa-plus"></i>

                                    Add First Customer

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


<!-- =========================
     CUSTOMER SEARCH
========================== -->

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const customerSearch =
            document.getElementById(
                'customerSearch'
            );

        const customerTable =
            document.getElementById(
                'customerTable'
            );

        const noCustomerResults =
            document.getElementById(
                'noCustomerResults'
            );


        if (
            !customerSearch ||
            !customerTable
        ) {

            return;

        }


        customerSearch.addEventListener(
            'input',
            function () {

                const searchTerm =
                    this.value
                        .toLowerCase()
                        .trim();


                const rows =
                    customerTable.querySelectorAll(
                        'tbody tr.customer-row'
                    );


                let visibleRows = 0;


                rows.forEach(
                    function (row) {

                        const rowText =
                            row.textContent
                                .toLowerCase();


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


                /*
                 * Only show "No customers found"
                 * when the user actually searched
                 * and nothing matched.
                 */

                if (
                    noCustomerResults &&
                    searchTerm !== '' &&
                    visibleRows === 0
                ) {

                    noCustomerResults.style.display =
                        'table-row';

                } else if (noCustomerResults) {

                    noCustomerResults.style.display =
                        'none';

                }

            }
        );

    }
);

</script>


<?php require APP_PATH . "views/layouts/footer.php"; ?>