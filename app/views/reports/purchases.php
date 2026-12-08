<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- REPORT HEADER -->
    <div class="report-header">

        <div class="report-title">

            <h1>Purchase Report</h1>

            <p>
                Complete list of all purchase transactions.
            </p>

        </div>


        <div class="report-actions">

            <!-- Print -->
            <button type="button"
                    onclick="window.print()"
                    class="report-print-btn">

                <i class="fa-solid fa-print"></i>
                Print Report

            </button>


            <!-- Back -->
            <a href="<?= BASE_URL ?>index.php?action=reports"
               class="report-back-btn">

                <i class="fa-solid fa-arrow-left"></i>
                Back

            </a>

        </div>

    </div>



    <!-- REPORT CARD -->
    <div class="report-panel">

        <!-- PANEL HEADER -->
        <div class="report-panel-header">

            <div>

                <h2>

                    <i class="fa-solid fa-cart-shopping"></i>

                    Purchase Transactions

                </h2>

                <p>
                    All purchases recorded in the system.
                </p>

            </div>

        </div>



        <!-- PANEL BODY -->
        <div class="report-panel-body">


            <?php if (!empty($purchases)): ?>


                <div class="report-table-wrapper">


                    <table class="purchase-report-table">


                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Purchase No</th>

                                <th>Supplier</th>

                                <th>Date</th>

                                <th>Total</th>

                            </tr>

                        </thead>



                        <tbody>


                        <?php

                        $grandTotal = 0;

                        $count = 1;

                        foreach ($purchases as $purchase):

                            $grandTotal += (float)$purchase['total_amount'];

                        ?>


                            <tr>


                                <!-- NUMBER -->
                                <td class="number-cell">

                                    <?= $count++; ?>

                                </td>



                                <!-- PURCHASE NUMBER -->
                                <td class="purchase-number">

                                    <?= htmlspecialchars(
                                        $purchase['purchase_no']
                                    ); ?>

                                </td>



                                <!-- SUPPLIER -->
                                <td>

                                    <?= htmlspecialchars(
                                        $purchase['supplier_name'] ?? '-'
                                    ); ?>

                                </td>



                                <!-- DATE -->
                                <td>

                                    <?= date(
                                        "d M Y",
                                        strtotime($purchase['purchase_date'])
                                    ); ?>

                                </td>



                                <!-- TOTAL -->
                                <td class="amount-cell">

                                    <?= number_format(
                                        $purchase['total_amount'],
                                        2
                                    ); ?>

                                    <span>RWF</span>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                        </tbody>


                    </table>


                </div>



                <!-- GRAND TOTAL -->
                <div class="purchase-report-total">


                    <div>

                        <span class="total-label">

                            Grand Total

                        </span>


                        <small>

                            <?= count($purchases); ?>

                            purchase transaction(s)

                        </small>

                    </div>



                    <strong>

                        <?= number_format(
                            $grandTotal,
                            2
                        ); ?>

                        <span>RWF</span>

                    </strong>


                </div>



                <!-- REPORT FOOTER -->
                <div class="purchase-report-footer">


                    <div>

                        <strong>
                            SSHMS PRO
                        </strong>


                        <span>
                            Sunlight Supply Hardware LTD
                        </span>

                    </div>


                    <div>

                        Generated on

                        <?= date("d F Y"); ?>

                    </div>


                </div>


            <?php else: ?>


                <!-- EMPTY STATE -->
                <div class="empty-report">


                    <i class="fa-solid fa-cart-shopping"></i>


                    <h3>
                        No Purchases Found
                    </h3>


                    <p>

                        There are currently no purchase
                        transactions recorded.

                    </p>


                </div>


            <?php endif; ?>


        </div>

    </div>

</div>



<style>

/* =========================================
   PURCHASE REPORT
========================================= */

.report-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-bottom: 28px;

    gap: 20px;

}


.report-title h1 {

    margin: 0 0 6px;

    font-size: 32px;

    font-weight: 700;

}


.report-title p {

    margin: 0;

    color: #64748b;

    font-size: 15px;

}


/* =========================================
   ACTION BUTTONS
========================================= */

.report-actions {

    display: flex;

    align-items: center;

    gap: 10px;

}


.report-print-btn,
.report-back-btn {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    gap: 8px;

    height: 42px;

    padding: 0 18px;

    border-radius: 8px;

    font-size: 14px;

    font-weight: 600;

    text-decoration: none;

    cursor: pointer;

    transition: all .2s ease;

}


/* PRINT BUTTON */

.report-print-btn {

    border: none;

    background: #10b981;

    color: white;

}


.report-print-btn:hover {

    background: #059669;

    color: white;

    transform: translateY(-1px);

}


/* BACK BUTTON */

.report-back-btn {

    background: #dc2626;

    color: white;

}


.report-back-btn:hover {

    background: #b91c1c;

    color: white;

    transform: translateY(-1px);

}


