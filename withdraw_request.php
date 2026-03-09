<?php

session_start();

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$amount = $_POST['amount'];
$method = $_POST['payment_method'];

$order_id = "WDR".date("YmdHis");

mysqli_query($conn,"INSERT INTO withdrawals
(order_id,user_id,amount,payment_method,status)
VALUES
('$order_id','$user_id','$amount','$method','Pending')");

mysqli_query($conn,"UPDATE users SET hold_balance = hold_balance + $amount WHERE id='$user_id'");

header("Location: ../user/dashboard.php");

?>
