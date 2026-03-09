<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

if(isset($_GET['delete'])){

$id=$_GET['delete'];

mysqli_query($conn,"DELETE FROM payment_methods WHERE id='$id' AND user_id='$user_id'");

header("Location: payment-methods.php");

}

$methods=mysqli_query($conn,"SELECT * FROM payment_methods WHERE user_id='$user_id' ORDER BY id DESC");

?>

<!DOCTYPE html>
<html>

<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Payment Methods</title>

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
padding-bottom:90px;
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

.addbtn{

background:linear-gradient(135deg,#00c6ff,#0072ff);

padding:8px 14px;

border-radius:10px;

color:white;
text-decoration:none;

font-size:13px;

}

/* CARD */

.card{

background:#1e293b;

margin:15px;
padding:15px;

border-radius:14px;

display:flex;
align-items:center;
justify-content:space-between;

}

/* LEFT */

.left{

display:flex;
align-items:center;

}

.icon{

width:34px;
margin-right:10px;

}

.title{

font-size:14px;

}

.sub{

font-size:12px;
color:#9ca3af;

}

/* EMPTY */

.empty{

text-align:center;
margin-top:100px;

}

.empty img{

width:80px;
opacity:0.5;

}

.empty p{

margin-top:10px;
color:#9ca3af;

}

/* NAV */



</style>

</head>

<body>

<div class="app">

<div class="header">

Payment Methods

<a href="add-payment.php" class="addbtn">+ Add</a>

</div>

<?php if(mysqli_num_rows($methods)==0){ ?>

<div class="empty">

<img src="https://cdn-icons-png.flaticon.com/512/2331/2331970.png">

<p>No payment methods added</p>

</div>

<?php } ?>

<?php while($m=mysqli_fetch_assoc($methods)){ ?>

<div class="card">

<div class="left">

<?php

if($m['type']=="UPI"){

$icon="https://cdn-icons-png.flaticon.com/512/825/825454.png";

}

elseif($m['type']=="Bank"){

$icon="https://cdn-icons-png.flaticon.com/512/2830/2830284.png";

}

else{

$icon="https://cdn-icons-png.flaticon.com/512/639/639365.png";

}

?>

<img src="<?php echo $icon; ?>" class="icon">

<div>

<div class="title"><?php echo $m['type']; ?></div>

<div class="sub"><?php echo $m['account']; ?></div>

</div>

</div>

<a href="?delete=<?php echo $m['id']; ?>" style="color:red;font-size:12px;">Delete</a>

</div>

<?php } ?>

</div>

<?php include("navbar.php"); ?>

</body>

</html>
