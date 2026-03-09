<?php

include("../config/database.php");

$order=$_GET['order'];

$q=mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$order'");
$s=mysqli_fetch_assoc($q);

$user_id=$s['user_id'];
$qty=$s['quantity'];

/* RELEASE HOLD BALANCE */

mysqli_query($conn,"UPDATE users SET
hold_balance=hold_balance-$qty
WHERE id='$user_id'");

/* CANCEL ORDER */

mysqli_query($conn,"UPDATE sell_orders SET
status='cancelled'
WHERE id='$order'");

/* CLOSE DISPUTE */

mysqli_query($conn,"UPDATE disputes SET
status='closed'
WHERE order_id='$order'");

header("Location:disputes.php");

?>