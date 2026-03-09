<?php

include("../config/database.php");

$id = $_GET['id'];

$order = mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$id'");
$data = mysqli_fetch_assoc($order);

$user_id = $data['user_id'];
$amount = $data['amount'];

mysqli_query($conn,"UPDATE sell_orders SET status='Accepted' WHERE id='$id'");

mysqli_query($conn,"UPDATE users SET hold_balance = hold_balance + $amount WHERE id='$user_id'");

header("Location: ../admin/orders.php");

?>
