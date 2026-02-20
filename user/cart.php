<?php
@session_start();
include "../config/db.php";

/* LOGIN CHECK */
if(!isset($_SESSION['uid'])){
    header("Location: ../index.php");
    exit();
}

$uid = $_SESSION['uid'];

/* ADD TO CART */
if(isset($_GET['add'])){
    $pid = $_GET['add'];

    $check = mysqli_query($conn,"SELECT * FROM cart 
    WHERE user_id='$uid' AND product_id='$pid'");
    
    if(mysqli_num_rows($check) > 0){
        mysqli_query($conn,"UPDATE cart 
        SET quantity = quantity + 1 
        WHERE user_id='$uid' AND product_id='$pid'");
    } else {
        mysqli_query($conn,"INSERT INTO cart(user_id,product_id,quantity) 
        VALUES('$uid','$pid',1)");
    }
}

/* FETCH CART DATA */
$cart = mysqli_query($conn,"
SELECT c.*, p.name, p.price, p.image 
FROM cart c
JOIN products p ON c.product_id = p.id
WHERE c.user_id = '$uid'
");

$total = 0;
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Your Cart 🛒</h2>
<a href="dashboard.php">⬅ Back</a>
<hr>

<?php if(mysqli_num_rows($cart) > 0){ ?>

<?php while($row = mysqli_fetch_assoc($cart)) { ?>

<div class="cart-box">

    <img src="../assets/<?php echo $row['image']; ?>" width="100">

    <div class="product-info">
        <h3><?php echo $row['name']; ?></h3>
        <p>₹<?php echo $row['price']; ?></p>
    </div>

    <div class="qty-box">
        <a href="update_cart.php?minus=<?php echo $row['id']; ?>">➖</a>
        <span><?php echo $row['quantity']; ?></span>
        <a href="update_cart.php?plus=<?php echo $row['id']; ?>">➕</a>
    </div>

    <a class="remove-btn"
       href="update_cart.php?delete=<?php echo $row['id']; ?>"
       onclick="return confirm('Remove from cart?')">
       🗑 Remove
    </a>
    <a href="checkout.php">
        <button>Proceed to Checkout 🛍</button>
    </a>


</div>

<hr>

<?php 
$total += $row['price'] * $row['quantity']; 
} 
?>

<h3>Total: ₹<?php echo $total; ?></h3>

<!-- PLACE ORDER BUTTON -->
<form method="POST" action="place_order.php">
    <input type="hidden" name="total" value="<?php echo $total; ?>">
    <button name="place_order" class="order-btn">
        Place Order 🛍
    </button>
</form>

<?php } else { ?>

<p>Your cart is empty 😔</p>

<?php } ?>
