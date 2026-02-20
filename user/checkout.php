<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['user_id'])){
    header("Location: ../index.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>

<h2>Shipping Address 🏠</h2>

<form method="POST" action="save_address.php" class="address-box">

    <input name="full_name" placeholder="Full Name" required>

    <input name="mobile" placeholder="Mobile Number" required>

    <textarea name="address" placeholder="Full Address" required></textarea>

    <input name="city" placeholder="City" required>

    <input name="state" placeholder="State" required>

    <input name="pincode" placeholder="Pincode" required>

    <button name="save_address">Continue to Payment 💳</button>

</form>

<?php include "footer.php"; ?>
