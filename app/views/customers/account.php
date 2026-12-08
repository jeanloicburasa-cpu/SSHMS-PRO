<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">
    <div class="page-header"><div><h1>Customer Account</h1><p>Invoice and payment history for <?= htmlspecialchars($customer['customer_name']); ?>.</p></div><a href="<?= BASE_URL ?>index.php?action=customers" class="secondary-btn"><i class="fa-solid fa-arrow-left"></i> Back to Customers</a></div>

    <div class="panel-body" style="padding:0 0 20px;display:grid;grid-template-columns:repeat(3,1fr);gap:15px;">
        <div class="panel" style="padding:20px;"><strong>Total Sales</strong><h2><?= number_format($totalSales,2); ?> RWF</h2></div>
        <div class="panel" style="padding:20px;"><strong>Total Paid</strong><h2><?= number_format($totalPaid,2); ?> RWF</h2></div>
        <div class="panel" style="padding:20px;"><strong>Outstanding</strong><h2><?= number_format($totalBalance,2); ?> RWF</h2></div>
    </div>

    <div class="panel"><div class="panel-header"><div><h3><?= htmlspecialchars($customer['customer_name']); ?></h3><p><?= htmlspecialchars($customer['phone'] ?? ''); ?> <?= !empty($customer['email']) ? ' • '.htmlspecialchars($customer['email']) : ''; ?></p></div></div><div class="panel-body"><div class="table-wrapper"><table class="custom-table"><thead><tr><th>Date</th><th>Invoice</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Action</th></tr></thead><tbody>
    <?php if(!empty($sales)): foreach($sales as $sale): $status=$sale['calculated_payment_status']; ?>
        <tr><td><?= htmlspecialchars($sale['sale_date']); ?></td><td><strong><?= htmlspecialchars($sale['sale_no']); ?></strong></td><td><?= number_format((float)$sale['total_amount'],2); ?> RWF</td><td><?= number_format((float)$sale['paid_amount'],2); ?> RWF</td><td><?= number_format((float)$sale['balance_amount'],2); ?> RWF</td><td><span class="payment-status payment-status-<?= strtolower($status); ?>"><?= htmlspecialchars(str_replace('_',' ',$status)); ?></span></td><td><a class="view-btn" href="<?= BASE_URL ?>index.php?action=invoice_sale&id=<?= (int)$sale['id']; ?>">View Invoice</a></td></tr>
    <?php endforeach; else: ?><tr><td colspan="7" class="empty-state">No sales for this customer.</td></tr><?php endif; ?>
    </tbody></table></div></div></div>
</div>
<?php require APP_PATH . "views/layouts/footer.php"; ?>
