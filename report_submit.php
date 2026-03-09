<?php

session_start();
include("../config/database.php");

$user_id=$_SESSION['user'];

$order_id=$_POST['order_id'];
$message=$_POST['message'];

$file=$_FILES['proof']['name'];
$tmp=$_FILES['proof']['tmp_name'];

move_uploaded_file($tmp,"../uploads/disputes/".$file);

mysqli_query($conn,"INSERT INTO disputes(
order_id,
user_id,
message,
proof,
created_at
) VALUES(
'$order_id',
'$user_id',
'$message',
'$file',
NOW()
)");

mysqli_query($conn,"UPDATE sell_orders SET status='dispute' WHERE id='$order_id'");

header("Location:sell.php");

?>