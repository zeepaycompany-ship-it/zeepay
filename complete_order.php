<?php

include("../config/database.php");

$id = $_GET['id'];

mysqli_query($conn,"UPDATE sell_orders SET status='Completed' WHERE id='$id'");

header("Location: ../admin/orders.php");

?>