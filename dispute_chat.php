<?php

include("../config/database.php");

$order=$_GET['order'];

?>

<h2>Dispute Chat</h2>

<div id="chatBox" style="height:400px;overflow:auto;border:1px solid #ccc;padding:10px"></div>

<input id="msg" placeholder="Type message">

<button onclick="sendMsg()">Send</button>

<script>

let order="<?php echo $order; ?>";

function loadChat(){

fetch("../user/load_chat.php?order="+order)

.then(res=>res.text())

.then(data=>{

document.getElementById("chatBox").innerHTML=data;

});

}

setInterval(loadChat,2000);

loadChat();

function sendMsg(){

let msg=document.getElementById("msg").value;

fetch("send_admin_chat.php",{

method:"POST",

headers:{
'Content-Type':'application/x-www-form-urlencoded'
},

body:"order="+order+"&msg="+msg

})

.then(()=>{

document.getElementById("msg").value="";

loadChat();

});

}

</script>
<br><br>

<a href="resolve_dispute.php?order=<?php echo $order; ?>" 
style="
background:#00c853;
color:white;
padding:10px 20px;
border-radius:8px;
text-decoration:none">

Resolve (Payment Done)

</a>


<a href="refund_dispute.php?order=<?php echo $order; ?>" 
style="
background:red;
color:white;
padding:10px 20px;
border-radius:8px;
text-decoration:none;
margin-left:10px">

Refund User

</a>