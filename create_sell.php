<?php

session_start();

if(!isset($_SESSION['user_id'])){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$fund_type = $_POST['fund_type'];
$amount = $_POST['amount'];
$payment_method = $_POST['payment_method'];

$user_query = mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_query);

$available_balance = $user['total_balance'] - $user['hold_balance'];

if($amount > $available_balance){

echo "Insufficient balance";
exit();

}

$price_query = mysqli_query($conn,"SELECT * FROM fund_prices WHERE fund_type='$fund_type'");
$price_data = mysqli_fetch_assoc($price_query);

$price = $price_data['price'];

$order_id = "ZEE".date("YmdHis");

$query = "INSERT INTO sell_orders
(order_id,user_id,fund_type,amount,price,payment_method,status)
VALUES
('$order_id','$user_id','$fund_type','$amount','$price','$payment_method','Pending')";

mysqli_query($conn,$query);

header("Location: ../user/orders.php");

?>