<?php
session_start();
include("../config/database.php");

/* SEARCH USER */

$search="";
if(isset($_GET['search'])){
$search=$_GET['search'];
$query="SELECT * FROM users WHERE phone LIKE '%$search%'";
}else{
$query="SELECT * FROM users";
}

/* UPDATE USER */

if(isset($_POST['updateUser'])){

$id=$_POST['uid'];

$phone=$_POST['phone'];
$password=$_POST['password'];
$ref=$_POST['referral_code'];
$refby=$_POST['refered_by'];
$total=$_POST['total_balance'];
$hold=$_POST['hold_balance'];

if($password!=""){

mysqli_query($conn,"UPDATE users SET
phone='$phone',
password='$password',
referral_code='$ref',
refered_by='$refby',
total_balance='$total',
hold_balance='$hold'
WHERE id='$id'");

}else{

mysqli_query($conn,"UPDATE users SET
phone='$phone',
referral_code='$ref',
refered_by='$refby',
total_balance='$total',
hold_balance='$hold'
WHERE id='$id'");

}

header("Location: users.php");
exit();

}

/* BAN USER */

if(isset($_GET['ban'])){
$id=$_GET['ban'];
mysqli_query($conn,"UPDATE users SET status=0 WHERE id='$id'");
header("Location: users.php");
}

/* UNBAN USER */

if(isset($_GET['unban'])){
$id=$_GET['unban'];
mysqli_query($conn,"UPDATE users SET status=1 WHERE id='$id'");
header("Location: users.php");
}

?>

<!DOCTYPE html>
<html>

<head>

<title>Users</title>

<link rel="stylesheet" href="style.css">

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

<h2>Users Management</h2>

<!-- SEARCH -->

<form method="GET" style="margin-bottom:20px;">

<input type="text" name="search" placeholder="Search phone number" value="<?php echo $search; ?>">

<button>Search</button>

</form>

<div class="tableCard">

<table>

<tr>
<th>ID</th>
<th>Phone</th>
<th>Password</th>
<th>Referral</th>
<th>Referred By</th>
<th>Total</th>
<th>Hold</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

$q=mysqli_query($conn,$query);

while($u=mysqli_fetch_assoc($q)){

?>

<tr>

<form method="POST">

<input type="hidden" name="uid" value="<?php echo $u['id']; ?>">

<td><?php echo $u['id']; ?></td>

<td>
<input type="text" name="phone" value="<?php echo $u['phone']; ?>">
</td>

<td>
<input type="text" name="password" placeholder="New">
</td>

<td>
<input type="text" name="referral_code" value="<?php echo $u['referral_code']; ?>">
</td>

<td>
<input type="text" name="refered_by" value="<?php echo $u['refered_by']; ?>">
</td>

<td>
<input type="text" name="total_balance" value="<?php echo $u['total_balance']; ?>">
</td>

<td>
<input type="text" name="hold_balance" value="<?php echo $u['hold_balance']; ?>">
</td>

<td>

<?php if($u['status']==1){ ?>

<span class="activeBadge">Active</span>

<?php }else{ ?>

<span class="banBadge">Banned</span>

<?php } ?>

</td>

<td>

<button name="updateUser">Save</button>

<a class="banBtn" href="?ban=<?php echo $u['id']; ?>">Ban</a>

<a class="unbanBtn" href="?unban=<?php echo $u['id']; ?>">Unban</a>

</td>

</form>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>
