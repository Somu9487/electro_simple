<!DOCTYPE html>
<html>
<body>

<?php
session_start();
include "config/db.php";

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $pass=$_POST['password'];

    $q=mysqli_query($conn,"SELECT * FROM users WHERE email='$email' AND password='$pass'");
    $user=mysqli_fetch_assoc($q);

    if($user){
        $_SESSION['uid']=$user['id'];
        $_SESSION['role']=$user['role'];

        if($user['role']=="admin")
            header("Location: admin/admin.php");
        else
            header("Location: user/dashboard.php");
    }else{
        $error="Invalid Login";
    }
}
?>

<link rel="stylesheet" href="assets/style.css">

<form method="POST" class="box">
<h2>ElectroMart Login</h2>

<?php if(isset($error)) echo "<p style='color:red'>$error</p>"; ?>

<input name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>

<button name="login">Login</button>
</form>

</body>
</html>