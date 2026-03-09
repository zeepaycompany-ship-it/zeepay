
<?php
session_start();
include("../config/database.php");

$phone = $_POST['phone'];
$otp = rand(100000,999999);

$_SESSION['otp_phone'] = $phone;

mysqli_query($conn,"INSERT INTO otp_verification(phone,otp) VALUES('$phone','$otp')");

/* SMS API */
file_get_contents("https://apihome.in/panel/api/bulksms/?key=e5efeee0dbd380d3775d94b60a98972f97067&mobile=$phone&otp=$otp");

header("Location: ../verify_otp.php");
?>

