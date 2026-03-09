<?php
session_start();
include("../config/database.php");

if(isset($_POST['save'])){
$wallet=$_POST['wallet'];

mysqli_query($conn,"UPDATE wallet_settings SET trc20_wallet='$wallet' WHERE id=1");

header("Location: wallet_settings.php");
exit();
}

$q=mysqli_query($conn,"SELECT * FROM wallet_settings WHERE id=1");
$w=mysqli_fetch_assoc($q);
?>

<!DOCTYPE html>
<html>

<head>

<title>Wallet Settings</title>
<link rel="stylesheet" href="style.css">

<style>

.pageTitle{
font-size:24px;
margin-bottom:20px;
}

.walletCard{

background:#0f1f3d;
padding:25px;
border-radius:12px;
width:400px;

}

.walletInput{

width:100%;
padding:12px;
border-radius:8px;
border:none;
margin-top:10px;
margin-bottom:15px;

}

.saveBtn{

background:linear-gradient(90deg,#00c6ff,#0072ff);
border:none;
padding:10px 20px;
border-radius:8px;
color:white;
cursor:pointer;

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
<a href="wallet_settings.php">Wallet Settings</a>
<a href="referrals.php">Referral Earnings</a>
<a href="logout.php">Logout</a>

</div>

<div class="content">

<h2 class="pageTitle">TRC20 Wallet Settings</h2>

<div class="walletCard">

<form method="POST">

<label>USDT TRC20 Wallet Address</label>

<input class="walletInput"
type="text"
name="wallet"
value="<?php echo $w['trc20_wallet']; ?>"
required>

<button class="saveBtn" name="save">

Update Wallet

</button>

</form>

</div>

</div>

</body>
</html>
