<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="report-header">

        <div>
            <h1>Low Stock Report</h1>

            <p>
                Products that have reached or fallen below their minimum stock level.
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

            <div class="low-stock-section">

                <h2>
                    <i class="fa-solid fa-triangle-exclamation"
                       style="color:#dc2626;"></i>

                    Low Stock Products
                </h2>

                <p>
                    These products may need to be reordered.
                </p>

            </div>


            <?php if (!empty($products)): ?>

                <div class="table-responsive">

                    <table class="custom-table">

                        <thead>

                            <tr>
                                <th>Product</th>
                                <th>Category</th>
                                <th>Current Stock</th>
                                <th>Minimum Stock</th>
                                <th>Status</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php foreach ($products as $product): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars(
                                        $product['product_name']
                                    ); ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $product['category_name'] ?? '-'
                                    ); ?>
                                </td>

                                <td>
                                    <?= $product['stock']; ?>
                                </td>

                                <td>
                                    <?= $product['minimum_stock']; ?>
                                </td>

                                <td>

                                    <span class="stock-danger">

                                        <i class="fa-solid fa-triangle-exclamation"></i>

                                        Low Stock

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php else: ?>

                <div class="stock-good">

                    <h2>

                        <i class="fa-solid fa-circle-check"></i>

                        Stock Levels Are Good

                    </h2>

                    <p>
                        No products are currently below their minimum stock level.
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
   REPORT ACTION BUTTONS
================================ */

.report-actions {
    display: flex;
    align-items: center;
    gap: 10px;
}


/* Print button */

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


/* Back button */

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
   LOW STOCK
================================ */

.low-stock-section {
    margin-bottom: 25px;
}

.low-stock-section h2 {
    margin-bottom: 5px;
}


.stock-danger {
    display: inline-flex;
    align-items: center;
    gap: 6px;

    background: #fee2e2;
    color: #dc2626;

    padding: 6px 10px;

    border-radius: 6px;

    font-weight: 600;
}


.stock-good {
    padding: 25px 0;
}

.stock-good h2 {
    color: #16a34a;
    margin-bottom: 5px;
}

.stock-good h2 i {
    color: #16a34a;
}

.stock-good p {
    color: #64748b;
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

    .report-header {
        margin-bottom: 20px;
    }

}

</style>


<?php require APP_PATH . "views/layouts/footer.php"; ?>