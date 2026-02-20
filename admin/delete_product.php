<?php
session_start();
include "../config/db.php";

/* Only admin allowed */
if(!isset($_SESSION['role']) || $_SESSION['role']!="admin"){
    die("Access Denied");
}

/* Check ID */
if(isset($_GET['id'])){
    $id = $_GET['id'];

    // get image name first (to remove file)
    $p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT image FROM products WHERE id='$id'"));

    if($p){
        // delete image file
        $path = "../assets/".$p['image'];
        if(file_exists($path)){
            unlink($path);
        }

        // delete product from DB
        mysqli_query($conn,"DELETE FROM products WHERE id='$id'");
    }
}

/* Redirect back */
header("Location: add_product.php");
exit;
?>
