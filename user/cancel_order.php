<?php
include "../config/db.php";

$id = intval($_GET['id']);

mysqli_query($conn,"
UPDATE orders 
SET order_status='Cancelled'
WHERE id=$id
");

header("Location: payment.php");
exit();
?>
