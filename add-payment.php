<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

if(isset($_POST['save'])){

$type=$_POST['type'];
$name=$_POST['name'];
$account=$_POST['account'];
$extra=$_POST['extra'];

mysqli_query($conn,"INSERT INTO payment_methods(user_id,type,name,account,extra)
VALUES('$user_id','$type','$name','$account','$extra')");

header("Location: payment-method.php");
exit();

}
?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Payment Method</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{

background:#0f2027;
color:white;
display:flex;
justify-content:center;

}

.app{

width:390px;
min-height:100vh;

}

.header{

padding:20px;
font-size:22px;
font-weight:bold;

}

.card{

background:#1e293b;
margin:20px;
padding:20px;
border-radius:15px;

}

select,input{

width:100%;
padding:12px;
margin-top:10px;
border-radius:10px;
border:none;
outline:none;

}

button{

width:100%;
padding:14px;
margin-top:15px;
border:none;
border-radius:10px;

background:linear-gradient(135deg,#00c6ff,#0072ff);

color:white;
font-weight:bold;
font-size:15px;

cursor:pointer;

}



</style>

</head>

<body>

<div class="app">

<div class="header">

Add Payment Method

</div>

<div class="card">

<form method="POST">

<select name="type" id="type" onchange="changeFields()">

<option value="UPI">UPI</option>
<option value="Bank">Bank Account</option>
<option value="Loan">Loan Repayment</option>

</select>

<div id="fields">

<input type="text" name="name" placeholder="Account Holder Name">

<input type="text" name="account" placeholder="UPI ID">

<input type="text" name="extra" placeholder="Optional">

</div>

<button name="save">Save Payment Method</button>

</form>

</div>

<!-- BOTTOM NAV -->

<?php include("navbar.php"); ?>

<script>

function changeFields(){

var type=document.getElementById("type").value;

var html="";

if(type=="UPI"){

html=`

<input type="text" name="name" placeholder="Account Holder Name">

<input type="text" name="account" placeholder="UPI ID">

<input type="text" name="extra" placeholder="Optional">

`;

}

if(type=="Bank"){

html=`

<input type="text" name="name" placeholder="Account Holder Name">

<input type="text" name="account" placeholder="Account Number">

<input type="text" name="extra" placeholder="IFSC Code">

`;

}

if(type=="Loan"){

html=`

<input type="text" name="name" placeholder="Finance Company Name">

<input type="text" name="account" placeholder="Finance Website URL">

<input type="text" name="extra" placeholder="Username | Password">

`;

}

document.getElementById("fields").innerHTML=html;

}

</script>

</body>

</html>
