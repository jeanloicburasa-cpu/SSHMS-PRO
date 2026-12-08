<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <!-- PAGE HEADER -->
    <div class="page-header">

        <div>

            <h1>Edit Purchase</h1>

            <p>Update purchase invoice.</p>

        </div>

        <a
            href="<?= BASE_URL ?>index.php?action=purchases"
            class="secondary-btn">

            <i class="fa-solid fa-arrow-left"></i>

            Back

        </a>

    </div>


    <!-- FORM -->
    <form
        method="POST"
        action="<?= BASE_URL ?>index.php?action=update_purchase"
    >

        <?= csrf_field(); ?>

        <input
            type="hidden"
            name="id"
            value="<?= (int)$purchase['id']; ?>"
        >


        <!-- PURCHASE INFORMATION -->

        <div class="panel">

            <div class="panel-body">

                <div class="form-grid">

                    <!-- PURCHASE NUMBER -->

                    <div class="form-group">

                        <label>Purchase No</label>

                        <input
                            type="text"
                            value="<?= htmlspecialchars(
                                $purchase['purchase_no']
                            ); ?>"
                            readonly
                        >

                    </div>


                    <!-- PURCHASE DATE -->

                    <div class="form-group">

                        <label>Purchase Date</label>

                        <input
                            type="date"
                            name="purchase_date"
                            value="<?= htmlspecialchars(
                                $purchase['purchase_date']
                            ); ?>"
                            required
                        >

                    </div>


                    <!-- SUPPLIER -->

                    <div class="form-group">

                        <label>Supplier</label>

                        <select
                            name="supplier_id"
                            required
                        >

                            <option value="">
                                Select Supplier
                            </option>

                            <?php foreach ($suppliers as $supplier): ?>

                                <option
                                    value="<?= (int)$supplier['id']; ?>"
                                    <?= (
                                        (int)$supplier['id'] ===
                                        (int)$purchase['supplier_id']
                                    )
                                        ? 'selected'
                                        : ''
                                    ?>
                                >

                                    <?= htmlspecialchars(
                                        $supplier['supplier_name']
                                    ); ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>


                    <!-- NOTES -->

                    <div class="form-group">

                        <label>Notes</label>

                        <textarea
                            name="notes"
                            rows="3"
                        ><?= htmlspecialchars(
                            $purchase['notes'] ?? ''
                        ); ?></textarea>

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

                <table
                    class="custom-table"
                    id="purchaseTable"
                >

                    <thead>

                        <tr>

                            <th>Product</th>

                            <th width="120">
                                Qty
                            </th>

                            <th width="160">
                                Buying Price
                            </th>

                            <th width="160">
                                Total
                            </th>

                            <th width="80"></th>

                        </tr>

                    </thead>


                    <tbody id="purchaseItems">

                        <?php foreach ($items as $item): ?>

                            <tr class="purchase-row">

                                <!-- PRODUCT -->

                                <td>

                                    <select
                                        name="product_id[]"
                                        class="product-select"
                                        required
                                    >

                                        <option value="">
                                            Select Product
                                        </option>

                                        <?php foreach ($products as $product): ?>

                                            <option
                                                value="<?= (int)$product['id']; ?>"
                                                data-price="<?= htmlspecialchars(
                                                    $product['buying_price']
                                                ); ?>"
                                                <?= (
                                                    (int)$product['id'] ===
                                                    (int)$item['product_id']
                                                )
                                                    ? 'selected'
                                                    : ''
                                                ?>
                                            >

                                                <?= htmlspecialchars(
                                                    $product['product_name']
                                                ); ?>

                                            </option>

                                        <?php endforeach; ?>

                                    </select>

                                </td>


                                <!-- QUANTITY -->

                                <td>

                                    <input
                                        type="number"
                                        class="qty"
                                        name="quantity[]"
                                        value="<?= htmlspecialchars(
                                            $item['quantity']
                                        ); ?>"
                                        min="1"
                                        required
                                    >

                                </td>


                                <!-- BUYING PRICE -->

                                <td>

                                    <input
                                        type="number"
                                        class="price"
                                        name="buying_price[]"
                                        value="<?= htmlspecialchars(
                                            $item['buying_price']
                                        ); ?>"
                                        min="0"
                                        step="0.01"
                                        required
                                    >

                                </td>


                                <!-- TOTAL -->

                                <td>

                                    <input
                                        type="number"
                                        class="rowTotal"
                                        value="<?= htmlspecialchars(
                                            $item['total']
                                        ); ?>"
                                        readonly
                                    >

                                </td>


                                <!-- REMOVE -->

                                <td>

                                    <button
                                        type="button"
                                        class="delete-btn"
                                        onclick="removeRow(this)"
                                    >

                                        <i class="fa-solid fa-trash"></i>

                                    </button>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>


                <br>


                <!-- ADD PRODUCT -->

                <button
                    type="button"
                    class="primary-btn"
                    onclick="addRow()"
                >

                    <i class="fa-solid fa-plus"></i>

                    Add Product

                </button>

            </div>

        </div>


        <br>


        <!-- TOTAL -->

        <div class="panel">

            <div class="panel-body">

                <h2>

                    Total Purchase

                    <span
                        id="grandTotal"
                        style="float:right;"
                    >

                        0 RWF

                    </span>

                </h2>


                <br>


                <div class="form-actions">

                    <button
                        type="submit"
                        class="primary-btn"
                    >

                        <i class="fa-solid fa-floppy-disk"></i>

                        Update Purchase

                    </button>


                    <a
                        href="<?= BASE_URL ?>index.php?action=purchases"
                        class="secondary-btn"
                    >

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
    const qtyInput =
        row.querySelector('.qty');

    const priceInput =
        row.querySelector('.price');

    const totalInput =
        row.querySelector('.rowTotal');


    const quantity =
        parseFloat(qtyInput.value) || 0;

    const price =
        parseFloat(priceInput.value) || 0;


    const total =
        quantity * price;


    totalInput.value =
        total.toFixed(2);


    calculateGrandTotal();
}


