<?php
session_start();
session_unset();
session_destroy();

$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
?>
<!DOCTYPE html>
<html>
<head>
<title>Logout - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:500px;margin:40px auto;background:white;border:1px solid burlywood;padding:35px;text-align:center}
.box h1{color:maroon}
.box a{display:inline-block;background:maroon;color:white;text-decoration:none;padding:12px 25px;margin:10px 5px 0 5px}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Logged Out</h1>
<p>You have been logged out successfully.</p>
<p>Thank you for visiting ELORA.</p>
<a href="login.php">Login Again</a>
<a href="index.php">Go to Home</a>
</div>

<?php include "footer.php"; ?>

</body>
</html>