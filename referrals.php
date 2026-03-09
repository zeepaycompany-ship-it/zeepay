
<?php
include("../config/database.php");
include("layout.php");
$refs=mysqli_query($conn,"SELECT * FROM referrals ORDER BY id DESC");
?>
<div class="content">
<h2>Referral Earnings</h2>
<table>
<tr><th>ID</th><th>User</th><th>Amount</th><th>Date</th></tr>
<?php while($r=mysqli_fetch_assoc($refs)){ ?>
<tr>
<td><?php echo $r['id']; ?></td>
<td><?php echo $r['user_id']; ?></td>
<td><?php echo $r['amount']; ?></td>
<td><?php echo $r['date']; ?></td>
</tr>
<?php } ?>
</table>
</div>
