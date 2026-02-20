<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'];

/* Get Cart Items */
$cart = mysqli_query($conn,"
SELECT c.*, p.price 
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id='$user_id'
");

$total = 0;

while($row = mysqli_fetch_assoc($cart)){
    $total += $row['price'] * $row['quantity'];
}

/* Insert Order */
mysqli_query($conn,"
INSERT INTO orders(user_id,total_amount,payment_method)
VALUES('$user_id','$total','Online')
");

$order_id = mysqli_insert_id($conn);

/* Insert Order Items */
$cart = mysqli_query($conn,"
SELECT c.*, p.price 
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id='$user_id'
");

while($row = mysqli_fetch_assoc($cart)){
    mysqli_query($conn,"
    INSERT INTO order_items(order_id,product_id,quantity,price)
    VALUES('$order_id','{$row['product_id']}','{$row['quantity']}','{$row['price']}')
    ");
}

/* Clear Cart */
mysqli_query($conn,"DELETE FROM cart WHERE user_id='$user_id'");

header("Location: payment.php?order_id=$order_id");
exit();
?>
