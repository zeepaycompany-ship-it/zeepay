<?php

session_start();
include("../config/database.php");

$user=$_SESSION['user'];

$order=$_POST['order'];
$msg=$_POST['msg'];

mysqli_query($conn,"INSERT INTO dispute_messages(

dispute_id,
sender,
message,
created_at

) VALUES(

'$order',
'user',
'$msg',
NOW()

)");

?>