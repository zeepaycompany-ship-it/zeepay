<?php
include("config/database.php");

$phone=$_GET['phone'];
$type=$_GET['type'];

if(isset($_POST['verify'])){

$otp=$_POST['otp'];

$q=mysqli_query($conn,"SELECT * FROM otp_verification WHERE phone='$phone' AND otp='$otp'");

if(mysqli_num_rows($q)>0){

if($type=="register"){

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(phone,password) VALUES('$phone','$password')");

header("Location: success.php");

}

if($type=="reset"){

header("Location: reset_password.php?phone=$phone");

}

}else{

$error="Invalid OTP";

}

}
?>

<!DOCTYPE html>
<html>

<head>

<title>Verify OTP</title>

<style>

*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}

body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
}

.container{width:360px;}

.card{
background:white;
padding:30px;
border-radius:25px;
box-shadow:0 10px 40px rgba(0,0,0,0.4);
text-align:center;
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

<h2>Verify OTP</h2>

<?php if(isset($error)){ echo "<p style='color:red'>$error</p>"; } ?>

<form method="POST">

<input type="text" name="otp" class="input" placeholder="Enter OTP" required>

<button class="btn" name="verify">

Verify OTP

</button>

</form>

</div>

</div>

</body>
</html>