/* =========================================================
   CALCULATE GRAND TOTAL
   ========================================================= */

function calculateGrandTotal()
{
    const rows =
        document.querySelectorAll('.purchase-row');


    let grandTotal = 0;


    rows.forEach(function(row)
    {
        const totalInput =
            row.querySelector('.rowTotal');

        grandTotal +=
            parseFloat(totalInput.value) || 0;
    });


    document.getElementById('grandTotal')
        .textContent =
        grandTotal.toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' RWF';
}


/* =========================================================
   PRODUCT PRICE
   ========================================================= */

function updateProductPrice(select)
{
    const row =
        select.closest('.purchase-row');


    const selectedOption =
        select.options[select.selectedIndex];


    const price =
        parseFloat(
            selectedOption.getAttribute('data-price')
        ) || 0;


    const priceInput =
        row.querySelector('.price');


    priceInput.value =
        price.toFixed(2);


    calculateRow(row);
}


/* =========================================================
   ADD ROW
   ========================================================= */

function addRow()
{
    const tbody =
        document.getElementById('purchaseItems');


    const firstRow =
        document.querySelector('.purchase-row');


    const newRow =
        firstRow.cloneNode(true);


    const productSelect =
        newRow.querySelector('.product-select');

    productSelect.selectedIndex = 0;


    const quantity =
        newRow.querySelector('.qty');

    quantity.value = 1;


    const price =
        newRow.querySelector('.price');

    price.value = 0;


    const total =
        newRow.querySelector('.rowTotal');

    total.value = 0;


    tbody.appendChild(newRow);


    calculateGrandTotal();
}


/* =========================================================
   REMOVE ROW
   ========================================================= */

function removeRow(button)
{
    const rows =
        document.querySelectorAll('.purchase-row');


    if (rows.length <= 1)
    {
        alert(
            'At least one product is required.'
        );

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

document.addEventListener(
    'change',
    function(event)
    {
        if (
            event.target.classList.contains(
                'product-select'
            )
        ) {
            updateProductPrice(
                event.target
            );
        }
    }
);


/* =========================================================
   QUANTITY / PRICE CHANGES
   ========================================================= */

document.addEventListener(
    'input',
    function(event)
    {
        if (
            event.target.classList.contains('qty') ||
            event.target.classList.contains('price')
        ) {

            const row =
                event.target.closest(
                    '.purchase-row'
                );


            if (row)
            {
                calculateRow(row);
            }
        }
    }
);


/* =========================================================
   INITIAL CALCULATION
   ========================================================= */

document.addEventListener(
    'DOMContentLoaded',
    function()
    {
        document
            .querySelectorAll('.purchase-row')
            .forEach(function(row)
            {
                calculateRow(row);
            });
    }
);

</script>


<?php require APP_PATH . "views/layouts/footer.php"; ?>