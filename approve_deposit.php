<?php

include("../config/database.php");

$id = $_GET['id'];

$dep = mysqli_query($conn,"SELECT * FROM deposits WHERE id='$id'");
$data = mysqli_fetch_assoc($dep);

$user_id = $data['user_id'];
$amount = $data['amount'];

mysqli_query($conn,"UPDATE deposits SET status='Approved' WHERE id='$id'");

mysqli_query($conn,"UPDATE users SET total_balance = total_balance + $amount WHERE id='$user_id'");

header("Location: ../admin/deposits.php");

?>
