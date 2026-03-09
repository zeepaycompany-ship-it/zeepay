<?php
session_start();
include("../config/database.php");

/* APPROVE DEPOSIT */

if(isset($_GET['approve'])){

$id = $_GET['approve'];

$q = mysqli_query($conn,"SELECT * FROM deposits WHERE id='$id'");
$d = mysqli_fetch_assoc($q);

if($d && $d['status']!='completed'){

$user_id = $d['user_id'];
$amount = $d['amount'];

mysqli_query($conn,"UPDATE deposits SET status='completed' WHERE id='$id'");

mysqli_query($conn,"UPDATE users SET total_balance = total_balance + $amount WHERE id='$user_id'");

}

header("Location: deposits.php");
exit();

}


/* REJECT DEPOSIT */

if(isset($_GET['reject'])){

$id = $_GET['reject'];

mysqli_query($conn,"UPDATE deposits SET status='rejected' WHERE id='$id'");

header("Location: deposits.php");
exit();

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Deposits</title>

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

<h2>Deposit Requests</h2>

<div class="tableCard">

<table>

<tr>
<th>ID</th>
<th>phone</th>
<th>Amount</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php

$q=mysqli_query($conn,"SELECT deposits.*, users.phone
FROM deposits
JOIN users ON deposits.user_id = users.id
ORDER BY deposits.id DESC");

while($d=mysqli_fetch_assoc($q)){

?>

<tr>

<td><?php echo $d['id']; ?></td>

<td><?php echo $d['phone']; ?></td>

<td><?php echo $d['amount']; ?> USDT</td>

<td><?php echo $d['status']; ?></td>

<td>

<a href="?approve=<?php echo $d['id']; ?>">Approve</a>
<a href="?reject=<?php echo $d['id']; ?>">Reject</a>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>
