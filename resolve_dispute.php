<?php

include("../config/database.php");

$order=$_GET['order'];

$q=mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$order'");
$s=mysqli_fetch_assoc($q);

$user_id=$s['user_id'];
$qty=$s['quantity'];

/* RELEASE PAYMENT */

mysqli_query($conn,"UPDATE users SET
total_balance=total_balance-$qty,
hold_balance=hold_balance-$qty
WHERE id='$user_id'");

/* ORDER COMPLETE */

mysqli_query($conn,"UPDATE sell_orders SET
status='completed'
WHERE id='$order'");

/* CLOSE DISPUTE */

mysqli_query($conn,"UPDATE disputes SET
status='resolved'
WHERE order_id='$order'");

header("Location:disputes.php");

?>