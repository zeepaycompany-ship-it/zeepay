<?php
session_start();
include("../config/database.php");

/* SEARCH */

$search="";
if(isset($_GET['search'])){
$search=$_GET['search'];

$query="SELECT * FROM sell_orders 
WHERE order_id LIKE '%$search%' 
ORDER BY id DESC";

}else{

$query="SELECT * FROM sell_orders 
ORDER BY id DESC";

}

/* PROCESS ORDER */

if(isset($_GET['process'])){

$id=intval($_GET['process']);

mysqli_query($conn,"UPDATE sell_orders 
SET status='processing' 
WHERE id='$id'");

header("Location: sell_orders.php");
exit();

}

/* CANCEL ORDER */

if(isset($_GET['cancel'])){

$id=intval($_GET['cancel']);

$q=mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$id'");

if(mysqli_num_rows($q)>0){

$s=mysqli_fetch_assoc($q);

$user_id=$s['user_id'];
$quantity=$s['quantity'];

/* RELEASE HOLD BALANCE */

mysqli_query($conn,"UPDATE users
SET hold_balance = hold_balance - $quantity
WHERE id='$user_id'");

/* UPDATE ORDER */

mysqli_query($conn,"UPDATE sell_orders
SET status='cancelled'
WHERE id='$id'");

}

header("Location: sell_orders.php");
exit();

}

/* COMPLETE ORDER */

if(isset($_POST['completeOrder'])){

$id=intval($_POST['order_id']);

$q=mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$id'");
$s=mysqli_fetch_assoc($q);

$user_id=$s['user_id'];
$quantity=$s['quantity'];

$file=$_FILES['screenshot']['name'];
$tmp=$_FILES['screenshot']['tmp_name'];

$path="../uploads/".$file;

move_uploaded_file($tmp,$path);

/* UPDATE ORDER */

mysqli_query($conn,"UPDATE sell_orders 
SET status='completed',
screenshot='$file'
WHERE id='$id'");

/* DEDUCT BALANCE */

mysqli_query($conn,"UPDATE users
SET 
total_balance = total_balance - $quantity,
hold_balance = hold_balance - $quantity
WHERE id='$user_id'");

header("Location: sell_orders.php");
exit();

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Sell Orders</title>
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

<h2>Sell Orders</h2>

<form method="GET" style="margin-bottom:20px;">
<input type="text" name="search" placeholder="Search Order ID">
<button>Search</button>
</form>

<div class="tableCard">

<table>

<tr>
<th>Order ID</th>
<th>User</th>
<th>Quantity</th>
<th>Total Amount</th>
<th>Payment Method</th>
<th>Status</th>
<th>Screenshot</th>
<th>Action</th>
</tr>

<?php

$q=mysqli_query($conn,$query) or die(mysqli_error($conn));

while($o=mysqli_fetch_assoc($q)){

?>

<tr>

<td><?php echo $o['order_id']; ?></td>

<td><?php echo $o['user_id']; ?></td>

<td><?php echo $o['quantity']; ?> USDT</td>

<td>₹<?php echo $o['amount']; ?></td>

<td><?php echo $o['payment_method']; ?></td>

<td><?php echo ucfirst($o['status']); ?></td>

<td>

<?php if(!empty($o['screenshot'])){ ?>

<a href="../uploads/<?php echo $o['screenshot']; ?>" target="_blank">View</a>

<?php } ?>

</td>

<td>

<?php if($o['status']=="pending"){ ?>

<a class="unbanBtn" href="?process=<?php echo $o['id']; ?>">Process</a>

<a class="banBtn" href="?cancel=<?php echo $o['id']; ?>">Cancel</a>

<?php } ?>

<?php if($o['status']=="processing"){ ?>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="order_id" value="<?php echo $o['id']; ?>">

<input type="file" name="screenshot" required>

<button name="completeOrder">Complete</button>

</form>

<?php } ?>

</td>

</tr>

<?php } ?>

</table>

</div>

</div>

</body>

</html>