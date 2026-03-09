<?php
session_start();
include("../config/database.php");

/* ADD NOTICE */

if(isset($_POST['addNotice'])){

$title=$_POST['title'];
$message=$_POST['message'];

mysqli_query($conn,"INSERT INTO notices(title,message)
VALUES('$title','$message')");

header("Location: notice.php");
exit();

}

/* DELETE NOTICE */

if(isset($_GET['delete'])){

$id=$_GET['delete'];

mysqli_query($conn,"DELETE FROM notices WHERE id='$id'");

header("Location: notice.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Notice Broadcast</title>

<link rel="stylesheet" href="style.css">

<style>

.noticeCard{
background:#0f1f3d;
padding:20px;
border-radius:10px;
margin-bottom:20px;
}

.noticeItem{
background:#142850;
padding:15px;
border-radius:10px;
margin-bottom:10px;
}

.deleteBtn{
background:#ff4d4d;
padding:6px 12px;
border-radius:6px;
color:white;
text-decoration:none;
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

<h2>Notice Broadcast</h2>

<!-- ADD NOTICE -->

<div class="noticeCard">

<form method="POST">

<input type="text" name="title" placeholder="Notice Title" required>

<br><br>

<textarea name="message" placeholder="Write notice message..." rows="4" required></textarea>

<br><br>

<button name="addNotice">Broadcast Notice</button>

</form>

</div>

<!-- NOTICE LIST -->

<?php

$q=mysqli_query($conn,"SELECT * FROM notices ORDER BY id DESC");

while($n=mysqli_fetch_assoc($q)){

?>

<div class="noticeItem">

<h3><?php echo $n['title']; ?></h3>

<p><?php echo $n['message']; ?></p>

<small><?php echo $n['created_at']; ?></small>

<br><br>

<a class="deleteBtn" href="?delete=<?php echo $n['id']; ?>">Delete</a>

</div>

<?php } ?>

</div>

</body>
</html>
