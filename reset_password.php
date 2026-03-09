<?php
include("config/database.php");

$phone=$_GET['phone'];

if(isset($_POST['reset'])){

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"UPDATE users SET password='$password' WHERE phone='$phone'");

header("Location: login.php");

}
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reset Password</title>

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

<h2>Reset Password</h2>

<form method="POST">

<input type="password" name="password" class="input" placeholder="New Password" required>

<button class="btn" name="reset">

Update Password

</button>

</form>

</div>

</div>

</body>
</html>
