<?php
error_reporting(0);
@session_start();
include "../config/db.php";
?>

<link rel="stylesheet" href="../assets/style.css">

<!-- TOPBAR -->
<div class="topbar">

    <!-- LEFT MENU BUTTON -->
    <button class="menu-btn" onclick="openMenu()">☰ All</button>

    <div class="logo">ElectroMart</div>

    <!-- SEARCH -->
    <form method="GET" action="dashboard.php" class="searchbox">
        <input type="text" name="search" placeholder="Search electronics...">
        <button>🔍</button>
    </form>

    <!-- PROFILE -->
    <div class="profile">
        👤 <?php echo $_SESSION['uid']; ?> |
        <a href="../auth/logout.php">Logout</a>
    </div>
</div>


<!-- CATEGORY DROPDOWN BAR -->
<div class="menu-bar">
<?php
$cat=mysqli_query($conn,"SELECT * FROM categories");
while($c=mysqli_fetch_assoc($cat)){
?>
<div class="menu-item">
    <?php echo $c['name']; ?>

    <div class="dropdown">
        <?php
        $sub=mysqli_query($conn,"SELECT * FROM subcategories WHERE category_id={$c['id']}");
        while($s=mysqli_fetch_assoc($sub)){
        ?>
            <a href="dashboard.php?sub=<?php echo $s['id']; ?>">
                <?php echo $s['name']; ?>
            </a>
        <?php } ?>
    </div>
</div>
<?php } ?>
</div>



<!-- SIDE CATEGORY PANEL -->
<div id="sideMenu" class="side-menu">

    <div class="menu-header">
        <span>Shop by Category</span>
        <button onclick="closeMenu()">✖</button>
    </div>

<?php
$cat=mysqli_query($conn,"SELECT * FROM categories");
while($c=mysqli_fetch_assoc($cat)){
?>
    <div class="menu-category">
        <div class="cat-title" onclick="toggleSub(<?php echo $c['id']; ?>)">
            <?php echo $c['name']; ?> ▶
        </div>

        <div class="sub-list" id="sub<?php echo $c['id']; ?>">
        <?php
        $sub=mysqli_query($conn,"SELECT * FROM subcategories WHERE category_id={$c['id']}");
        while($s=mysqli_fetch_assoc($sub)){
        ?>
            <a href="dashboard.php?sub=<?php echo $s['id']; ?>">
                <?php echo $s['name']; ?>
            </a>
        <?php } ?>
        </div>
    </div>
<?php } ?>

</div>



<script>
function openMenu(){
    document.getElementById("sideMenu").style.left="0";
}

function closeMenu(){
    document.getElementById("sideMenu").style.left="-300px";
}

function toggleSub(id){
    let el=document.getElementById("sub"+id);
    el.style.display = (el.style.display=="block") ? "none" : "block";
}
</script>
