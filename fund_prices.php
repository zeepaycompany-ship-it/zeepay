<?php
session_start();
include("../config/database.php");

/* UPDATE PRICE */

if(isset($_POST['updatePrice'])){

$id=$_POST['id'];
$price=$_POST['price'];

mysqli_query($conn,"UPDATE fund_prices SET price='$price' WHERE id='$id'");

header("Location: fund_prices.php");
exit();

}

?>

<!DOCTYPE html>
<html>

<head>

<title>Fund Prices</title>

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

<h2>Fund Prices</h2>

<div class="tableCard">

<table>

<tr>
<th>ID</th>
<th>Fund Type</th>
<th>Price (INR)</th>
<th>Action</th>
</tr>

<?php

$q=mysqli_query($conn,"SELECT * FROM fund_prices");

while($f=mysqli_fetch_assoc($q)){

?>

<tr>

<form method="POST">

<input type="hidden" name="id" value="<?php echo $f['id']; ?>">

<td><?php echo $f['id']; ?></td>

<td><?php echo $f['fund_type']; ?></td>

<td>
<input type="text" name="price" value="<?php echo $f['price']; ?>">
</td>

<td>
<button name="updatePrice">Update</button>
</td>

</form>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>
