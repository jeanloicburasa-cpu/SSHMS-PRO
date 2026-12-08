<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">
        <div>
            <h1>Payment Receipt</h1>
            <p>Payment transaction receipt</p>
        </div>

        <div style="display:flex; gap:10px;">
            <button type="button" onclick="window.print()" class="btn btn-primary">
                <i class="fa-solid fa-print"></i> Print Receipt
            </button>

            <a href="<?= BASE_URL ?>index.php?action=invoice_sale&id=<?= (int)$payment['sale_id']; ?>"
               class="btn btn-secondary">
                <i class="fa-solid fa-arrow-left"></i> Back to Invoice
            </a>
        </div>
    </div>

    <div class="card" id="paymentReceipt">

        <div style="
            text-align:center;
            padding-bottom:20px;
            border-bottom:1px solid #ddd;
            margin-bottom:20px;
        ">
            <h2 style="margin:0;">SSHMS PRO</h2>
            <p style="margin:5px 0;color:#666;">Payment Receipt</p>
        </div>

        <div style="
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:20px;
            margin-bottom:25px;
        ">

            <div>
                <strong>Payment Date</strong><br>
                <?= htmlspecialchars($payment['payment_date']); ?>
            </div>

            <div>
                <strong>Invoice Number</strong><br>
                <?= htmlspecialchars($payment['sale_no']); ?>
            </div>

            <div>
                <strong>Payment Method</strong><br>
                <?= htmlspecialchars($payment['payment_method']); ?>
            </div>

            <div>
                <strong>Customer</strong><br>
                <?= htmlspecialchars($payment['customer_name'] ?? 'Walk-in Customer'); ?>
            </div>

            <div>
                <strong>Phone</strong><br>
                <?= htmlspecialchars($payment['phone'] ?? '-'); ?>
            </div>

            <div>
                <strong>Recorded By</strong><br>
                <?= htmlspecialchars($payment['full_name'] ?? '-'); ?>
            </div>

            <div>
                <strong>Reference</strong><br>
                <?= htmlspecialchars($payment['reference'] ?? '-'); ?>
            </div>

        </div>

        <div style="
            border:1px solid #ddd;
            border-radius:8px;
            overflow:hidden;
        ">

            <div style="
                display:flex;
                justify-content:space-between;
                padding:14px 18px;
                border-bottom:1px solid #ddd;
            ">
                <strong>Invoice Total</strong>
                <strong>
                    <?= number_format((float)$payment['total_amount'], 2); ?> RWF
                </strong>
            </div>

            <div style="
                display:flex;
                justify-content:space-between;
                padding:14px 18px;
                border-bottom:1px solid #ddd;
            ">
                <strong>This Payment</strong>
                <strong>
                    <?= number_format((float)$payment['amount'], 2); ?> RWF
                </strong>
            </div>

            <div style="
                display:flex;
                justify-content:space-between;
                padding:16px 18px;
                background:#f8f9fa;
                font-size:18px;
            ">
                <strong>Remaining Balance</strong>
                <strong>
                    <?= number_format((float)$payment['balance_after'], 2); ?> RWF
                </strong>
            </div>

        </div>

        <?php if (!empty($payment['notes'])): ?>
            <div style="
                margin-top:20px;
                padding:15px;
                background:#f8f9fa;
                border-radius:8px;
            ">
                <strong>Notes</strong>
                <p style="margin:5px 0 0;">
                    <?= nl2br(htmlspecialchars($payment['notes'])); ?>
                </p>
            </div>
        <?php endif; ?>

        <div style="
            text-align:center;
            margin-top:30px;
            padding-top:20px;
            border-top:1px solid #ddd;
            color:#666;
        ">
            <p style="margin:0;">Thank you for your payment.</p>
            <small>SSHMS PRO</small>
        </div>

    </div>

</div>

<style>
@media print {

    body * {
        visibility: hidden;
    }

    #paymentReceipt,
    #paymentReceipt * {
        visibility: visible;
    }

    #paymentReceipt {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
        box-shadow: none;
        border: none;
    }

    .page-header {
        display: none !important;
    }

    @page {
        margin: 15mm;
    }
}
</style>

<?php require APP_PATH . "views/layouts/footer.php"; ?>