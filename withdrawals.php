<?php
include("../config/database.php");
include("layout.php");

/* SEARCH */

$search="";

if(isset($_GET['search'])){
$search=$_GET['search'];

$withdraw=mysqli_query($conn,"SELECT withdrawals.*, users.phone
FROM withdrawals
JOIN users ON withdrawals.user_id = users.id
WHERE withdrawals.id LIKE '%$search%'
ORDER BY withdrawals.id DESC");

}else{

$withdraw=mysqli_query($conn,"SELECT withdrawals.*, users.phone
FROM withdrawals
JOIN users ON withdrawals.user_id = users.id
ORDER BY withdrawals.id DESC");

}

/* APPROVE WITHDRAWAL */

if(isset($_GET['approve'])){

$id=intval($_GET['approve']);

$q=mysqli_query($conn,"SELECT * FROM withdrawals WHERE id='$id'");
$w=mysqli_fetch_assoc($q);

if($w['status']=="pending"){

$user_id=$w['user_id'];
$amount=$w['amount'];

mysqli_query($conn,"UPDATE withdrawals SET status='completed' WHERE id='$id'");

mysqli_query($conn,"UPDATE users
SET
total_balance = total_balance - $amount,
hold_balance = hold_balance - $amount
WHERE id='$user_id'");

}

header("Location: withdrawals.php");
exit();

}

/* REJECT WITHDRAWAL */

if(isset($_GET['reject'])){

$id=intval($_GET['reject']);

$q=mysqli_query($conn,"SELECT * FROM withdrawals WHERE id='$id'");
$w=mysqli_fetch_assoc($q);

if($w['status']=="pending"){

$user_id=$w['user_id'];
$amount=$w['amount'];

mysqli_query($conn,"UPDATE users
SET hold_balance = hold_balance - $amount
WHERE id='$user_id'");

mysqli_query($conn,"UPDATE withdrawals SET status='rejected' WHERE id='$id'");

}

header("Location: withdrawals.php");
exit();

}

?>

<div class="content">

<h2>Withdraw Requests</h2>

<form method="GET" style="margin-bottom:20px;">
<input type="text" name="search" placeholder="Search Withdraw ID">
<button>Search</button>
</form>

<table>

<tr>
<th>ID</th>
<th>Phone</th>
<th>Amount</th>
<th>Wallet</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($w=mysqli_fetch_assoc($withdraw)){ ?>

<tr>

<td>#<?php echo $w['id']; ?></td>

<td><?php echo $w['phone']; ?></td>

<td><?php echo $w['amount']; ?> USDT</td>

<td>

<input type="text" value="<?php echo $w['payment_method']; ?>" id="wallet<?php echo $w['id']; ?>" readonly style="width:200px;">

<button onclick="copyWallet('<?php echo $w['id']; ?>')">Copy</button>

</td>

<td><?php echo ucfirst($w['status']); ?></td>

<td>

<a href="?approve=<?php echo $w['id']; ?>">Approve</a> |
<a href="?reject=<?php echo $w['id']; ?>">Reject</a>

</td>

</tr>

<?php } ?>

</table>

</div>

<script>

function copyWallet(id){

var copyText=document.getElementById("wallet"+id);

copyText.select();

copyText.setSelectionRange(0,99999);

document.execCommand("copy");

alert("Wallet copied");

}

</script>
