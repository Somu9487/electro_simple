<?php
session_start();
include "config/db.php";

$user_id = $_SESSION['user_id'];


session_start();
include "../config/db.php";

if(!isset($_SESSION['uid'])){
    header("Location: ../index.php");
    exit();
}

$uid = $_SESSION['uid'];

/* PLUS */
if(isset($_GET['plus'])){
    $id = $_GET['plus'];
    mysqli_query($conn,"UPDATE cart 
    SET quantity = quantity + 1 
    WHERE id='$id' AND user_id='$uid'");
}

/* MINUS */
if(isset($_GET['minus'])){
    $id = $_GET['minus'];
    mysqli_query($conn,"UPDATE cart 
    SET quantity = quantity - 1 
    WHERE id='$id' AND quantity > 1 AND user_id='$uid'");
}

/* DELETE */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn,"DELETE FROM cart 
    WHERE id='$id' AND user_id='$uid'");
}

header("Location: cart.php");
exit();

/* INCREASE QUANTITY */
if(isset($_GET['plus'])){
    $id = intval($_GET['plus']);
    mysqli_query($conn,"UPDATE cart SET quantity = quantity + 1 WHERE id=$id");
}

/* DECREASE QUANTITY */
if(isset($_GET['minus'])){
    $id = intval($_GET['minus']);
    mysqli_query($conn,"UPDATE cart 
    SET quantity = IF(quantity>1, quantity-1, 1) 
    WHERE id=$id");
}

/* DELETE ITEM */
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    mysqli_query($conn,"DELETE FROM cart WHERE id=$id");
}

header("Location: cart.php");
exit();
?>
