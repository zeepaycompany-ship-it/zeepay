<?php

include("../config/database.php");

$id = $_GET['id'];

$wd = mysqli_query($conn,"SELECT * FROM withdrawals WHERE id='$id'");
$data = mysqli_fetch_assoc($wd);

$user_id = $data['user_id'];
$amount = $data['amount'];

mysqli_query($conn,"UPDATE withdrawals SET status='Approved' WHERE id='$id'");

mysqli_query($conn,"UPDATE users SET total_balance = total_balance - $amount WHERE id='$user_id'");

mysqli_query($conn,"UPDATE users SET hold_balance = hold_balance - $amount WHERE id='$user_id'");

header("Location: ../admin/withdrawals.php");

?>
