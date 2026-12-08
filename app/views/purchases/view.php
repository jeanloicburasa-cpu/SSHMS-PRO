<?php require APP_PATH . "views/layouts/header.php"; ?>

<div class="page">

    <div class="page-header">

        <div>

            <h1>Purchase Details</h1>

            <p>View purchase invoice information.</p>

        </div>

        <div class="page-actions">

            <a
                href="<?= BASE_URL ?>index.php?action=purchases"
                class="secondary-btn">

                <i class="fa-solid fa-arrow-left"></i>

                Back

            </a>

            <a
                href="<?= BASE_URL ?>index.php?action=print_purchase&id=<?= $purchase['id']; ?>"
                target="_blank"
                class="print-btn">

                <i class="fa-solid fa-print"></i>

                Print

            </a>

        </div>

    </div>


    <!-- PURCHASE INFORMATION -->
    <div class="panel">

        <div class="panel-header">

            <h3>Purchase Information</h3>

        </div>

        <div class="panel-body">

            <div class="form-grid">

                <div>

                    <strong>Purchase No</strong>

                    <p>
                        <?= htmlspecialchars($purchase['purchase_no']); ?>
                    </p>

                </div>


                <div>

                    <strong>Supplier</strong>

                    <p>
                        <?= htmlspecialchars($purchase['supplier_name']); ?>
                    </p>

                </div>


                <div>

                    <strong>Purchase Date</strong>

                    <p>
                        <?= date(
                            'd M Y',
                            strtotime($purchase['purchase_date'])
                        ); ?>
                    </p>

                </div>


                <div>

                    <strong>Total Amount</strong>

                    <p>

                        <?= number_format(
                            $purchase['total_amount'],
                            2
                        ); ?>

                        RWF

                    </p>

                </div>

            </div>


            <?php if (!empty($purchase['notes'])): ?>

                <div class="form-group">

                    <strong>Notes</strong>

                    <p>
                        <?= nl2br(
                            htmlspecialchars($purchase['notes'])
                        ); ?>
                    </p>

                </div>

            <?php endif; ?>

        </div>

    </div>


    <br>


    <!-- PURCHASE ITEMS -->
    <div class="panel">

        <div class="panel-header">

            <h3>Purchase Items</h3>

        </div>

        <div class="panel-body">

            <table class="custom-table">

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

                                <strong>

                                    <?= number_format(
                                        $item['total'],
                                        2
                                    ); ?>

                                    RWF

                                </strong>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>

                        <td
                            colspan="5"
                            style="text-align:center;padding:30px;">

                            No purchase items found.

                        </td>

                    </tr>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>


    <br>


    <!-- TOTAL -->
    <div class="panel">

        <div class="panel-body">

            <h2>

                Total Purchase

                <span style="float:right;">

                    <?= number_format(
                        $purchase['total_amount'],
                        2
                    ); ?>

                    RWF

                </span>

            </h2>

        </div>

    </div>

</div>


<?php require APP_PATH . "views/layouts/footer.php"; ?>