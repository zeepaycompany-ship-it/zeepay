<?php
header("refresh:3;url=login.php");
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ZeePay</title>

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

text-align:center;

}

.logo{

width:120px;

animation:zoom 1.2s infinite alternate;

}

@keyframes zoom{

0%{transform:scale(0.9);}
100%{transform:scale(1.1);}

}

.text{

color:white;
margin-top:15px;
font-size:18px;

}

.loader{

margin-top:20px;

width:40px;
height:40px;

border:4px solid #fff;
border-top:4px solid transparent;

border-radius:50%;

animation:spin 1s linear infinite;

margin-left:auto;
margin-right:auto;

}

@keyframes spin{

0%{transform:rotate(0deg);}
100%{transform:rotate(360deg);}

}

</style>

</head>

<body>

<div class="container">

<img src="assets/logo.png" class="logo">

<div class="text">

Welcome to ZeePay

</div>

<div class="loader"></div>

</div>

</body>

</html>
