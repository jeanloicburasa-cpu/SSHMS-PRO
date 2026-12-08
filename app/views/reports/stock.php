<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- ==============================
         REPORT HEADER
    =============================== -->

    <div class="report-header">

        <div class="report-title">

            <h1>Stock Report</h1>

            <p>
                Current inventory status and stock levels.
            </p>

        </div>


        <div class="report-actions">

            <!-- PRINT -->
            <button type="button"
                    onclick="window.print()" class="report-print-btn">

                <i class="fa-solid fa-print"></i>

                Print Report

            </button>
        

            <!-- BACK -->
            <a href="<?= BASE_URL ?>index.php?action=reports"
               class="report-back-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>

        </div>

    </div>



    <!-- ==============================
         REPORT PANEL
    =============================== -->

    <div class="report-panel">


        <!-- PANEL HEADER -->

        <div class="report-panel-header">

            <div>

                <h2>

                    <i class="fa-solid fa-boxes-stacked"></i>

                    Inventory Stock

                </h2>

                <p>
                    Current quantity, buying price and selling price.
                </p>

            </div>

        </div>



        <!-- PANEL BODY -->

        <div class="report-panel-body">


            <?php if (!empty($products)): ?>


                <div class="stock-summary">

                    <?php

                    $totalProducts = count($products);

                    $lowStock = 0;

                    $totalUnits = 0;

                    foreach ($products as $product) {

                        $totalUnits += (float)$product['stock'];

                        if (
                            $product['stock']
                            <=
                            $product['minimum_stock']
                        ) {

                            $lowStock++;

                        }

                    }

                    ?>


                    <!-- TOTAL PRODUCTS -->

                    <div class="stock-stat">

                        <div class="stock-stat-icon">

                            <i class="fa-solid fa-box"></i>

                        </div>

                        <div>

                            <span>
                                Products
                            </span>

                            <strong>
                                <?= $totalProducts; ?>
                            </strong>

                        </div>

                    </div>



                    <!-- TOTAL UNITS -->

                    <div class="stock-stat">

                        <div class="stock-stat-icon">

                            <i class="fa-solid fa-cubes"></i>

                        </div>

                        <div>

                            <span>
                                Total Units
                            </span>

                            <strong>
                                <?= number_format($totalUnits); ?>
                            </strong>

                        </div>

                    </div>



                    <!-- LOW STOCK -->

                    <div class="stock-stat low">

                        <div class="stock-stat-icon">

                            <i class="fa-solid fa-triangle-exclamation"></i>

                        </div>

                        <div>

                            <span>
                                Low Stock
                            </span>

                            <strong>
                                <?= $lowStock; ?>
                            </strong>

                        </div>

                    </div>

                </div>



                <!-- ==============================
                     STOCK TABLE
                =============================== -->

                <div class="report-table-wrapper">

                    <table class="stock-report-table">

                        <thead>

                            <tr>

                                <th>#</th>

                                <th>Product</th>

                                <th>Category</th>

                                <th>Buying Price</th>

                                <th>Selling Price</th>

                                <th>Stock</th>

                                <th>Status</th>

                            </tr>

                        </thead>


                        <tbody>


                        <?php

                        $count = 1;

                        foreach ($products as $product):

                            $isLow =
                                $product['stock']
                                <=
                                $product['minimum_stock'];

                        ?>


                            <tr>


                                <!-- NUMBER -->

                                <td class="number-cell">

                                    <?= $count++; ?>

                                </td>



                                <!-- PRODUCT -->

                                <td class="product-name-cell">

                                    <?= htmlspecialchars(
                                        $product['product_name']
                                    ); ?>

                                </td>



                                <!-- CATEGORY -->

                                <td>

                                    <?= htmlspecialchars(
                                        $product['category_id'] ?? '-'
                                    ); ?>

                                </td>



                                <!-- BUYING -->

                                <td class="price-cell">

                                    <?= number_format(
                                        $product['buying_price'],
                                        2
                                    ); ?>

                                    <span>RWF</span>

                                </td>



                                <!-- SELLING -->

                                <td class="price-cell">

                                    <?= number_format(
                                        $product['selling_price'],
                                        2
                                    ); ?>

                                    <span>RWF</span>

                                </td>



                                <!-- STOCK -->

                                <td class="stock-number">

                                    <?= number_format(
                                        $product['stock']
                                    ); ?>

                                </td>



                                <!-- STATUS -->

                                <td>

                                    <?php if ($isLow): ?>

                                        <span class="stock-status danger">

                                            <i class="fa-solid fa-triangle-exclamation"></i>

                                            Low Stock

                                        </span>

                                    <?php else: ?>

                                        <span class="stock-status good">

                                            <i class="fa-solid fa-circle-check"></i>

                                            In Stock

                                        </span>

                                    <?php endif; ?>

                                </td>


                            </tr>


                        <?php endforeach; ?>


                        </tbody>

                    </table>

                </div>



                <!-- ==============================
                     REPORT FOOTER
                =============================== -->

                <div class="stock-report-footer">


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

                    <i class="fa-solid fa-box-open"></i>

                    <h3>
                        No Products Found
                    </h3>

                    <p>
                        There are currently no products in inventory.
                    </p>

                </div>


            <?php endif; ?>


        </div>

    </div>

