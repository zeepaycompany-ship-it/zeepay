<?php

include("../config/database.php");

$q=mysqli_query($conn,"SELECT * FROM disputes ORDER BY id DESC");

?>

<h2>Disputes</h2>

<table border="1">

<tr>

<th>Order</th>
<th>User</th>
<th>Message</th>
<th>Proof</th>
<th>Chat</th>

</tr>

<?php while($d=mysqli_fetch_assoc($q)){ ?>

<tr>

<td><?php echo $d['order_id']; ?></td>

<td><?php echo $d['user_id']; ?></td>

<td><?php echo $d['message']; ?></td>

<td>

<a href="../uploads/disputes/<?php echo $d['proof']; ?>" target="_blank">

View

</a>

</td>

<td>

<a href="dispute_chat.php?order=<?php echo $d['order_id']; ?>">

Open Chat

</a>

</td>

</tr>

<?php } ?>

</table>