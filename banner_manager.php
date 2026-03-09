<?php
session_start();
include("../config/database.php");

/* UPLOAD BANNER */

if(isset($_POST['uploadBanner'])){

$file=$_FILES['banner']['name'];
$tmp=$_FILES['banner']['tmp_name'];

$path="../uploads/banners/".$file;

move_uploaded_file($tmp,$path);

mysqli_query($conn,"INSERT INTO banners(image) VALUES('$file')");

header("Location: banner_manager.php");
exit();

}

/* DELETE BANNER */

if(isset($_GET['delete'])){

$id=$_GET['delete'];

$q=mysqli_query($conn,"SELECT * FROM banners WHERE id='$id'");
$b=mysqli_fetch_assoc($q);

unlink("../uploads/banners/".$b['image']);

mysqli_query($conn,"DELETE FROM banners WHERE id='$id'");

header("Location: banner_manager.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Banner Manager</title>

<link rel="stylesheet" href="style.css">

<style>

.bannerCard{
background:#0f1f3d;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}

.bannerGrid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
gap:20px;
}

.bannerItem{
background:#142850;
padding:10px;
border-radius:10px;
text-align:center;
}

.bannerItem img{
width:100%;
border-radius:8px;
}

.deleteBtn{
background:#ff4d4d;
padding:6px 12px;
border-radius:6px;
color:white;
text-decoration:none;
display:inline-block;
margin-top:10px;
}

</style>

</head>

<body>

<div class="sidebar">

<h2>ZeePay Admin</h2>

<a href="dashboard.php">Dashboard</a>
<a href="users.php">Users</a>
<a href="deposits.php">Deposits</a>
<a href="withdrawals.php">Withdrawals</a>
<a href="sell_orders.php">Sell Orders</a>
<a href="fund_prices.php">Fund Prices</a>
<a href="banner_manager.php">Banner Manager</a>
<a href="notice.php">Notice Broadcast</a>
<a href="referrals.php">Referral Earnings</a>
<a href="logout.php">Logout</a>

</div>

<div class="content">

<h2>Banner Manager</h2>

<div class="bannerCard">

<form method="POST" enctype="multipart/form-data">

<input type="file" name="banner" required>

<button name="uploadBanner">Upload Banner</button>

</form>

</div>

<div class="bannerGrid">

<?php

$q=mysqli_query($conn,"SELECT * FROM banners ORDER BY id DESC");

while($b=mysqli_fetch_assoc($q)){

?>

<div class="bannerItem">

<img src="../uploads/banners/<?php echo $b['image']; ?>">

<a class="deleteBtn" href="?delete=<?php echo $b['id']; ?>">
Delete
</a>

</div>

<?php } ?>

</div>

</div>

</body>
</html>