<?php
session_start();
include("../config/database.php");

if(!isset($_SESSION['user'])){
header("Location: ../login.php");
exit();
}

$user_id=$_SESSION['user'];

$orders=mysqli_query($conn,"
SELECT id,amount,status,created_at,'Sell' as type FROM sell_orders WHERE user_id='$user_id'
UNION
SELECT id,amount,status,created_at,'Deposit' as type FROM deposits WHERE user_id='$user_id'
UNION
SELECT id,amount,status,created_at,'Withdraw' as type FROM withdrawals WHERE user_id='$user_id'
ORDER BY created_at DESC
");

?>

<!DOCTYPE html>
<html>

<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Orders</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial;
}

body{
background:#0f2027;
color:white;
display:flex;
justify-content:center;
}

.app{
width:390px;
min-height:100vh;
padding-bottom:80px;
}

.header{
padding:20px;
font-size:22px;
font-weight:bold;
}

/* SEARCH */

.searchbox{
padding:0 15px;
margin-bottom:10px;
}

.searchbox input{
width:100%;
padding:12px;
border-radius:10px;
border:none;
background:#1e293b;
color:white;
}

/* FILTER */

.filters{
display:flex;
gap:10px;
padding:10px 15px;
}

.filter-btn{
flex:1;
padding:10px;
background:#1e293b;
border-radius:10px;
text-align:center;
font-size:13px;
cursor:pointer;
transition:0.3s;
}

.filter-btn.active{
background:linear-gradient(135deg,#00c6ff,#0072ff);
}

/* ORDER CARD */

.order{
background:#1e293b;
margin:10px 15px;
padding:15px;
border-radius:12px;
animation:fadeUp 0.4s;
cursor:pointer;
}

@keyframes fadeUp{

from{
opacity:0;
transform:translateY(10px);
}

to{
opacity:1;
transform:translateY(0);
}

}

.row{
display:flex;
justify-content:space-between;
margin:4px 0;
font-size:13px;
}

.status{
padding:3px 8px;
border-radius:8px;
font-size:11px;
}

.processing{
background:#f59e0b;
}

.completed{
background:#22c55e;
}

.cancelled{
background:#ef4444;
}

/* POPUP */

.popup{
position:fixed;
top:0;
left:0;
width:100%;
height:100%;
background:rgba(0,0,0,0.6);
display:none;
align-items:center;
justify-content:center;
}

.popupCard{
background:#1e293b;
padding:20px;
border-radius:15px;
width:300px;
text-align:center;
}

.popupCard button{
margin-top:10px;
padding:10px;
border:none;
border-radius:8px;
background:#00c6ff;
color:white;
cursor:pointer;
}

/* NAV */



</style>

</head>

<body>

<div class="app">

<div class="header">
Orders
</div>

<div class="searchbox">
<input type="text" id="search" placeholder="Search Order ID...">
</div>

<div class="filters">

<div class="filter-btn active" onclick="filterOrders('all',this)">All</div>
<div class="filter-btn" onclick="filterOrders('processing',this)">Processing</div>
<div class="filter-btn" onclick="filterOrders('completed',this)">Completed</div>
<div class="filter-btn" onclick="filterOrders('cancelled',this)">Cancelled</div>

</div>

<div id="orders">

<?php while($o=mysqli_fetch_assoc($orders)){ ?>

<div class="order" 
data-status="<?php echo $o['status']; ?>"
data-id="<?php echo $o['id']; ?>"
onclick="openOrder('<?php echo $o['type'].$o['id']; ?>','<?php echo $o['type']; ?>','<?php echo $o['amount']; ?>','<?php echo $o['status']; ?>','<?php echo $o['created_at']; ?>')">

<div class="row">
<span>Order ID</span>
<span>#<?php echo $o['type'].$o['id']; ?></span>
</div>

<div class="row">
<span>Type</span>
<span><?php echo $o['type']; ?></span>
</div>

<div class="row">
<span>Amount</span>
<span><?php echo $o['amount']; ?> USDT</span>
</div>

<div class="row">
<span>Date</span>
<span><?php echo $o['created_at']; ?></span>
</div>

<div class="row">
<span>Status</span>

<span class="status <?php echo $o['status']; ?>">
<?php echo ucfirst($o['status']); ?>
</span>

</div>

</div>

<?php } ?>

</div>

</div>

<!-- POPUP -->

<div id="orderPopup" class="popup">

<div class="popupCard">

<h3>Order Details</h3>

<pre id="orderText"></pre>

<button onclick="copyOrder()">Copy</button>
<button onclick="closeOrder()">Close</button>

</div>

</div>

<!-- NAV -->

<?php include("navbar.php"); ?>

</div>

<script>

/* FILTER */

function filterOrders(status,btn){

document.querySelectorAll(".filter-btn").forEach(b=>b.classList.remove("active"));
btn.classList.add("active");

document.querySelectorAll(".order").forEach(o=>{

if(status=="all"){
o.style.display="block";
}else{

if(o.dataset.status==status){
o.style.display="block";
}else{
o.style.display="none";
}

}

});

}

/* SEARCH */

document.getElementById("search").addEventListener("keyup",function(){

let val=this.value.toLowerCase();

document.querySelectorAll(".order").forEach(o=>{

let id=o.dataset.id;

if(id.includes(val)){
o.style.display="block";
}else{
o.style.display="none";
}

});

});

/* POPUP */

let orderData="";

function openOrder(id,type,amount,status,date){

orderData=`Order ID : ${id}
Type : ${type}
Amount : ${amount} USDT
Status : ${status}
Date : ${date}`;

document.getElementById("orderText").innerText=orderData;

document.getElementById("orderPopup").style.display="flex";

}

function closeOrder(){

document.getElementById("orderPopup").style.display="none";

}

function copyOrder(){

navigator.clipboard.writeText(orderData);

alert("Order details copied");

}

/* PULL REFRESH */

let startY=0;

document.addEventListener("touchstart",function(e){
startY=e.touches[0].clientY;
});

document.addEventListener("touchmove",function(e){

let moveY=e.touches[0].clientY;

if(moveY-startY>120){

location.reload();

}

});

</script>

</body>

</html>
