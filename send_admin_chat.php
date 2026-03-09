<?php

include("../config/database.php");

$order=$_POST['order'];
$msg=$_POST['msg'];

mysqli_query($conn,"INSERT INTO dispute_messages(

dispute_id,
sender,
message,
created_at

) VALUES(

'$order',
'admin',
'$msg',
NOW()

)");

?>