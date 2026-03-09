<?php

include("../config/database.php");

$phone = $_POST['phone'];
$password = $_POST['password'];
$referral = $_POST['referral'];

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$referral_code = substr(md5(rand()),0,6);

$query = "INSERT INTO users (phone,password,referral_code,referred_by)
VALUES ('$phone','$password_hash','$referral_code','$referral')";

if(mysqli_query($conn,$query)){

header("Location: ../login.php");

}else{

echo "Signup failed";

}

?>
