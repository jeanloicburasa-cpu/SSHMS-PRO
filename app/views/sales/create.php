<?php require APP_PATH . "views/layouts/header.php"; ?>
<?php if (!empty($_SESSION['error'])): ?>
    <div style="
        margin: 15px 0;
        padding: 15px 18px;
        background: #fee2e2;
        color: #991b1b;
        border: 1px solid #fecaca;
        border-radius: 8px;
        font-weight: 600;
    ">
        <strong>Sale could not be saved:</strong>
        <?= htmlspecialchars($_SESSION['error']); ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['success'])): ?>
    <div style="
        margin: 15px 0;
        padding: 15px 18px;
        background: #dcfce7;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        font-weight: 600;
    ">
        <?= htmlspecialchars($_SESSION['success']); ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>
<div class="sale-page">
    <div class="sale-header">
        <div>
            <h1>Create New Sale</h1>
            <p>Create a sale, record the amount paid, and track any remaining balance.</p>
        </div>
        <a href="<?= BASE_URL ?>index.php?action=sales" class="sale-back-btn">
            <i class="fa-solid fa-arrow-left"></i> Back to Sales
        </a>
    </div>

    <form method="POST" action="<?= BASE_URL ?>index.php?action=store_sale" enctype="multipart/form-data" id="saleForm">
        <?= csrf_field(); ?>

        <div class="sale-card">
            <div class="sale-card-header"><div><h2>Sale Information</h2><p>Enter the basic information for this sale.</p></div></div>
            <div class="sale-card-body">
                <div class="sale-form-grid">
                    <div class="sale-field"><label>Sale Number</label><input type="text" name="sale_no" value="<?= htmlspecialchars($saleNo) ?>" readonly></div>
                    <div class="sale-field"><label>Customer</label>
                        <select name="customer_id" required>
                            <option value="">Select Customer</option>
                            <?php foreach($customers as $customer): ?>
                                <option value="<?= (int)$customer['id']; ?>"><?= htmlspecialchars($customer['customer_name']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="sale-field"><label>Date</label><input type="date" name="sale_date" value="<?= date('Y-m-d'); ?>" required></div>
                    <div class="sale-field"><label>Payment Method</label>
                        <select name="payment_method" id="paymentMethod">
                            <option value="Cash">Cash</option>
                            <option value="MoMo">MoMo</option>
                            <option value="Bank">Bank</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <div class="sale-card">
            <div class="sale-card-header sale-products-header">
                <div><h2>Products</h2><p>Add the products included in this sale.</p></div>
                <button type="button" id="addRow" class="sale-add-btn"><i class="fa-solid fa-plus"></i> Add Product</button>
            </div>
            <div class="sale-card-body">
                <div class="sale-table-container">
                    <table class="sale-products-table" id="productTable">
                        <thead><tr><th>Product</th><th>Qty</th><th>Price</th><th>Total</th><th>Action</th></tr></thead>
                        <tbody id="products">
                            <tr>
                                <td><select name="product_id[]" class="sale-input product" required><option value="">Select Product</option>
                                    <?php foreach($products as $product): ?>
                                        <option value="<?= (int)$product['id']; ?>" data-price="<?= htmlspecialchars($product['selling_price']); ?>"><?= htmlspecialchars($product['product_name']); ?></option>
                                    <?php endforeach; ?>
                                </select></td>
                                <td><input type="number" name="quantity[]" class="sale-input qty" value="1" min="1" required></td>
                                <td><input type="number" name="selling_price[]" class="sale-input price" value="0" min="0" step="0.01" required></td>
                                <td><input type="number" name="total[]" class="sale-input total" value="0" readonly></td>
                                <td class="sale-action-cell"><button type="button" class="sale-remove-btn remove" title="Remove product"><i class="fa-solid fa-trash"></i></button></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="sale-card">
            <div class="sale-card-header"><div><h2>Payment Summary</h2><p>Enter how much the customer is paying now. The remaining amount becomes the customer balance.</p></div></div>
            <div class="sale-card-body">
                <div class="sale-summary-grid">
                    <div class="sale-field"><label>Subtotal</label><input type="number" id="subtotal" value="0" readonly></div>
                    <div class="sale-field"><label>Discount</label><input type="number" name="discount" id="discount" value="0" min="0" step="0.01"></div>
                    <div class="sale-field"><label>Total Amount</label><input type="number" id="grandTotal" value="0" readonly></div>
                    <div class="sale-field"><label>Amount Paid Now</label><input type="number" name="amount_paid" id="amountPaid" value="0" min="0" step="0.01" required></div>
                    <div class="sale-field"><label>Remaining Balance</label><input type="number" id="balance" value="0" readonly></div>
                    <div class="sale-field"><label>Due Date <span id="dueRequired">*</span></label><input type="date" name="due_date" id="dueDate" min="<?= date('Y-m-d'); ?>"></div>
                </div>

                <div class="sale-form-grid">
                    <div class="sale-field"><label>Payment Reference <small>(optional)</small></label><input type="text" name="payment_reference" maxlength="100" placeholder="MoMo transaction / bank reference"></div>
                    <div class="sale-field"><label>Invoice Attachment <small>(optional, max 5 MB)</small></label><input type="file" name="invoice_attachment" accept=".pdf,.jpg,.jpeg,.png,.webp"></div>
                </div>

                <div class="sale-notes-grid"><div class="sale-field"><label>Notes</label><textarea name="notes" rows="4" placeholder="Enter any notes about this sale..."></textarea></div></div>

                <div class="sale-actions">
                    <a href="<?= BASE_URL ?>index.php?action=sales" class="sale-cancel-btn"><i class="fa-solid fa-xmark"></i> Cancel</a>
                    <button type="submit" class="sale-save-btn"><i class="fa-solid fa-check"></i> Save Sale</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
let amountPaidManuallyEdited = false;

function calculate() {
    let subtotal = 0;
    document.querySelectorAll('#products tr').forEach(function(row) {
        const qty = parseFloat(row.querySelector('.qty').value) || 0;
        const price = parseFloat(row.querySelector('.price').value) || 0;
        const total = qty * price;
        row.querySelector('.total').value = total.toFixed(2);
        subtotal += total;
    });
    const discount = Math.max(0, parseFloat(document.getElementById('discount').value) || 0);
    const grandTotal = Math.max(0, subtotal - discount);

    const amountPaidInput = document.getElementById('amountPaid');

    // Until the user manually enters a different amount, keep the
    // payment equal to the current invoice total.
    if (!amountPaidManuallyEdited) {
        amountPaidInput.value = grandTotal.toFixed(2);
    }

    const amountPaid = Math.max(0, parseFloat(amountPaidInput.value) || 0);
    const balance = Math.max(0, grandTotal - amountPaid);
    document.getElementById('subtotal').value = subtotal.toFixed(2);
    document.getElementById('grandTotal').value = grandTotal.toFixed(2);
    document.getElementById('balance').value = balance.toFixed(2);
    const dueDate = document.getElementById('dueDate');
    const dueRequired = document.getElementById('dueRequired');
    dueDate.required = balance > 0;
    dueRequired.style.display = balance > 0 ? '' : 'none';
    if (balance <= 0) dueDate.value = '';
    document.getElementById('amountPaid').max = grandTotal.toFixed(2);
}

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('product')) {
        const option = e.target.options[e.target.selectedIndex];
        e.target.closest('tr').querySelector('.price').value = option.dataset.price || 0;
        calculate();
    }
});

