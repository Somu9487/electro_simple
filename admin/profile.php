<?php include "layout/header.php"; ?>
<?php include "layout/sidebar.php"; ?>

<div class="content">
<h2>Admin Profile</h2>

<p><b>Email:</b> <?php echo $user['email']; ?></p>
<p><b>Role:</b> Administrator</p>
<p><b>ID:</b> <?php echo $_SESSION['uid']; ?></p>

</div>

<?php include "layout/footer.php"; ?>
