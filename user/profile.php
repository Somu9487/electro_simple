<?php include "../includes/header.php"; ?>
<?php include "../includes/sidebar.php"; ?>

<div class="content">
<h2>My Profile</h2>

<p><b>Email:</b> <?php echo $user['email']; ?></p>
<p><b>User ID:</b> <?php echo $_SESSION['uid']; ?></p>
<p><b>Account Type:</b> User</p>

</div>

<?php include "../includes/footer.php"; ?>
