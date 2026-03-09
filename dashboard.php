<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

$u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));

$balance=$u['total_balance'];

?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZeePay</title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

background:linear-gradient(180deg,#0f172a,#020617);
color:white;
display:flex;
justify-content:center;

}

.app{

width:100%;
max-width:390px;
min-height:100vh;
padding-bottom:80px;

}

/* HEADER */

.header{

padding:20px;
display:flex;
justify-content:space-between;
align-items:center;
font-size:22px;
font-weight:bold;

}

.logout-btn img{

width:22px;
filter:invert(1);

}

/* BALANCE CARD */

.balance-card{

background:linear-gradient(135deg,#00c6ff,#0072ff);

margin:15px;
padding:25px;

border-radius:22px;

box-shadow:0 15px 40px rgba(0,0,0,0.5);

animation:glow 3s infinite alternate;

}

@keyframes glow{

from{box-shadow:0 0 20px rgba(0,198,255,0.5);}
to{box-shadow:0 0 40px rgba(0,198,255,0.9);}

}

.balance-head{

display:flex;
justify-content:space-between;
align-items:center;

}

.usdt{

display:flex;
align-items:center;
gap:8px;

}

.usdt img{

width:28px;

}

.balance-card h1{

font-size:34px;
margin-top:10px;

}

/* BUTTONS */

.balance-buttons{

display:flex;
gap:10px;
margin-top:20px;

}

.action-btn{

flex:1;

background:white;
color:#0072ff;

padding:13px;

border-radius:14px;

display:flex;
align-items:center;
justify-content:center;

gap:6px;

font-weight:bold;

text-decoration:none;

transition:.2s;

}

.action-btn:hover{

transform:scale(1.05);

}

.action-btn img{

width:18px;

}

/* NOTICE */

.notice{

background:#1e293b;

margin:15px;
padding:15px;

border-radius:12px;

font-size:14px;

}

/* BANNER */

.banner{

margin:15px;

}

.banner img{

width:100%;
border-radius:12px;
margin-bottom:10px;

}

/* BOTTOM NAV */



</style>

</head>

<body>

<div class="app">

<!-- HEADER -->

<div class="header">

<span>ZeePay</span>

<a href="../logout.php" class="logout-btn">

<img src="https://cdn-icons-png.flaticon.com/512/1828/1828479.png">

</a>

</div>

<!-- BALANCE CARD -->

<div class="balance-card">

<div class="balance-head">

<div class="usdt">

<img src="https://cdn.jsdelivr.net/gh/spothq/cryptocurrency-icons@master/128/color/usdt.png">

<span>USDT Balance</span>

</div>

<div onclick="toggleBalance()" style="cursor:pointer">

👁

</div>

</div>

<h1 id="balanceText">

<?php echo number_format($balance,0); ?>

</h1>

<div class="balance-buttons">

<a href="deposit.php" class="action-btn">

<img src="https://cdn-icons-png.flaticon.com/512/992/992651.png">

Deposit

</a>

<a href="withdraw.php" class="action-btn">

<img src="https://cdn-icons-png.flaticon.com/512/1828/1828919.png">

Withdraw

</a>

</div>

</div>

<!-- NOTICE -->

<div class="notice">

⚡ Welcome to ZeePay  
Your trusted USDT exchange platform.

</div>

<!-- BANNERS -->

<div class="bannerSlider">

<?php
$q=mysqli_query($conn,"SELECT * FROM banners");

while($b=mysqli_fetch_assoc($q)){
?>

<div class="slide">
<img src="../uploads/banners/<?php echo $b['image']; ?>">
</div>

<?php } ?>

</div>

</div>



<!-- BOTTOM NAV -->

<?php include("navbar.php"); ?>

<script>

let visible=true;

function toggleBalance(){

let b=document.getElementById("balanceText");

if(visible){

b.innerText="******";
visible=false;

}else{

b.innerText="<?php echo number_format($balance,6); ?>";
visible=true;

}

}



let slides=document.querySelectorAll(".slide");
let index=0;

function showSlide(){

slides.forEach(s=>s.style.display="none");

slides[index].style.display="block";

index++;

if(index>=slides.length){
index=0;
}

}

setInterval(showSlide,3000);

showSlide();



</script>

</body>

</html>

