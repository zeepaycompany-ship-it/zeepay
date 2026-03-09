<?php

include("../config/database.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE sell_orders SET status='Dispute' WHERE id='$id'");

header("Location: ../user/orders.php");

?>