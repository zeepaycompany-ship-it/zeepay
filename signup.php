<?php
include("config/database.php");

if(isset($_POST['register'])){

$phone=$_POST['phone'];
$password=$_POST['password'];
$ref=$_POST['ref'];

$otp=rand(100000,999999);

/* OTP DATABASE SAVE */

mysqli_query($conn,"INSERT INTO otp_verification(phone,otp) VALUES('$phone','$otp')");

/* SMS API */

$apiKey="e5efeee0dbd380d3775d94b60a98972f97067";

$url="https://apihome.in/panel/api/bulksms/?key=".$apiKey."&mobile=".$phone."&otp=".$otp;

file_get_contents($url);

/* REDIRECT */

header("Location: verify_otp.php?phone=$phone&type=register&password=$password&ref=$ref");

}
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

height:100vh;
display:flex;
justify-content:center;
align-items:center;

background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);

}

.container{

width:360px;

}

.card{

background:white;
padding:30px;
border-radius:25px;
box-shadow:0 10px 40px rgba(0,0,0,0.4);
text-align:center;

}

.logo{

width:90px;
margin-bottom:10px;

}

.title{

font-size:22px;
margin-bottom:15px;

}

.input{

width:100%;
padding:12px;
border-radius:10px;
border:1px solid #ddd;
margin-bottom:12px;

}

.btn{

width:100%;
padding:12px;
border:none;
border-radius:25px;

background:linear-gradient(90deg,#00c6ff,#0072ff);

color:white;
font-size:16px;
cursor:pointer;

}

</style>

</head>

<body>

<div class="container">

<div class="card">

<img src="assets/logo.png" class="logo">

<h2 class="title">Create Account</h2>

<form method="POST">

<input type="text" name="phone" class="input" placeholder="Mobile Number" required>

<input type="password" name="password" class="input" placeholder="Password" required>

<input type="text" name="ref" class="input" placeholder="Referral Code (Optional)">

<button class="btn" name="register">

Send OTP

</button>

</form>

</div>

</div>

</body>

</html>
