<?php
include("../config/database.php");

$data = mysqli_query($conn,"SELECT * FROM support_settings LIMIT 1");
$support = mysqli_fetch_assoc($data);
?>

<!DOCTYPE html>
<html>
<head>

<title>Support</title>

<link rel="stylesheet" href="../assets/css/style.css">

</head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<body>

<div class="header">
Support
</div>

<div class="container">

<h3>Need Help?</h3>

<div class="card">

<a href="<?php echo $support['telegram']; ?>">
Telegram Support
</a>

</div>

<div class="card">

<a href="<?php echo $support['whatsapp']; ?>">
WhatsApp Support
</a>

</div>

</div>

<?php include("navbar.php"); ?>

</div>

</body>
</html>
