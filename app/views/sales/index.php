<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">
    <div class="page-header">
        <div><h1>Sales Management</h1><p>Manage all sales transactions and customer balances.</p></div>
        <div class="page-actions">
            <a href="<?= BASE_URL ?>index.php?action=home" class="secondary-btn"><i class="fa-solid fa-arrow-left"></i> Back</a>
            <a href="<?= BASE_URL ?>index.php?action=create_sale" class="primary-btn"><i class="fa-solid fa-plus"></i> New Sale</a>
        </div>
    </div>

    <div class="panel"><div class="panel-header"><div><h3>Sales</h3><p>Invoices, payments and outstanding balances.</p></div></div><div class="panel-body">
        <div class="table-wrapper"><table class="custom-table"><thead><tr>
            <th class="ui-row-no">No.</th><th>Sale No</th><th>Customer</th><th>Date</th><th>Total</th><th>Paid</th><th>Balance</th><th>Status</th><th>Actions</th>
        </tr></thead><tbody>
        <?php if(!empty($sales)): $rowNumber=1; foreach($sales as $sale): ?>
            <?php $status=$sale['calculated_payment_status'] ?? $sale['payment_status'] ?? 'UNPAID'; ?>
            <tr>
                <td class="ui-row-no"><?= $rowNumber++; ?></td>
                <td><strong><?= htmlspecialchars($sale['sale_no']); ?></strong></td>
                <td><?= htmlspecialchars($sale['customer_name'] ?? 'Walk-in'); ?></td>
                <td><?= htmlspecialchars($sale['sale_date']); ?></td>
                <td><strong><?= number_format((float)$sale['total_amount'],2); ?> RWF</strong></td>
                <td><?= number_format((float)$sale['paid_amount'],2); ?> RWF</td>
                <td><?= number_format((float)$sale['balance_amount'],2); ?> RWF</td>
                <td><span class="payment-status payment-status-<?= strtolower($status); ?>"><?= htmlspecialchars(str_replace('_',' ',$status)); ?></span></td>
                <td><div class="action-buttons">
                    <a href="<?= BASE_URL ?>index.php?action=invoice_sale&id=<?= (int)$sale['id']; ?>" class="view-btn"><i class="fa-solid fa-eye"></i> View</a>
                    <?php if(isset($_SESSION['user']['role']) && $_SESSION['user']['role']==='Admin'): ?>
                        <form method="POST" action="<?= BASE_URL ?>index.php?action=delete_sale" style="display:inline;" onsubmit="return confirm('This permanently deletes the sale and its payment history and restores the sold stock. Continue?');">
                            <input type="hidden" name="id" value="<?= (int)$sale['id']; ?>"><?= csrf_field(); ?>
                            <button type="submit" class="delete-btn" style="border:0;"><i class="fa-solid fa-trash"></i> Delete</button>
                        </form>
                    <?php endif; ?>
                </div></td>
            </tr>
        <?php endforeach; else: ?>
            <tr><td colspan="10" class="empty-state"><i class="fa-solid fa-receipt"></i><p>No sales found.</p><a href="<?= BASE_URL ?>index.php?action=create_sale" class="primary-btn"><i class="fa-solid fa-plus"></i> Create First Sale</a></td></tr>
        <?php endif; ?>
        </tbody></table></div>
    </div></div>
</div>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
