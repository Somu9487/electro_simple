<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

/* ADD PRODUCT */
if(isset($_POST['add'])){

    $name = $_POST['name'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $subcategory = $_POST['subcategory'];

    $img = $_FILES['img']['name'];
    move_uploaded_file($_FILES['img']['tmp_name'],"../assets/".$img);

    mysqli_query($conn,"INSERT INTO products(name,price,image,category_id,subcategory_id)
    VALUES('$name','$price','$img','$category','$subcategory')");
}

/* DELETE PRODUCT */
if(isset($_GET['delete'])){
    $id=$_GET['delete'];
    mysqli_query($conn,"DELETE FROM products WHERE id='$id'");
}
?>

<?php include "header.php"; ?>
<?php include "sidebar.php"; ?>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(document).ready(function(){
    console.log("jQuery Loaded");
    $("#category").on("change", function(){

        var cat_id = $(this).val();

        if(cat_id != "subcat"){
            $.ajax({
                url: "get_subcategory.php",
                type: "GET",
                data: {cat_id: cat_id},
                success: function(data){
                    $("#subcategory").html(data);
                }
            });
        } else {
            $("#subcategory").html("<option value=''>-- Select Subcategory --</option>");
        }

    });

});
</script>
<div class="content">

<h2>Manage Products</h2>
<a href="admin.php">⬅ Back to Dashboard</a>

<hr>

<h3>Add New Product</h3>

<form name="form1" method="POST" enctype="multipart/form-data" class="box">

<label>Select Category</label>
    <select name="category" id="category" class="abcg" required>

        <option value="">-- Select Category --</option>
        <?php
        $cat=mysqli_query($conn,"SELECT * FROM categories");
        while($c=mysqli_fetch_assoc($cat)){
            echo "<option value='{$c['id']}'>{$c['name']}</option>";
        }
        ?>
    </select>
    

    <!-- SUBCATEGORY DROPDOWN -->
    <label>Select Subcategory</label>
    <select name="subcategory" id="subcategory" required>
        <option value="">-- Select Subcategory --</option>
    </select>

    <input name="name" placeholder="Product Name" required>

    <input name="price" placeholder="Price" required>

    <input type="file" name="img" required>

    <button name="add">Add Product ➕</button>
</form>

<hr>

<h3>All Products</h3>

<?php
$p=mysqli_query($conn,"SELECT p.*, c.name as cat_name, s.name as sub_name
FROM products p
LEFT JOIN categories c ON p.category_id=c.id
LEFT JOIN subcategories s ON p.subcategory_id=s.id
ORDER BY p.id DESC");

while($row=mysqli_fetch_assoc($p)){
?>

<div class="card">
    <img src="../assets/<?php echo $row['image']; ?>" width="120">
    <h3><?php echo $row['name']; ?></h3>
    <p>₹<?php echo $row['price']; ?></p>
    <p>Category: <?php echo $row['cat_name']; ?></p>
    <p>Subcategory: <?php echo $row['sub_name']; ?></p>

    <a href="edit_product.php?id=<?php echo $row['id']; ?>">✏️ Edit</a> |
    <a href="add_product.php?delete=<?php echo $row['id']; ?>"
       onclick="return confirm('Delete this product?')">🗑 Delete</a>
</div>

<?php } ?>

</div>



<?php include "footer.php"; ?>

