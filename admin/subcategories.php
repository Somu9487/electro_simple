<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

/* ADD SUBCATEGORY */
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $cat  = $_POST['category'];

    mysqli_query($conn,"INSERT INTO subcategories(name,category_id)
    VALUES('$name','$cat')");
}

/* DELETE SUBCATEGORY */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM subcategories WHERE id='$id'");
}
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Manage Subcategories</h2>
<a href="admin.php">⬅ Back to Dashboard</a>
<hr>

<!-- ADD SUBCATEGORY FORM -->
<form method="POST" class="box">

    <select name="category" required>
        <option value="">Select Category</option>
        <?php
        $cat=mysqli_query($conn,"SELECT * FROM categories");
        while($c=mysqli_fetch_assoc($cat)){
            echo "<option value='{$c['id']}'>{$c['name']}</option>";
        }
        ?>
    </select>

    <input name="name" placeholder="Subcategory Name" required>

    <button name="add">Add Subcategory ➕</button>

</form>

<hr>

<h3>All Subcategories</h3>

<?php
$sub = mysqli_query($conn,"
SELECT s.*, c.name as cat_name
FROM subcategories s
LEFT JOIN categories c ON s.category_id=c.id
ORDER BY s.id DESC
");

while($row=mysqli_fetch_assoc($sub)){
?>

<div style="display:flex; justify-content:space-between; align-items:center; 
background:#f4f4f4; padding:10px; margin-bottom:8px; border-radius:6px;">

    <div>
        <strong><?php echo $row['cat_name']; ?></strong> 
        → <?php echo $row['name']; ?>
    </div>

    <div>
        <a href="edit_subcategory.php?id=<?php echo $row['id']; ?>" 
           style="color:blue; text-decoration:none;">✏️ Edit</a> |

        <a href="subcategories.php?delete=<?php echo $row['id']; ?>"
           onclick="return confirm('Delete this subcategory?')"
           style="color:red; text-decoration:none;">🗑 Delete</a>
    </div>

</div>

<?php } ?>
