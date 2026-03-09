<?php

$type=$_GET['type'];

if($type=="login"){
$redirect="user/dashboard.php";
$msg="Login Successful";
}

if($type=="password"){
$redirect="login.php";
$msg="Password Updated Successfully";
}

if($type=="register"){
$redirect="login.php";
$msg="Account Created Successfully";
}

header("refresh:2;url=$redirect");

?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Success</title>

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

.card{

background:white;
padding:40px;
border-radius:25px;
text-align:center;
width:320px;

box-shadow:0 10px 40px rgba(0,0,0,0.4);

animation:pop .5s ease;

}

@keyframes pop{

0%{transform:scale(.5);opacity:0;}
100%{transform:scale(1);opacity:1;}

}

.check{

width:80px;
height:80px;
border-radius:50%;
background:#00c853;

display:flex;
align-items:center;
justify-content:center;

margin:auto;
margin-bottom:15px;

}

.check i{

color:white;
font-size:35px;

}

.title{

font-size:22px;
margin-bottom:5px;

}

</style>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

<body>

<div class="card">

<div class="check">

<i class="fa fa-check"></i>

</div>

<h2 class="title"><?php echo $msg; ?></h2>

</div>

</body>

</html>
