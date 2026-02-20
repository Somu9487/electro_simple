<?php
session_start();
include "../config/db.php";

$user_id = $_SESSION['user_id'];

mysqli_query($conn,"
INSERT INTO addresses(user_id,full_name,mobile,address,city,state,pincode)
VALUES(
'$user_id',
'{$_POST['full_name']}',
'{$_POST['mobile']}',
'{$_POST['address']}',
'{$_POST['city']}',
'{$_POST['state']}',
'{$_POST['pincode']}'
)");

header("Location: payment.php");
exit();
?>
