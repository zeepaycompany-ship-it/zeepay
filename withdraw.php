<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

$u=mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM users WHERE id='$user_id'"));

$total=$u['total_balance'];
$hold=$u['hold_balance'];

$available=$total-$hold;

/* WITHDRAW SUBMIT */

if(isset($_POST['withdraw_submit'])){

$wallet=mysqli_real_escape_string($conn,$_POST['wallet']);
$amount=floatval($_POST['amount']);

if($amount<=0){
echo "<script>alert('Invalid Amount');</script>";
}

else if($amount>$available){

echo "<script>alert('Insufficient Balance');</script>";

}else{

/* HOLD BALANCE */

mysqli_query($conn,"UPDATE users SET hold_balance=hold_balance+$amount WHERE id='$user_id'");

/* GENERATE ORDER ID */

$order_id="WD".time().rand(100,999);

/* INSERT WITHDRAW */

mysqli_query($conn,"INSERT INTO withdrawals(
order_id,
user_id,
amount,
payment_method,
status,
created_at
) VALUES(
'$order_id',
'$user_id',
'$amount',
'$wallet',
'pending',
NOW()
)");

echo "<script>alert('Withdrawal Request Submitted');window.location='withdrawal.php';</script>";

}

}

$history=mysqli_query($conn,"SELECT * FROM withdrawals WHERE user_id='$user_id' ORDER BY id DESC");

?>
<?php include("navbar.php"); ?>