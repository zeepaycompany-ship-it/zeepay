<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

/* DEPOSIT SUBMIT */

if(isset($_POST['submitDeposit'])){

$amount = $_POST['amount'];
$txid = $_POST['txid'];

$order_id = "DEP".rand(100000,999999);

mysqli_query($conn,"INSERT INTO deposits (order_id,user_id,amount,trx_hash,status,created_at)
VALUES ('$order_id','$user_id','$amount','$txid','pending',NOW())");

header("Location: deposit.php");
exit();

}

$wallet_query = mysqli_query($conn,"SELECT * FROM wallet_settings WHERE id=1");
$wallet = mysqli_fetch_assoc($wallet_query);

$history=mysqli_query($conn,"SELECT * FROM deposits WHERE user_id='$user_id' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Deposit USDT</title>

<style>

body{
background:linear-gradient(180deg,#0f172a,#020617);
color:white;
font-family:Arial;
display:flex;
justify-content:center;
}

.app{
width:100%;
max-width:390px;
padding-bottom:90px;
}

.header{
padding:20px;
font-size:22px;
font-weight:bold;
}

/* MAIN CARD */

.card{
background:#1e293b;
margin:15px;
padding:20px;
border-radius:18px;
box-shadow:0 0 25px rgba(0,198,255,0.15);
}

/* QR */

.qr{
text-align:center;
margin-top:10px;
}

.qr img{
width:140px;
background:white;
padding:8px;
border-radius:14px;
box-shadow:0 0 15px rgba(0,198,255,0.4);
}

/* ADDRESS */

.address{
background:#020617;
padding:12px;
border-radius:10px;
margin-top:15px;
font-size:13px;
word-break:break-all;
display:flex;
justify-content:space-between;
align-items:center;
}

.copy-btn{
background:linear-gradient(135deg,#00c6ff,#0072ff);
border:none;
padding:7px 12px;
border-radius:8px;
font-size:12px;
color:white;
cursor:pointer;
}

/* WARNING */

.notice{
background:#020617;
padding:10px;
border-radius:10px;
margin-top:12px;
text-align:center;
font-size:13px;
color:#ffcc00;
}

/* INPUT */

.input{
width:100%;
margin-top:12px;
padding:13px;
border:none;
border-radius:10px;
background:#020617;
color:white;
}

/* BUTTON */

.deposit-btn{
width:100%;
margin-top:16px;
padding:14px;
border:none;
border-radius:12px;
background:linear-gradient(135deg,#00c6ff,#0072ff);
color:white;
font-weight:bold;
font-size:15px;
cursor:pointer;
box-shadow:0 0 15px rgba(0,198,255,0.4);
}

/* HISTORY */

.history{
margin:15px;
}

.history-title{
margin-bottom:10px;
font-weight:bold;
}

.history-item{
background:#1e293b;
padding:12px;
border-radius:10px;
margin-bottom:10px;
display:flex;
justify-content:space-between;
}

.status{
font-size:12px;
}

.pending{color:orange;}
.completed{color:#00ff9c;}

/* NAV */



</style>

</head>

<body>

<div class="app">

<div class="header">
Deposit USDT
</div>

<div class="card">

<div class="qr">
<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?php echo $wallet['trc20_wallet']; ?>">
</div>

<div class="address">

<span id="wallet">
<?php echo $wallet['trc20_wallet']; ?>
</span>

<button class="copy-btn" onclick="copyAddress()">Copy</button>

</div>

<div class="notice">
⚠ Only supports TRC20 network
</div>

<form method="post">

<input type="number" step="0.000001" name="amount" placeholder="Enter USDT Amount" class="input" required>

<input type="text" name="txid" placeholder="Transaction Hash (optional)" class="input">

<button class="deposit-btn" name="submitDeposit">
Submit Deposit Request
</button>

</form>

</div>

<div class="history">

<div class="history-title">
Deposit History
</div>

<?php while($d=mysqli_fetch_assoc($history)){ ?>

<div class="history-item">

<div>
<?php echo $d['amount']; ?> USDT
<br>
<small><?php echo $d['created_at']; ?></small>
</div>

<div class="status <?php echo $d['status']; ?>">
<?php echo ucfirst($d['status']); ?>
</div>

</div>

<?php } ?>

</div>

</div>

<?php include("navbar.php"); ?>
</div>

<script>

function copyAddress(){
let text=document.getElementById("wallet").innerText;
navigator.clipboard.writeText(text);
alert("Wallet address copied");
}

</script>

</body>
</html>
