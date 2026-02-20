<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin"){
    header("Location: ../index.php");
    exit();
}
?>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>

<div class="content">

<h2>Admin Dashboard</h2>
<p>Welcome Admin 👑</p>

<a href="add_product.php" class="btn">➕ Add Product</a> |
<a href="../auth/logout.php" class="btn">Logout 🚪</a>

<hr>

<h3>Total Products</h3>

<?php
$p=mysqli_query($conn,"SELECT COUNT(*) as total FROM products");
$data=mysqli_fetch_assoc($p);
?>

<h1><?php echo $data['total']; ?></h1>

</div>

<?php include "footer.php"; ?>
