
<?php
session_start();
if(!isset($_SESSION['admin'])){
header("Location: login.php");
exit();
}
?>
<link rel="stylesheet" href="style.css">
<div class="sidebar">
<h2>ZeePay Admin</h2>
<a href="dashboard.php">Dashboard</a>
<a href="users.php">Users</a>
<a href="deposits.php">Deposits</a>
<a href="withdrawals.php">Withdrawals</a>
<a href="sell_orders.php">Sell Orders</a>
<a href="wallet_settings.php">Wallet Settings</a>
<a href="fund-prices.php">Fund Prices</a>
<a href="disputes.php">Dispute</a>
<a href="banners.php">Banner Manager</a>
<a href="notices.php">Notice Broadcast</a>
<a href="referrals.php">Referral Earnings</a>
<a href="logout.php">Logout</a>
</div>
