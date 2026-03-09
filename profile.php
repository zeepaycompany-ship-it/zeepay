<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

$u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));

$balance=$u['balance'];
$phone=$u['phone'];
$ref=$u['referral_code'];

$total_orders=mysqli_num_rows(mysqli_query($conn,"SELECT id FROM sell_orders WHERE user_id='$user_id'"));
$total_deposit=mysqli_num_rows(mysqli_query($conn,"SELECT id FROM deposits WHERE user_id='$user_id'"));
$total_withdraw=mysqli_num_rows(mysqli_query($conn,"SELECT id FROM withdrawals WHERE user_id='$user_id'"));

?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:linear-gradient(160deg,#0f2027,#203a43,#2c5364);
color:white;
display:flex;
justify-content:center;
}

.app{
width:390px;
min-height:100vh;
padding-bottom:80px;
}

/* HEADER */

.header{
padding:20px;
font-size:22px;
font-weight:bold;
text-align:center;
}

/* PROFILE CARD */

.profile-card{

background:rgba(255,255,255,0.05);
backdrop-filter:blur(10px);

margin:15px;
padding:20px;

border-radius:15px;
text-align:center;

}

.avatar{

width:70px;
height:70px;

border-radius:50%;

background:#00c6ff;

display:flex;
align-items:center;
justify-content:center;

font-size:28px;
margin:auto;
margin-bottom:10px;

}

.balance{

font-size:20px;
margin-top:5px;

}

/* REFERRAL */

.ref-card{

background:rgba(255,255,255,0.05);
backdrop-filter:blur(10px);

margin:15px;
padding:15px;

border-radius:15px;

}

.ref-code{

display:flex;
justify-content:space-between;
align-items:center;

margin-top:8px;

}

.copy-btn{

padding:6px 10px;
border:none;
border-radius:8px;

background:#00c6ff;
color:white;
cursor:pointer;

}

/* STATS */

.stats{

display:flex;
gap:10px;
margin:15px;

}

.stat{

flex:1;

background:rgba(255,255,255,0.05);
padding:15px;

border-radius:12px;
text-align:center;

}

/* MENU */

.menu{

margin:15px;

}

.menu a{

display:flex;
align-items:center;

gap:10px;

padding:12px;
margin-top:10px;

background:rgba(255,255,255,0.05);

border-radius:10px;

text-decoration:none;
color:white;

transition:0.3s;

}

.menu a:hover{

transform:scale(0.97);
box-shadow:0 0 15px #00c6ff;

}

/* FLOAT BUTTON */

.float{

position:fixed;

right:20px;
bottom:90px;

width:50px;
height:50px;

background:#00c6ff;

border-radius:50%;

display:flex;
align-items:center;
justify-content:center;

font-size:22px;

}

/* NAV */


</style>

</head>

<body>

<div class="app">

<div class="header">

Profile

</div>

<!-- PROFILE -->

<div class="profile-card">

<div class="avatar">

👤

</div>

<div>

<?php echo $phone; ?>

</div>

<div class="balance">

<?php echo number_format($balance,6); ?> USDT

</div>

</div>

<!-- REFERRAL -->

<div class="ref-card">

<b>Invite Friends & Earn</b>

<div class="ref-code">

<span><?php echo $ref; ?></span>

<button class="copy-btn" onclick="copyRef()">

Copy

</button>

</div>

<p style="font-size:13px;margin-top:5px">

Earn rewards when friends trade.

</p>

</div>

<!-- STATS -->

<div class="stats">

<div class="stat">

Orders<br>

<b><?php echo $total_orders; ?></b>

</div>

<div class="stat">

Deposit<br>

<b><?php echo $total_deposit; ?></b>

</div>

<div class="stat">

Withdraw<br>

<b><?php echo $total_withdraw; ?></b>

</div>

</div>

<!-- MENU -->

<div class="menu">

<a href="payment-methods.php">

💳 Payment Methods

</a>

<a href="change-password.php">

🔒 Change Password

</a>

<a href="support.php">

📞 Support

</a>

<a href="../logout.php">

🚪 Logout

</a>

</div>

</div>

<!-- FLOAT SUPPORT -->

<a href="support.php" class="float">

💬

</a>

<!-- NAV -->

<?php include("navbar.php"); ?>
</div>

<script>

function copyRef(){

navigator.clipboard.writeText("<?php echo $ref; ?>");

alert("Referral code copied");

}

</script>

</body>

</html>
