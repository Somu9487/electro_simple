<?php
session_start();
include "../config/db.php";

if($_SESSION['role']!="admin") die("Access Denied");

$id=$_GET['id'];
$product=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM products WHERE id='$id'"));

if(isset($_POST['update'])){
    $name=$_POST['name'];
    $price=$_POST['price'];

    if($_FILES['img']['name']!=""){
        $img=$_FILES['img']['name'];
        move_uploaded_file($_FILES['img']['tmp_name'],"../assets/".$img);

        mysqli_query($conn,"UPDATE products SET name='$name',price='$price',image='$img' WHERE id='$id'");
    }else{
        mysqli_query($conn,"UPDATE products SET name='$name',price='$price' WHERE id='$id'");
    }

    header("Location: add_product.php");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Edit Product</h2>

<form method="POST" enctype="multipart/form-data" class="box">
<input name="name" value="<?php echo $product['name']; ?>">
<input name="price" value="<?php echo $product['price']; ?>">

<p>Current Image:</p>
<img src="../assets/<?php echo $product['image']; ?>" width="120"><br>

<input type="file" name="img">
<button name="update">Update Product</button>
</form>
