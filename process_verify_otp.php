<?php

session_start();
include("config/database.php");

$phone = $_SESSION['otp_phone'];
$userotp = $_POST['otp'];

$query = mysqli_query($conn,"SELECT * FROM otp_verification WHERE phone='$phone' ORDER BY id DESC LIMIT 1");

$data = mysqli_fetch_assoc($query);

$dbotp = $data['otp'];

if($userotp == $dbotp){

$_SESSION['otp_verified'] = true;

header("Location: reset_password.php");
exit();

}else{

echo "Invalid OTP";

}

?>
