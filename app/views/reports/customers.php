<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="report-header">

        <div>

            <h1>Customer Report</h1>

            <p>
                Complete list of registered customers.
            </p>

        </div>

        <div class="report-actions">

            <button
                onclick="window.print()"
                class="print-btn">

                <i class="fa-solid fa-print"></i>

                Print Report

            </button>

            <a
                href="<?= BASE_URL ?>index.php?action=reports"
                class="back-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>

        </div>

    </div>


    <div class="panel">

        <div class="panel-body">

            <?php if (!empty($customers)): ?>

                <div class="table-responsive">

                    <table class="custom-table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Customer Name</th>

                                <th>Phone</th>

                                <th>Email</th>

                                <th>Address</th>

                            </tr>

                        </thead>

                        <tbody>

                        <?php

                        $count = 1;

                        foreach ($customers as $customer):

                        ?>

                            <tr>

                                <td>
                                    <?= $count++; ?>
                                </td>

                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $customer['customer_name']
                                        ); ?>

                                    </strong>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $customer['phone'] ?? '-'
                                    ); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $customer['email'] ?? '-'
                                    ); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $customer['address'] ?? '-'
                                    ); ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="empty-report">

                    <i class="fa-solid fa-users"></i>

                    <h2>No Customers Found</h2>

                    <p>
                        There are currently no registered customers.
                    </p>

                </div>

            <?php endif; ?>


            <div class="report-footer">

                Generated on <?= date("d F Y"); ?>

                <br>

                SSHMS PRO — Sunlight Supply Hardware LTD

            </div>

        </div>

    </div>

</div>


<style>

/* ================================
   REPORT ACTIONS
================================ */

.report-actions {

    display: flex;

    align-items: center;

    gap: 10px;

}


/* ================================
   PRINT BUTTON
================================ */

.print-btn {

    border: none;

    background: #10b981;

    color: white;

    padding: 10px 18px;

    border-radius: 8px;

    font-weight: 600;

    cursor: pointer;

    transition: 0.2s;

}

.print-btn:hover {

    background: #059669;

    transform: translateY(-1px);

}


/* ================================
   BACK BUTTON
================================ */

.back-btn {

    display: inline-flex;

    align-items: center;

    gap: 7px;

    background: #dc2626;

    color: white;

    padding: 10px 18px;

    border-radius: 8px;

    text-decoration: none;

    font-weight: 600;

    transition: 0.2s;

}

.back-btn:hover {

    background: #b91c1c;

    color: white;

    transform: translateY(-1px);

}


/* ================================
   EMPTY REPORT
================================ */

.empty-report {

    text-align: center;

    padding: 50px 20px;

    color: #64748b;

}

.empty-report i {

    font-size: 45px;

    margin-bottom: 15px;

    color: #94a3b8;

}

.empty-report h2 {

    color: #1e293b;

    margin-bottom: 5px;

}


/* ================================
   REPORT FOOTER
================================ */

.report-footer {

    margin-top: 30px;

    padding-top: 20px;

    border-top: 1px solid #e2e8f0;

    text-align: center;

    color: #64748b;

    line-height: 1.8;

}


/* ================================
   PRINT
================================ */

@media print {

    .sidebar,
    .topbar,
    .report-actions,
    .search-box,
    .notification {

        display: none !important;

    }

    .page {

        margin: 0;

        width: 100%;

    }

    .panel {

        box-shadow: none !important;

        border: none !important;

    }

}

</style>


<?php require APP_PATH . "views/layouts/footer.php"; ?>