/* =========================================
   REPORT PANEL
========================================= */

.report-panel {

    background: white;

    border-radius: 16px;

    box-shadow:
        0 8px 30px rgba(15, 23, 42, .08);

    overflow: hidden;

}


/* =========================================
   PANEL HEADER
========================================= */

.report-panel-header {

    padding: 24px 28px;

    border-bottom: 1px solid #e5e7eb;

}


.report-panel-header h2 {

    margin: 0 0 5px;

    font-size: 20px;

    font-weight: 700;

    color: #172033;

}


.report-panel-header h2 i {

    margin-right: 8px;

    color: #10b981;

}


.report-panel-header p {

    margin: 0;

    color: #64748b;

    font-size: 14px;

}


/* =========================================
   PANEL BODY
========================================= */

.report-panel-body {

    padding: 26px;

}


/* =========================================
   TABLE
========================================= */

.report-table-wrapper {

    overflow-x: auto;

}


.purchase-report-table {

    width: 100%;

    border-collapse: collapse;

    min-width: 700px;

}


.purchase-report-table thead {

    background: #f1f5f9;

}


.purchase-report-table th {

    padding: 15px 16px;

    text-align: left;

    font-size: 13px;

    font-weight: 700;

    color: #334155;

    border-bottom: 2px solid #e2e8f0;

}


.purchase-report-table td {

    padding: 16px;

    font-size: 14px;

    color: #334155;

    border-bottom: 1px solid #e5e7eb;

}


.purchase-report-table tbody tr {

    transition: background .2s ease;

}


.purchase-report-table tbody tr:hover {

    background: #f8fafc;

}


/* =========================================
   NUMBER
========================================= */

.number-cell {

    width: 50px;

    color: #64748b !important;

    font-weight: 600;

}


/* =========================================
   PURCHASE NUMBER
========================================= */

.purchase-number {

    color: #059669 !important;

    font-weight: 700;

}


/* =========================================
   AMOUNT
========================================= */

.amount-cell {

    font-weight: 700;

    color: #059669 !important;

    white-space: nowrap;

}


.amount-cell span {

    font-size: 12px;

    font-weight: 600;

    margin-left: 3px;

}


/* =========================================
   GRAND TOTAL
========================================= */

.purchase-report-total {

    margin-top: 22px;

    padding: 20px 24px;

    display: flex;

    justify-content: space-between;

    align-items: center;

    background: #f0fdf4;

    border: 1px solid #bbf7d0;

    border-radius: 12px;

}


.total-label {

    display: block;

    font-size: 16px;

    font-weight: 700;

    color: #166534;

}


.purchase-report-total small {

    display: block;

    margin-top: 3px;

    color: #64748b;

}


.purchase-report-total strong {

    font-size: 24px;

    color: #15803d;

}


.purchase-report-total strong span {

    font-size: 13px;

}


/* =========================================
   FOOTER
========================================= */

.purchase-report-footer {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-top: 22px;

    padding-top: 18px;

    border-top: 1px solid #e5e7eb;

    color: #64748b;

    font-size: 13px;

}


.purchase-report-footer strong {

    display: block;

    color: #172033;

    font-size: 14px;

}


.purchase-report-footer span {

    display: block;

    margin-top: 3px;

}


/* =========================================
   EMPTY REPORT
========================================= */

.empty-report {

    text-align: center;

    padding: 60px 20px;

    color: #64748b;

}


.empty-report i {

    font-size: 45px;

    margin-bottom: 15px;

    color: #94a3b8;

}


.empty-report h3 {

    margin: 0 0 5px;

    color: #334155;

}


.empty-report p {

    margin: 0;

}


/* =========================================
   PRINT
========================================= */

@media print {


    body {

        background: white !important;

    }


    .sidebar,
    .navbar,
    .topbar,
    .report-actions {

        display: none !important;

    }


    .page {

        margin: 0 !important;

        padding: 0 !important;

        width: 100% !important;

    }


    .report-panel {

        box-shadow: none !important;

        border: 1px solid #ddd;

    }


    .report-panel-header {

        text-align: center;

    }


    .purchase-report-table th,
    .purchase-report-table td {

        border: 1px solid #ddd;

    }


    .purchase-report-total {

        border: 1px solid #ddd;

        background: white !important;

    }

}


/* =========================================
   MOBILE
========================================= */

@media (max-width: 768px) {


    .report-header {

        flex-direction: column;

        align-items: flex-start;

    }


    .report-actions {

        width: 100%;

    }


    .report-print-btn,
    .report-back-btn {

        flex: 1;

    }


    .purchase-report-total {

        flex-direction: column;

        align-items: flex-start;

        gap: 12px;

    }


    .purchase-report-footer {

        flex-direction: column;

        align-items: flex-start;

        gap: 10px;

    }

}

</style>



<?php require APP_PATH . "views/layouts/footer.php"; ?>