<?php
session_start();
include "../config/db.php";

$order_id = $_GET['order_id'];
$payment_id = $_GET['payment_id'];

/* Update Order Status */
mysqli_query($conn,"
UPDATE orders 
SET payment_status='Paid',
    payment_method='Razorpay',
    order_status='Confirmed'
WHERE id='$order_id'
");
?>

<h2 style="color:green;">Payment Successful ✅</h2>

<p>Your Payment ID: <?php echo $payment_id; ?></p>

<a href="my_orders.php">Go to My Orders 📦</a>
