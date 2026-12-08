<?php
/**
 * SSHMS PRO - Product Price Report
 * Standalone hosted report. No database changes.
 */

require_once __DIR__ . '/bootstrap.php';

AuthMiddleware::check();

global $pdo;

$page_title = 'Product Price List';

$stmt = $pdo->query("
    SELECT product_name, selling_price
    FROM products
    ORDER BY product_name ASC
");

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

require APP_PATH . 'views/layouts/header.php';
?>

<div class="page">

    <div class="page-header">
        <div>
            <h1>
                <i class="fa-solid fa-tags"></i>
                Product Price List
            </h1>
            <p>Product names and their current selling prices.</p>
        </div>

        <div class="page-actions">
            <button type="button" class="primary-btn" onclick="window.print();">
                <i class="fa-solid fa-print"></i>
                Print
            </button>

            <a href="<?= BASE_URL ?>index.php?action=reports" class="secondary-btn">
                <i class="fa-solid fa-arrow-left"></i>
                Back to Reports
            </a>
        </div>
    </div>

    <div class="panel">

        <div class="panel-header">
            <div>
                <h3>Product Prices</h3>
                <p>
                    <?= count($products); ?>
                    product<?= count($products) === 1 ? '' : 's'; ?>
                </p>
            </div>
        </div>

        <div class="panel-body">

            <?php if (empty($products)): ?>

                <div class="empty-state">
                    <i class="fa-solid fa-box-open"></i>
                    <strong>No products found.</strong>
                    <p>There are currently no products in the system.</p>
                </div>

            <?php else: ?>

                <div class="table-wrapper">
                    <table class="custom-table product-price-report-table">
                        <thead>
                            <tr>
                                <th class="ui-row-no">No.</th>
                                <th>Product Name</th>
                                <th class="price-column">Price</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($products as $number => $product): ?>
                                <tr>
                                    <td class="ui-row-no"><?= $number + 1; ?></td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars(
                                                $product['product_name'] ?? '',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ); ?>
                                        </strong>
                                    </td>

                                    <td class="price-column">
                                        <strong>
                                            <?= number_format(
                                                (float)($product['selling_price'] ?? 0),
                                                2
                                            ); ?>
                                            RWF
                                        </strong>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<style>
.product-price-report-table {
    min-width: 600px;
}

.product-price-report-table th,
.product-price-report-table td {
    padding: 14px 16px;
}

.product-price-report-table .price-column {
    text-align: right;
    white-space: nowrap;
    width: 180px;
}

.product-price-report-table tbody tr:hover {
    background: #f8fafc;
}

@media print {
    .sidebar,
    .topbar,
    .page-header .page-actions {
        display: none !important;
    }

    .main {
        margin-left: 0 !important;
        width: 100% !important;
    }

    .content {
        padding: 0 !important;
    }

    .page {
        max-width: none !important;
    }

    .panel {
        border: none !important;
        box-shadow: none !important;
    }

    .panel-header {
        border-bottom: 2px solid #172033 !important;
    }

    .custom-table {
        min-width: 0 !important;
    }

    body {
        background: #ffffff !important;
        color: #000000 !important;
    }
}
</style>

<?php require APP_PATH . 'views/layouts/footer.php'; ?>
