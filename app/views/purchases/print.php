<!DOCTYPE html>

<html>

<head>

    <meta charset="UTF-8">

    <title>
        Purchase <?= htmlspecialchars($purchase['purchase_no']); ?>
    </title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            color: #222;
        }

        .invoice {
            max-width: 900px;
            margin: auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            margin-bottom: 5px;
        }

        .info {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 30px;
        }

        .info div {
            padding: 8px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #f2f2f2;
        }

        .total {
            text-align: right;
            margin-top: 25px;
            font-size: 20px;
            font-weight: bold;
        }

        .notes {
            margin-top: 25px;
        }

        @media print {

            body {
                margin: 10px;
            }

            .no-print {
                display: none;
            }

        }

    </style>

</head>


<body>

<div class="invoice">

    <div class="header">

        <h1>Purchase Invoice</h1>

        <p>
            Purchase No:
            <strong>
                <?= htmlspecialchars($purchase['purchase_no']); ?>
            </strong>
        </p>

    </div>


    <div class="info">

        <div>

            <strong>Supplier:</strong><br>

            <?= htmlspecialchars(
                $purchase['supplier_name']
            ); ?>

        </div>


        <div>

            <strong>Purchase Date:</strong><br>

            <?= date(
                'd M Y',
                strtotime($purchase['purchase_date'])
            ); ?>

        </div>

    </div>


    <table>

        <thead>

            <tr>

                <th>#</th>

                <th>Product</th>

                <th>Quantity</th>

                <th>Buying Price</th>

                <th>Total</th>

            </tr>

        </thead>


        <tbody>

        <?php if (!empty($items)): ?>

            <?php foreach ($items as $key => $item): ?>

                <tr>

                    <td>
                        <?= $key + 1; ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item['product_name']
                        ); ?>
                    </td>

                    <td>
                        <?= htmlspecialchars(
                            $item['quantity']
                        ); ?>
                    </td>

                    <td>

                        <?= number_format(
                            $item['buying_price'],
                            2
                        ); ?>

                        RWF

                    </td>

                    <td>

                        <?= number_format(
                            $item['total'],
                            2
                        ); ?>

                        RWF

                    </td>

                </tr>

            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>

    </table>


    <div class="total">

        Total Purchase:

        <?= number_format(
            $purchase['total_amount'],
            2
        ); ?>

        RWF

    </div>


    <?php if (!empty($purchase['notes'])): ?>

        <div class="notes">

            <strong>Notes:</strong>

            <p>
                <?= nl2br(
                    htmlspecialchars($purchase['notes'])
                ); ?>
            </p>

        </div>

    <?php endif; ?>


    <div
        class="no-print"
        style="text-align:center;margin-top:30px;">

        <button
            onclick="window.print()"
            style="padding:10px 20px;cursor:pointer;">

            Print

        </button>

    </div>

</div>


<script>

    window.onload = function() {
        window.print();
    };

</script>

</body>

</html>