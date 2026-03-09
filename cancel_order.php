<?php

session_start();

if(!isset($_SESSION['user_id'])){
header("Location: ../login.php");
exit();
}

include("../config/database.php");

$user_id = $_SESSION['user_id'];

$order_id = $_GET['id'];

$order = mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$order_id' AND user_id='$user_id'");
$data = mysqli_fetch_assoc($order);

if($data['status']=="Pending"){

mysqli_query($conn,"DELETE FROM sell_orders WHERE id='$order_id'");

}

header("Location: ../user/orders.php");

?>
