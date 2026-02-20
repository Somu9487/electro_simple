<?php
session_start();
include "../config/db.php";
if($_SESSION['role']!="admin") die("Access Denied");

if(isset($_POST['add'])){
    $name=$_POST['name'];
    mysqli_query($conn,"INSERT INTO categories(name) VALUES('$name')");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Manage Categories</h2>
<a href="admin.php">⬅ Back</a>
<hr>

<form method="POST" class="box">
<input name="name" placeholder="Category Name" required>
<button name="add">Add Category</button>
</form>

<hr>
<h3>All Categories</h3>

<?php
$cat=mysqli_query($conn,"SELECT * FROM categories");
while($c=mysqli_fetch_assoc($cat)){
    echo "<p>".$c['name']."</p>";
}
?>