</div>



<style>

/* =========================================
   REPORT HEADER
========================================= */

.report-header {

    display: flex;

    justify-content: space-between;

    align-items: center;

    gap: 20px;

    margin-bottom: 28px;

}


.report-title h1 {

    margin: 0 0 6px;

    font-size: 32px;

    font-weight: 700;

    color: #172033;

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


/* GREEN PRINT */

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


/* RED BACK */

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
   PANEL
========================================= */

.report-panel {

    background: white;

    border-radius: 16px;

    overflow: hidden;

    box-shadow:
        0 8px 30px rgba(15, 23, 42, .08);

}


.report-panel-header {

    padding: 24px 28px;

    border-bottom: 1px solid #e5e7eb;

}


.report-panel-header h2 {

    margin: 0 0 5px;

    font-size: 20px;

    color: #172033;

}


.report-panel-header h2 i {

    color: #10b981;

    margin-right: 8px;

}


.report-panel-header p {

    margin: 0;

    color: #64748b;

    font-size: 14px;

}


.report-panel-body {

    padding: 26px;

}


/* =========================================
   STOCK SUMMARY
========================================= */

.stock-summary {

    display: grid;

    grid-template-columns:
        repeat(3, 1fr);

    gap: 16px;

    margin-bottom: 24px;

}


.stock-stat {

    display: flex;

    align-items: center;

    gap: 15px;

    padding: 18px;

    background: #f8fafc;

    border: 1px solid #e2e8f0;

    border-radius: 12px;

}


.stock-stat-icon {

    width: 45px;

    height: 45px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background: #dcfce7;

    color: #16a34a;

    font-size: 18px;

}


.stock-stat span {

    display: block;

    color: #64748b;

    font-size: 13px;

}


.stock-stat strong {

    display: block;

    margin-top: 3px;

    font-size: 22px;

    color: #172033;

}


.stock-stat.low .stock-stat-icon {

    background: #fee2e2;

    color: #dc2626;

}


.stock-stat.low strong {

    color: #dc2626;

}


/* =========================================
   TABLE
========================================= */

.report-table-wrapper {

    width: 100%;

    overflow-x: auto;

}


.stock-report-table {

    width: 100%;

    min-width: 850px;

    border-collapse: collapse;

}


.stock-report-table thead {

    background: #f1f5f9;

}


.stock-report-table th {

    padding: 15px;

    text-align: left;

    font-size: 13px;

    font-weight: 700;

    color: #334155;

    border-bottom: 2px solid #e2e8f0;

}


.stock-report-table td {

    padding: 15px;

    font-size: 14px;

    color: #334155;

    border-bottom: 1px solid #e5e7eb;

}


.stock-report-table tbody tr {

    transition: background .2s ease;

}


.stock-report-table tbody tr:hover {

    background: #f8fafc;

}


/* =========================================
   CELLS
========================================= */

.number-cell {

    width: 45px;

    color: #64748b !important;

    font-weight: 600;

}


.product-name-cell {

    font-weight: 700;

    color: #172033 !important;

}


.price-cell {

    white-space: nowrap;

    font-weight: 600;

}


.price-cell span {

    font-size: 11px;

    color: #64748b;

}


.stock-number {

    font-weight: 700;

    font-size: 15px !important;

}


/* =========================================
   STOCK STATUS
========================================= */

.stock-status {

    display: inline-flex;

    align-items: center;

    gap: 6px;

    padding: 6px 10px;

    border-radius: 20px;

    font-size: 12px;

    font-weight: 700;

}


.stock-status.good {

    background: #dcfce7;

    color: #15803d;

}


.stock-status.danger {

    background: #fee2e2;

    color: #dc2626;

}


/* =========================================
   FOOTER
========================================= */

.stock-report-footer {

    display: flex;

    justify-content: space-between;

    align-items: center;

    margin-top: 22px;

    padding-top: 18px;

    border-top: 1px solid #e5e7eb;

    color: #64748b;

    font-size: 13px;

}


.stock-report-footer strong {

    display: block;

    color: #172033;

    font-size: 14px;

}


.stock-report-footer span {

    display: block;

    margin-top: 3px;

}


/* =========================================
   EMPTY
========================================= */

.empty-report {

    text-align: center;

    padding: 60px 20px;

    color: #64748b;

}


.empty-report i {

    font-size: 45px;

    color: #94a3b8;

    margin-bottom: 15px;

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


    .stock-summary {

        display: flex;

    }


    .stock-stat {

        flex: 1;

    }


    .stock-report-table th,
    .stock-report-table td {

        border: 1px solid #ddd;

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


    .stock-summary {

        grid-template-columns: 1fr;

    }


    .stock-report-footer {

        flex-direction: column;

        align-items: flex-start;

        gap: 10px;

    }

}

</style>



<?php require APP_PATH . "views/layouts/footer.php"; ?>