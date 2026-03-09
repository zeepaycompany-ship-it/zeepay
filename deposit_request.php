<?php

session_start();

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$amount = $_POST['amount'];

$order_id = "DEP".date("YmdHis");

mysqli_query($conn,"INSERT INTO deposits
(order_id,user_id,amount,status)
VALUES
('$order_id','$user_id','$amount','Pending')");

header("Location: ../user/dashboard.php");

?>
