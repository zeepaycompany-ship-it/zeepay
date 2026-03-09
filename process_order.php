<?php

include("../config/database.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE sell_orders SET status='Processing' WHERE id='$id'");

header("Location: ../admin/orders.php");

?>