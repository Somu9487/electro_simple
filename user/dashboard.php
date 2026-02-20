<?php
session_start();
include "../config/db.php";

if(!isset($_SESSION['uid'])){
    header("Location: ../index.php");
    exit();
}
?>

<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">

<h2>User Dashboard</h2>

<a href="../auth/logout.php">Logout</a> |
<a href="cart.php">Cart 🛒</a>

<hr>

<!-- SEARCH BAR -->
<form method="GET">
    <input type="text" name="search" placeholder="Search product..."
    value="<?php if(isset($_GET['search'])) echo $_GET['search']; ?>">
    <button type="submit">Search</button>
</form>

<br>

<?php

/* FILTER LOGIC PRIORITY
   1. Subcategory filter
   2. Search filter
   3. All products
*/

if(isset($_GET['sub']) && $_GET['sub']!=""){

    $sub = mysqli_real_escape_string($conn,$_GET['sub']);
    $p = mysqli_query($conn,"SELECT * FROM products WHERE subcategory_id='$sub'");

}
elseif(isset($_GET['search']) && $_GET['search']!=""){

    $key = mysqli_real_escape_string($conn,$_GET['search']);
    $p = mysqli_query($conn,"SELECT * FROM products WHERE name LIKE '%$key%'");

}
else{

    $p = mysqli_query($conn,"SELECT * FROM products");

}


/* PRODUCT DISPLAY */
while($row=mysqli_fetch_assoc($p)){
?>

<div class="card">
    <img src="../assets/<?php echo $row['image']; ?>" width="120">
    <h3><?php echo $row['name']; ?></h3>
    <p>₹<?php echo $row['price']; ?></p>
    <a href="cart.php?add=<?php echo $row['id']; ?>">Add to Cart 🛒</a>
</div>

<?php } ?>

</div>

<?php include "../includes/footer.php"; ?>