document.addEventListener('input', function(e) {
    if (e.target.id === 'amountPaid') {
        amountPaidManuallyEdited = true;
        calculate();
        return;
    }

   if (
    e.target.classList.contains('qty') ||
    e.target.classList.contains('price') ||
    e.target.id === 'discount'
) {
    calculate();
}



document.getElementById('addRow').onclick = function() {
    const firstRow = document.querySelector('#products tr');
    const newRow = firstRow.cloneNode(true);
    newRow.querySelector('.product').selectedIndex = 0;
    newRow.querySelector('.qty').value = 1;
    newRow.querySelector('.price').value = 0;
    newRow.querySelector('.total').value = 0;
    document.getElementById('products').appendChild(newRow);
    calculate();
};

document.addEventListener('click', function(e) {
    const button = e.target.closest('.remove');
    if (!button) return;
    const rows = document.querySelectorAll('#products tr');
    if (rows.length > 1) button.closest('tr').remove();
    else {
        const row = button.closest('tr');
        row.querySelector('.product').selectedIndex = 0;
        row.querySelector('.qty').value = 1;
        row.querySelector('.price').value = 0;
        row.querySelector('.total').value = 0;
    }
    calculate();
});

document.getElementById('saleForm').addEventListener('submit', function(e) {
    const total = parseFloat(document.getElementById('grandTotal').value) || 0;
    const paid = parseFloat(document.getElementById('amountPaid').value) || 0;
    if (paid < 0 || paid > total) { e.preventDefault(); alert('Amount paid cannot exceed the invoice total.'); return; }
    if (paid < total && !document.getElementById('dueDate').value) { e.preventDefault(); alert('Please enter a due date for the remaining balance.'); }
});

// Full payment is selected automatically until the user changes Amount Paid.
document.addEventListener('DOMContentLoaded', function() {
    calculate();
});
</script>

<?php require APP_PATH . "views/layouts/footer.php"; ?>
