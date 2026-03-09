<style>

.bottomnav{
position:fixed;
bottom:0;
left:0;
right:0;
margin:auto;
max-width:390px;
height:65px;
background:#0f172a;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 10px;
border-top:1px solid rgba(255,255,255,0.08);
z-index:999;
}

/* NAV ITEMS */

.navitem{
flex:1;
text-align:center;
color:#9ca3af;
font-size:12px;
text-decoration:none;
}

.navitem img{
width:22px;
display:block;
margin:auto;
margin-bottom:3px;
}

/* CENTER SPACE */

.navspace{
flex:1;
}

/* CENTER BUTTON */

.centerbtn{
position:absolute;
top:-30px;
left:50%;
transform:translateX(-50%);

width:60px;
height:60px;

border-radius:50%;

background:#020617;

display:flex;
align-items:center;
justify-content:center;

font-size:30px;
color:white;

text-decoration:none;

border:4px solid #0f172a;

box-shadow:0 0 12px rgba(0,198,255,0.6);
}

</style>



<div class="bottomnav">

<a href="dashboard.php" class="navitem">
<img src="https://cdn-icons-png.flaticon.com/512/1946/1946436.png">
Home
</a>

<a href="sell.php" class="navitem">
<img src="https://cdn-icons-png.flaticon.com/512/2331/2331941.png">
Sell
</a>

<div class="navspace"></div>

<a href="team.php" class="navitem">
<img src="https://cdn-icons-png.flaticon.com/512/681/681494.png">
Team
</a>

<a href="profile.php" class="navitem">
<img src="https://cdn-icons-png.flaticon.com/512/1077/1077114.png">
Profile
</a>

<a href="deposit.php" class="centerbtn">
+
</a>

</div>
