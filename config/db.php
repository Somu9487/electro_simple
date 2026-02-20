<?php
$conn = mysqli_connect("localhost","root","","electro_simple");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>
