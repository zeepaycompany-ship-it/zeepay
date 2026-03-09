<?php
session_start();
include("config/database.php");

$error="";

if(isset($_POST['login'])){

$phone=$_POST['phone'];
$password=$_POST['password'];

$q=mysqli_query($conn,"SELECT * FROM users WHERE phone='$phone'");
$user=mysqli_fetch_assoc($q);

if($user && password_verify($password,$user['password'])){

$_SESSION['user']=$user['id'];

header("Location: success.php?type=login");
exit();

}
else{

$error="Wrong Mobile Number or Password";

}

}
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZeePay Login</title>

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

display:flex;
align-items:center;
justify-content:center;
gap:8px;

}

.spinner{

width:18px;
height:18px;

border:3px solid white;
border-top:3px solid transparent;

border-radius:50%;

animation:spin 1s linear infinite;

display:none;

}

@keyframes spin{

0%{transform:rotate(0deg);}
100%{transform:rotate(360deg);}

}

.error{

color:red;
margin-bottom:10px;

}

.links{

margin-top:10px;
font-size:14px;

}

.links a{

text-decoration:none;
color:#0072ff;

}

.social{

display:flex;
justify-content:center;
gap:20px;
margin-top:15px;

}

.iconbtn{

width:45px;
height:45px;

display:flex;
align-items:center;
justify-content:center;

border-radius:50%;

background:#f2f2f2;

box-shadow:0 5px 10px rgba(0,0,0,0.2);

}

.iconbtn img{

width:22px;

}

</style>

<script>

function startLoading(){

document.getElementById("spinner").style.display="block";

document.getElementById("btntext").innerText="Please wait";

}

</script>

</head>

<body>

<div class="container">

<div class="card">

<img src="assets/logo.png" class="logo">

<h2 class="title">Login</h2>

<?php if($error!=""){ ?>

<p class="error"><?php echo $error; ?></p>

<?php } ?>

<form method="POST" onsubmit="startLoading()">

<input type="text" name="phone" class="input" placeholder="Mobile Number" required>

<input type="password" name="password" class="input" placeholder="Password" required>

<button class="btn" name="login">

<span id="btntext">Login</span>

<div class="spinner" id="spinner"></div>

</button>

</form>

<div class="links">

Don't have account ?

<a href="signup.php">Sign Up</a>

<br>

<a href="forgot_password.php">Forgot Password ?</a>

</div>

<div class="social">

<a href="https://t.me/YOURTELEGRAM" class="iconbtn">

<img src="https://cdn-icons-png.flaticon.com/512/2111/2111646.png">

</a>

<a href="https://wa.me/YOURNUMBER" class="iconbtn">

<img src="https://cdn-icons-png.flaticon.com/512/733/733585.png">

</a>

</div>

</div>

</div>

</body>

</html>
