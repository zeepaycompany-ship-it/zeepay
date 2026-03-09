<?php

session_start();
include("../config/database.php");

$order=$_GET['order'];

$q=mysqli_query($conn,"SELECT * FROM dispute_messages WHERE dispute_id='$order' ORDER BY id ASC");

while($m=mysqli_fetch_assoc($q)){

if($m['sender']=="user"){

echo "<div style='text-align:right;margin:5px'>
<span style='background:#00c6ff;padding:8px;border-radius:8px;color:white'>
".$m['message']."
</span></div>";

}else{

echo "<div style='text-align:left;margin:5px'>
<span style='background:#444;padding:8px;border-radius:8px;color:white'>
".$m['message']."
</span></div>";

}

}

?>