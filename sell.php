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


/* SELL SUBMIT */

if(isset($_POST['sell_submit'])){

$amount=floatval($_POST['amount']);
$method=intval($_POST['method']);
$price=floatval($_POST['price']);
$fund=$_POST['fund'];

if($amount>0 && $amount<=$available){

$order_id="ORD".time().rand(100,999);

mysqli_query($conn,"UPDATE users SET hold_balance=hold_balance+$amount WHERE id='$user_id'");

$receive=$amount*$price;

mysqli_query($conn,"INSERT INTO sell_orders(
order_id,
user_id,
fund_type,
quantity,
amount,
price,
payment_method,
status,
created_at
) VALUES(
'$order_id',
'$user_id',
'$fund',
'$amount',
'$receive',
'$price',
'$method',
'pending',
NOW()
)");

}

header("Location:sell.php");
exit();

}


/* CANCEL */

if(isset($_GET['cancel'])){

$id=intval($_GET['cancel']);

$q=mysqli_query($conn,"SELECT * FROM sell_orders WHERE id='$id' AND user_id='$user_id'");

if(mysqli_num_rows($q)>0){

$s=mysqli_fetch_assoc($q);

if($s['status']=="pending"){

$qty=$s['quantity'];

mysqli_query($conn,"UPDATE users SET hold_balance=hold_balance-$qty WHERE id='$user_id'");

mysqli_query($conn,"UPDATE sell_orders SET status='cancelled' WHERE id='$id'");

}

}

header("Location:sell.php");
exit();

}

$methods=mysqli_query($conn,"SELECT * FROM payment_methods WHERE user_id='$user_id'");

?><!DOCTYPE html><html><head><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Sell USDT</title><style>

*{margin:0;padding:0;box-sizing:border-box;font-family:Arial;}

body{
background:linear-gradient(180deg,#020617,#0f172a);
color:white;
display:flex;
justify-content:center;
}

.app{
width:390px;
min-height:100vh;
padding-bottom:90px;
}

.header{
padding:20px;
font-size:22px;
font-weight:bold;
}

.card{
background:linear-gradient(145deg,#020617,#1e293b);
margin:15px;
padding:20px;
border-radius:20px;
box-shadow:0 0 25px rgba(0,198,255,0.15);
border:1px solid rgba(255,255,255,0.05);
}

input,select{
width:100%;
padding:14px;
margin-top:10px;
border:none;
border-radius:12px;
outline:none;
background:#020617;
color:white;
}

.sellbtn{
width:100%;
padding:14px;
margin-top:15px;
border:none;
border-radius:14px;
background:linear-gradient(135deg,#00c6ff,#0072ff);
color:white;
font-weight:bold;
cursor:pointer;
font-size:15px;
}

.method{
display:flex;
align-items:center;
gap:10px;
background:#020617;
padding:12px;
border-radius:12px;
margin-top:8px;
border:1px solid rgba(255,255,255,0.05);
}

.history{
margin:15px;
}

.history-card{
background:linear-gradient(145deg,#020617,#1e293b);
padding:15px;
border-radius:15px;
margin-top:10px;
box-shadow:0 10px 30px rgba(0,0,0,0.5);
border:1px solid rgba(255,255,255,0.05);
}

.history-head{
display:flex;
justify-content:space-between;
font-weight:bold;
margin-bottom:10px;
}

.copybtn{
cursor:pointer;
color:#00c6ff;
font-size:14px;
}

.history-row{
font-size:13px;
margin-top:3px;
color:#cbd5e1;
}

.pending{color:orange;}
.completed{color:#00ff9c;}
.cancelled{color:red;}

</style></head><body><div class="app"><div class="header">
Sell USDT
</div><div class="card"><b>Available Balance</b>

<input value="<?php echo number_format($available,2); ?> USDT" disabled><form method="post"><select id="fund" name="fund" onchange="calc()" required><option value="" disabled selected>
Select Fund Type
</option><?php
$funds=mysqli_query($conn,"SELECT * FROM fund_prices");
while($f=mysqli_fetch_assoc($funds)){
?><option value="<?php echo $f['fund_type']; ?>" data-price="<?php echo $f['price']; ?>">
<?php echo $f['fund_type']; ?>
</option><?php } ?></select><input type="number" step="0.000001" name="amount" id="amount" placeholder="Enter USDT Amount" oninput="calc()" required><input type="hidden" name="price" id="priceInput"><div style="margin-top:8px;font-size:14px">Price : ₹ <span id="priceText">0</span> <br>

Receive : ₹ <span id="receive">0</span>

</div><b style="margin-top:10px;display:block;">Select Payment Method</b>

<?php while($m=mysqli_fetch_assoc($methods)){ ?><label class="method"><input type="radio" name="method" value="<?php echo $m['id']; ?>" required><?php echo $m['type']; ?> - <?php echo $m['account']; ?></label><?php } ?><button class="sellbtn" name="sell_submit">Submit Sell Order

</button></form></div><div class="history"><b>Sell History</b>

<?php

$sells=mysqli_query($conn,"SELECT * FROM sell_orders WHERE user_id='$user_id' ORDER BY id DESC LIMIT 3");

while($s=mysqli_fetch_assoc($sells)){

?><div class="history-card"><div class="history-head"><span>Order ID : <?php echo $s['order_id']; ?></span>

<span class="copybtn" onclick="copyOrder('<?php echo $s['order_id']; ?>')">📋</span>

</div><div class="history-row">
Fund Type : <?php echo $s['fund_type']; ?>
</div><div class="history-row">
Quantity : <?php echo $s['quantity']; ?> USDT
</div><div class="history-row">
Total Price : ₹<?php echo $s['amount']; ?>
</div><div class="history-row">
Created : <?php echo $s['created_at']; ?>
</div><div class="<?php echo $s['status']; ?>">
Status : <?php echo ucfirst($s['status']); ?>
</div><?php if($s['status']=="pending"){ ?><a href="sell.php?cancel=<?php echo $s['id']; ?>" style="color:red;font-size:13px;margin-top:5px;display:inline-block;">
Cancel Order
</a><?php } ?></div><?php } ?><div style="text-align:center;margin-top:15px"><button onclick="window.location='sell_history.php'" class="sellbtn">See More

</button></div></div></div><script>

function calc(){

let fund=document.getElementById("fund");

let price=fund.options[fund.selectedIndex].getAttribute("data-price");

let amount=document.getElementById("amount").value;

document.getElementById("priceText").innerText=price;

document.getElementById("receive").innerText=price*amount;

document.getElementById("priceInput").value=price;

}

function copyOrder(id){

navigator.clipboard.writeText(id);

alert("Order ID Copied");

}

</script><?php include("navbar.php"); ?></body></html>