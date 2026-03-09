
<?php
session_start();
include("../config/database.php");
if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];
$q=mysqli_query($conn,"SELECT * FROM admin_users WHERE email='$email' AND password='$password'");
if(mysqli_num_rows($q)>0){
$_SESSION['admin']=$email;
header("Location: dashboard.php");
exit();
}else{$error="Invalid Login";}
}
?>
<!DOCTYPE html>
<html>
<head>
<title>ZeePay Admin Login</title>
<style>
body{background:#0f2027;font-family:Arial;display:flex;justify-content:center;align-items:center;height:100vh;color:white;}
.card{background:#1e293b;padding:30px;border-radius:15px;width:320px;text-align:center;}
input{width:100%;padding:12px;margin-top:10px;border:none;border-radius:8px;}
button{margin-top:15px;width:100%;padding:12px;border:none;border-radius:8px;background:#00c6ff;color:white;font-weight:bold;cursor:pointer;}
</style>
</head>
<body>
<div class="card">
<h2>Admin Login</h2>
<?php if(isset($error)){ echo "<p>$error</p>"; } ?>
<form method="POST">
<input type="email" name="email" placeholder="Admin Email" required>
<input type="password" name="password" placeholder="Password" required>
<button name="login">Login</button>
</form>
</div>
</body>
</html>
