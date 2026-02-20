<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'];

$orders = mysqli_query($conn,"
SELECT * FROM orders 
WHERE user_id='$user_id'
ORDER BY id DESC
");

while($row=mysqli_fetch_assoc($orders)){
?>

<div class="order-box">
    <h3>Order ID: <?php echo $row['id']; ?></h3>
    <p>Total: ₹<?php echo $row['total_amount']; ?></p>
    <p>Payment: <?php echo $row['payment_status']; ?></p>
    <p>Status: <?php echo $row['order_status']; ?></p>
</div>

<hr>
<?php if($row['order_status'] != 'Delivered') { ?>
<a href="cancel_order.php?id=<?php echo $row['id']; ?>">
    ❌ Cancel Order
</a>
<?php } ?>
<?php } ?>
