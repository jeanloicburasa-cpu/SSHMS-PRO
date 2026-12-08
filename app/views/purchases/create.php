<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>

            <h1>New Purchase</h1>

            <p>Create a new purchase invoice.</p>

        </div>

        <a href="<?= BASE_URL ?>index.php?action=purchases" class="secondary-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back

        </a>

    </div>


<form method="POST" action="<?= BASE_URL ?>index.php?action=store_purchase">
    <?= csrf_field(); ?>

    <!-- PURCHASE INFORMATION -->

    <div class="panel">

        <div class="panel-body">

            <div class="form-grid">

                <div class="form-group">

                    <label>Purchase No</label>

                    <input
                        type="text"
                        name="purchase_no"
                        value="<?= htmlspecialchars($purchaseNo); ?>"
                        readonly>

                </div>


                <div class="form-group">

                    <label>Purchase Date</label>

                    <input
                        type="date"
                        name="purchase_date"
                        value="<?= date('Y-m-d'); ?>"
                        required>

                </div>


                <div class="form-group">

                    <label>Supplier</label>

                    <select name="supplier_id" required>

                        <option value="">Select Supplier</option>

                        <?php foreach($suppliers as $supplier): ?>

                            <option value="<?= $supplier['id']; ?>">

                                <?= htmlspecialchars($supplier['supplier_name']); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="form-group">

                    <label>Notes</label>

                    <textarea
                        name="notes"
                        rows="3"></textarea>

                </div>

            </div>

        </div>

    </div>


    <br>


    <!-- PURCHASE ITEMS -->

    <div class="panel">

        <div class="panel-header">

            <h3>Purchase Items</h3>

        </div>

        <div class="panel-body">

            <table class="custom-table" id="purchaseTable">

                <thead>

                    <tr>

                        <th>Product</th>
                        <th width="120">Qty</th>
                        <th width="160">Buying Price</th>
                        <th width="160">Total</th>
                        <th width="80"></th>

                    </tr>

                </thead>


                <tbody id="purchaseItems">

                    <tr class="purchase-row">

                        <td>

                            <select
                                name="product_id[]"
                                class="product-select"
                                required>

                                <option value="">Select Product</option>

                                <?php foreach($products as $product): ?>

                                    <option
                                        value="<?= $product['id']; ?>"
                                        data-price="<?= htmlspecialchars($product['buying_price']); ?>">

                                        <?= htmlspecialchars($product['product_name']); ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        </td>


                        <td>

                            <input
                                type="number"
                                class="qty"
                                name="quantity[]"
                                value="1"
                                min="1"
                                required>

                        </td>


                        <td>

                            <input
                                type="number"
                                class="price"
                                name="buying_price[]"
                                value="0"
                                min="0"
                                step="0.01"
                                required>

                        </td>


                        <td>

                            <input
                                type="number"
                                class="rowTotal"
                                name="total[]"
                                value="0"
                                readonly>

                        </td>


                        <td>

                            <button
                                type="button"
                                class="delete-btn"
                                onclick="removeRow(this)">

                                <i class="fa-solid fa-trash"></i>

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>


            <br>


            <button
                type="button"
                class="primary-btn"
                onclick="addRow()">

                <i class="fa-solid fa-plus"></i>

                Add Product

            </button>

        </div>

    </div>


    <br>


    <!-- TOTAL PURCHASE -->

    <div class="panel">

        <div class="panel-body">

            <h2>

                Total Purchase

                <span
                    id="grandTotal"
                    style="float:right;">

                    0 RWF

                </span>

            </h2>


            <br>


            <div class="form-actions">

                <button
                    type="submit"
                    class="primary-btn">

                    <i class="fa-solid fa-floppy-disk"></i>

                    Save Purchase

                </button>


                <a
                    href="<?= BASE_URL ?>index.php?action=purchases"
                    class="secondary-btn">

                    Cancel

                </a>

            </div>

        </div>

    </div>

</form>

</div>


<script>

/* =========================================================
   CALCULATE ONE ROW
   ========================================================= */

function calculateRow(row)
{
    const qtyInput = row.querySelector('.qty');
    const priceInput = row.querySelector('.price');
    const totalInput = row.querySelector('.rowTotal');

    const quantity = parseFloat(qtyInput.value) || 0;
    const price = parseFloat(priceInput.value) || 0;

    const total = quantity * price;

    totalInput.value = total.toFixed(2);

    calculateGrandTotal();
}


/* =========================================================
   CALCULATE GRAND TOTAL
   ========================================================= */

function calculateGrandTotal()
{
    const rows = document.querySelectorAll('.purchase-row');

    let grandTotal = 0;

    rows.forEach(function(row)
    {
        const totalInput = row.querySelector('.rowTotal');

        grandTotal += parseFloat(totalInput.value) || 0;
    });

    document.getElementById('grandTotal').textContent =
        grandTotal.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' RWF';
}


/* =========================================================
   GET PRODUCT BUYING PRICE
   ========================================================= */

function updateProductPrice(select)
{
    const row = select.closest('.purchase-row');

    const selectedOption =
        select.options[select.selectedIndex];

    const price =
        parseFloat(selectedOption.getAttribute('data-price')) || 0;

    const priceInput =
        row.querySelector('.price');

    priceInput.value = price.toFixed(2);

    calculateRow(row);
}


/* =========================================================
   ADD PRODUCT ROW
   ========================================================= */

function addRow()
{
    const tbody =
        document.getElementById('purchaseItems');

    const firstRow =
        document.querySelector('.purchase-row');

    const newRow =
        firstRow.cloneNode(true);


    /* Reset product */

    const productSelect =
        newRow.querySelector('.product-select');

    productSelect.selectedIndex = 0;


    /* Reset quantity */

    const quantity =
        newRow.querySelector('.qty');

    quantity.value = 1;


    /* Reset price */

    const price =
        newRow.querySelector('.price');

    price.value = 0;


    /* Reset total */

    const total =
        newRow.querySelector('.rowTotal');

    total.value = 0;


    tbody.appendChild(newRow);

    calculateGrandTotal();
}


/* =========================================================
   REMOVE PRODUCT ROW
   ========================================================= */

function removeRow(button)
{
    const rows =
        document.querySelectorAll('.purchase-row');


    /* Keep at least one row */

    if(rows.length <= 1)
    {
        alert('At least one product is required.');
        return;
    }


    const row =
        button.closest('.purchase-row');

    row.remove();

    calculateGrandTotal();
}


/* =========================================================
   PRODUCT SELECTION
   ========================================================= */

document.addEventListener('change', function(event)
{
    if(event.target.classList.contains('product-select'))
    {
        updateProductPrice(event.target);
    }
});


/* =========================================================
   QUANTITY / PRICE CHANGES
   ========================================================= */

document.addEventListener('input', function(event)
{
    if(
        event.target.classList.contains('qty') ||
        event.target.classList.contains('price')
    )
    {
        const row =
            event.target.closest('.purchase-row');

        if(row)
        {
            calculateRow(row);
        }
    }
});


/* =========================================================
   INITIAL CALCULATION
   ========================================================= */

document.addEventListener('DOMContentLoaded', function()
{
    document.querySelectorAll('.purchase-row')
        .forEach(function(row)
        {
            calculateRow(row);
        });
});

</script>


<?php require APP_PATH . "views/layouts/footer.php"; ?>