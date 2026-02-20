<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['uid'])){
    header("Location: ../index.php");
    exit();
}

$order_id = $_GET['order_id'];

/* Get Order */
$order = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM orders WHERE id='$order_id'")
);

$total = $order['total_amount'] * 100;

/* Get Address */
$address = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM addresses 
    WHERE user_id='{$_SESSION['uid']}'
    ORDER BY id DESC LIMIT 1")
);
?>

<?php include "../includes/header.php"; ?>

<h2>Order Summary 🛍</h2>

<!-- ADDRESS SECTION -->
<div class="box">
    <h3>Shipping Address 🏠</h3>
    <p><b><?php echo $address['full_name']; ?></b></p>
    <p><?php echo $address['address']; ?></p>
    <p><?php echo $address['city']; ?>, <?php echo $address['state']; ?></p>
    <p>Pincode: <?php echo $address['pincode']; ?></p>
    <p>Mobile: <?php echo $address['mobile']; ?></p>
</div>

<br>

<!-- CANCEL ORDER -->
<?php if($order['order_status'] != 'Cancelled') { ?>
<a href="cancel_order.php?id=<?php echo $order_id; ?>"
   onclick="return confirm('Cancel this order?')">
   ❌ Cancel Order
</a>
<?php } ?>

<br><br>

<!-- PAYMENT SECTION -->
<div class="box">
    <h3>Total Amount: ₹<?php echo $order['total_amount']; ?></h3>

    <a href="pay_success.php?order_id=<?php echo $order_id; ?>">
        <button>Pay Now 💳</button>
    </a>
</div>

<?php if($order['payment_status'] != 'Paid'){ ?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<script>
var options = {
    "key": "YOUR_KEY_ID",
    "amount": "<?php echo $total; ?>",
    "currency": "INR",
    "name": "Genzworld",
    "description": "Order Payment",
    "handler": function (response){
        window.location = "pay_success.php?order_id=<?php echo $order_id; ?>&payment_id=" 
        + response.razorpay_payment_id;
    }
};  

var rzp1 = new Razorpay(options);

document.getElementById('rzp-button1').onclick = function(e){
    rzp1.open();
    e.preventDefault();
}

</script>

<?php } ?>

<?php include "../includes/footer.php"; ?>
