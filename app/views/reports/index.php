<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="container-fluid report-page">

    <!-- PAGE HEADER -->
    <div class="report-header">

        <div>
            <h1>
                <i class="fa-solid fa-chart-pie"></i>
                Reports
            </h1>

            <p>
                View business reports and analytics.
            </p>
        </div>

        <a href="<?= BASE_URL ?>index.php?action=home"
           class="report-back-btn">
            <i class="fa-solid fa-arrow-left"></i>
            Back
        </a>

    </div>


    <!-- REPORT CARDS -->
    <div class="report-grid">


        <!-- SALES -->
        <a href="<?= BASE_URL ?>index.php?action=sales_report"
           class="report-card sales-report">

            <div class="report-icon">
                <i class="fa-solid fa-chart-line"></i>
            </div>

            <div class="report-content">

                <h3>Sales Report</h3>

                <p>
                    View all completed sales transactions.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>



        <!-- PURCHASES -->
        <a href="<?= BASE_URL ?>index.php?action=purchase_report"
           class="report-card purchase-report">

            <div class="report-icon">
                <i class="fa-solid fa-cart-shopping"></i>
            </div>

            <div class="report-content">

                <h3>Purchase Report</h3>

                <p>
                    View all purchases and supplier transactions.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>



        <!-- STOCK -->
        <a href="<?= BASE_URL ?>index.php?action=stock_report"
           class="report-card stock-report">

            <div class="report-icon">
                <i class="fa-solid fa-boxes-stacked"></i>
            </div>

            <div class="report-content">

                <h3>Stock Report</h3>

                <p>
                    View current inventory and stock levels.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>



        <!-- CUSTOMERS -->
        <a href="<?= BASE_URL ?>index.php?action=customer_report"
           class="report-card customer-report">

            <div class="report-icon">
                <i class="fa-solid fa-users"></i>
            </div>

            <div class="report-content">

                <h3>Customer Report</h3>

                <p>
                    View registered customers and their information.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>



        <!-- SUPPLIERS -->
        <a href="<?= BASE_URL ?>index.php?action=supplier_report"
           class="report-card supplier-report">

            <div class="report-icon">
                <i class="fa-solid fa-truck"></i>
            </div>

            <div class="report-content">

                <h3>Supplier Report</h3>

                <p>
                    View registered suppliers and their information.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>



        <!-- LOW STOCK -->
        <a href="<?= BASE_URL ?>index.php?action=low_stock_report"
           class="report-card low-stock-report">

            <div class="report-icon">
                <i class="fa-solid fa-triangle-exclamation"></i>
            </div>

            <div class="report-content">

                <h3>Low Stock</h3>

                <p>
                    View products that are running low.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>



        <!-- PRODUCT PRICE LIST -->
        <a href="<?= BASE_URL ?>product_price_report.php"
           class="report-card product-price-report">

            <div class="report-icon">
                <i class="fa-solid fa-tags"></i>
            </div>

            <div class="report-content">

                <h3>Product Price List</h3>

                <p>
                    View product names and their current selling prices.
                </p>

                <span>
                    Open Report
                    <i class="fa-solid fa-arrow-right"></i>
                </span>

            </div>

        </a>


    </div>

</div>


<?php require APP_PATH . "views/layouts/footer.php"; ?>