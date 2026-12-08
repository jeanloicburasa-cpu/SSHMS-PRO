<?php
?>

<!DOCTYPE html>
<html>

<head>

<title>
Invoice - <?= $sale['sale_no']; ?>
</title>


<style>

body
{
    font-family: Arial, sans-serif;
    font-size:14px;
}


.invoice
{
    width:800px;
    margin:auto;
}


.header
{
    text-align:center;
    margin-bottom:20px;
}


table
{
    width:100%;
    border-collapse:collapse;
}


table, th, td
{
    border:1px solid #000;
}


th, td
{
    padding:8px;
}


.total-box
{
    width:350px;
    float:right;
    margin-top:20px;
}


.text-right
{
    text-align:right;
}


.footer
{
    clear:both;
    text-align:center;
    margin-top:50px;
}


@media print
{

    .no-print
    {
        display:none;
    }

}


</style>


</head>


<body onload="window.print()">



<div class="invoice">



<div class="no-print">

<a href="javascript:history.back()">

← Back

</a>

</div>




<div class="header">


<h2>
Sunlight Supply Hardware LTD
</h2>


<h3>
SALES INVOICE
</h3>


</div>






<table style="border:none;">


<tr>


<td style="border:none;">


<b>
Invoice No:
</b>

<?= $sale['sale_no']; ?>


<br>


<b>
Customer:
</b>

<?= $sale['customer_name'] ?? 'Walk-in'; ?>


<br>


<b>
Phone:
</b>

<?= $sale['phone'] ?? '-'; ?>


</td>




<td style="border:none;" class="text-right">


<b>
Date:
</b>

<?= $sale['sale_date']; ?>


<br>


<b>
Cashier:
</b>

<?= $sale['full_name'] ?? '-'; ?>


<br>


<b>
Payment Method:
</b>

<?= htmlspecialchars($sale['payment_method']); ?>

<br>

<b>
Payment Status:
</b>

<?= htmlspecialchars(str_replace('_',' ', $sale['calculated_payment_status'] ?? $sale['payment_status'] ?? 'UNPAID')); ?>


</td>


</tr>


</table>




<br>





<table>


<thead>


<tr>


<th>
#
</th>


<th>
Product
</th>


<th>
Qty
</th>


<th>
Price
</th>


<th>
Total
</th>


</tr>


</thead>



<tbody>



<?php

$i = 1;

foreach($items as $item):

?>


<tr>


<td>
<?= $i++; ?>
</td>


<td>
<?= $item['product_name']; ?>
</td>


<td>
<?= $item['quantity']; ?>
</td>


<td>
<?= number_format($item['selling_price'],2); ?>
</td>


<td>
<?= number_format($item['total'],2); ?>
</td>


</tr>


<?php endforeach; ?>



</tbody>



</table>








<div class="total-box">


<table>


<tr>

<th>
Subtotal
</th>

<td>
<?= number_format($sale['subtotal'],2); ?>
</td>


</tr>



<tr>

<th>
Discount
</th>

<td>
<?= number_format($sale['discount'],2); ?>
</td>


</tr>



<tr>

<th>
TOTAL
</th>

<td>

<b>
<?= number_format($sale['total_amount'],2); ?>
</b>

</td>


</tr>

<tr><th>PAID</th><td><?= number_format((float)$sale['paid_amount'],2); ?></td></tr>
<tr><th>BALANCE</th><td><b><?= number_format((float)$sale['balance_amount'],2); ?></b></td></tr>



</table>


</div>





<div class="footer">


<p>
Thank you for your business.
</p>


<p>
Please come again.
</p>


</div>



</div>



</body>


</html>