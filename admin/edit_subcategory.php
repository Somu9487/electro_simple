<?php
session_start();
include "../config/db.php";

/* ADMIN SECURITY */
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    header("Location: ../index.php");
    exit();
}

/* GET ID */
if(!isset($_GET['id'])){
    header("Location: subcategories.php");
    exit();
}

$id = $_GET['id'];

/* FETCH OLD DATA */
$data = mysqli_fetch_assoc(mysqli_query($conn,
"SELECT * FROM subcategories WHERE id='$id'"));

/* UPDATE */
if(isset($_POST['update'])){
    $name = $_POST['name'];
    $category = $_POST['category'];

    mysqli_query($conn,"
    UPDATE subcategories 
    SET name='$name', category_id='$category'
    WHERE id='$id'
    ");

    header("Location: subcategories.php");
    exit();
}
?>

<link rel="stylesheet" href="../assets/style.css">

<h2>Edit Subcategory</h2>
<a href="subcategories.php">⬅ Back</a>
<hr>

<form method="POST" class="box">

    <label>Select Category</label>
    <select name="category" required>
        <?php
        $cat=mysqli_query($conn,"SELECT * FROM categories");
        while($c=mysqli_fetch_assoc($cat)){
            $selected = ($c['id']==$data['category_id']) ? "selected" : "";
            echo "<option value='{$c['id']}' $selected>{$c['name']}</option>";
        }
        ?>
    </select>

    <input name="name" 
           value="<?php echo $data['name']; ?>" 
           placeholder="Subcategory Name" 
           required>

    <button name="update">Update Subcategory ✅</button>

</form>
