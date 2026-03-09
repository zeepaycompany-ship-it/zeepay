<?php
session_start();
include("../config/database.php");

$user_id=$_SESSION['user'];

$sells=mysqli_query($conn,"SELECT * FROM sell_orders WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>

<head>

<title>Sell History</title>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>

body{
background:#020617;
color:white;
font-family:Arial;
padding:15px;
}

.card{
background:#1e293b;
padding:15px;
border-radius:12px;
margin-bottom:10px;
}

</style>

</head>

<body>

<h2>Sell History</h2>

<?php while($s=mysqli_fetch_assoc($sells)){ ?>

<div class="card">

<b>Order ID : <?php echo $s['order_id']; ?></b>

<br>

Fund : <?php echo $s['fund_type']; ?>

<br>

Quantity : <?php echo $s['quantity']; ?> USDT

<br>

Total : ₹<?php echo $s['amount']; ?>

<br>

Status : <?php echo ucfirst($s['status']); ?>

</div>

<?php } ?>

</body>

</html>