<?php

session_start();

include("../config/database.php");

$id = $_GET['id'];

$order = mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$id'");
$data = mysqli_fetch_assoc($order);

$user_id = $data['user_id'];
$amount = $data['amount'];

mysqli_query($conn,"UPDATE sell_orders SET status='Released' WHERE id='$id'");

mysqli_query($conn,"UPDATE users SET total_balance = total_balance - $amount WHERE id='$user_id'");

mysqli_query($conn,"UPDATE users SET hold_balance = hold_balance - $amount WHERE id='$user_id'");
$ref_query = mysqli_query($conn,"SELECT referred_by FROM users WHERE id='$user_id'");
$ref_data = mysqli_fetch_assoc($ref_query);

if($ref_data['referred_by']!=""){

$ref_code = $ref_data['referred_by'];

$ref_user = mysqli_query($conn,"SELECT id FROM users WHERE referral_code='$ref_code'");
$ref = mysqli_fetch_assoc($ref_user);

$ref_id = $ref['id'];

$reward = $amount * 0.01;

mysqli_query($conn,"UPDATE users SET total_balance = total_balance + $reward WHERE id='$ref_id'");

}

header("Location: ../user/orders.php");

?>
