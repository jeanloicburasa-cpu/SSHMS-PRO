<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page dashboard-page">

    <div class="page-header dashboard-header">

        <div><span class="eyebrow">
            <i class="fa-solid fa-chart-pie">

            </i> <?= t('Dashboard'); ?></span>
            <h1><?= t('Dashboard'); ?></h1><p>
                <?= t('Welcome back'); ?>, <strong>
                    <?= htmlspecialchars($user['full_name']); ?>
                </strong></p>
                </div>
        <a href="<?= BASE_URL ?>index.php?action=create_sale" class="primary-btn big-action">
            <i class="fa-solid fa-plus"></i> 
            <?= t('New Sale'); ?></a>
    </div>

    <div class="dashboard-grid dashboard-stats">
        <?php $cards=[

            ['green','fa-box','Products',$productCount],

            ['blue','fa-layer-group','Categories',$categoryCount],

            ['orange','fa-truck','Suppliers',$supplierCount],

            ['red','fa-users','Customers',$customerCount],

            ['purple','fa-receipt',"Today's Sales",$todaySalesCount],

            ['teal','fa-money-bill-wave',"Today's Revenue",number_format((float)$todaySalesTotal,0).' RWF'],

            ['danger','fa-triangle-exclamation','Low Stock',$lowStockCount]

        ]; foreach($cards as $c): ?>
            <div class="dashboard-card stat-card-modern <?= $c[0]; ?>">

                <div class="card-top"><div class="card-icon"><i class="fa-solid <?= $c[1]; ?>">

                </i></div><span class="card-arrow"><i class="fa-solid fa-chart-line"></i></span></div>

                <div class="card-info"><h4><?= t($c[2]); ?></h4>

                <h2><?= htmlspecialchars((string)$c[3]); ?></h2></div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="dashboard-lower-grid">
        <div class="panel dashboard-sales-panel">

            <div class="panel-header"><div>

                <h3><i class="fa-solid fa-clock-rotate-left"></i>

                 <?= t('Recent Sales'); ?></h3>

                 <p>Latest transactions recorded in the system.</p>

                </div><a class="panel-link" href="<?= BASE_URL ?>index.php?action=sales">

                    <?= t('View'); ?> <i class="fa-solid fa-arrow-right"></i></a></div>

            <div class="panel-body">

                <?php if(!empty($recentSales)): ?>

                <div class="table-responsive">

                    <table class="custom-table dashboard-table">

                        <thead><tr><th><?= t('Sale No'); ?></th>
                        <th><?= t('Customer'); ?></th>
                        <th><?= t('Date'); ?></th>
                        <th><?= t('Total'); ?></th></tr></thead><tbody>

                <?php foreach($recentSales as $sale): ?><tr><td>
                    <strong><?= htmlspecialchars($sale['sale_no']); ?></strong></td>
                    <td><?= htmlspecialchars($sale['customer_name']??'Walk-in'); ?></td>
                    <td><?= htmlspecialchars(date('d M Y',strtotime($sale['sale_date']))); ?></td>
                    <td><strong><?= number_format((float)$sale['total_amount'],2); ?> RWF</strong></td></tr>

                    <?php endforeach; ?>
                </tbody></table></div>
                <?php else: ?><div class="empty-state">
                    <i class="fa-solid fa-receipt"></i><strong>
                        <?= t('No sales have been recorded yet.'); ?></strong>
                        <span>Once a sale is created, it will appear here.</span></div><?php endif; ?>
            </div>
        </div>
        <div class="panel dashboard-tip-panel">
            <div class="dashboard-tip-icon">
                <i class="fa-solid fa-lightbulb"></i></div>
                <h3>Keep your stock healthy</h3>
                <p>Check the low-stock number every day and restock products before they run out.</p>
                <a href="<?= BASE_URL ?>index.php?action=low_stock_report" class="secondary-btn">
                    <?= t('Low Stock'); ?> <i class="fa-solid fa-arrow-right"></i></a></div>
    </div>
</div>
<?php require APP_PATH . "views/layouts/footer.php"; ?>