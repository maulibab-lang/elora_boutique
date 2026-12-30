<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
?>
<!DOCTYPE html>
<html>
<head>
<title>Return Policy - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:800px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px;line-height:1.7}
.box h1,.box h2{color:maroon}
.box h1{text-align:center}
.highlight{background:mistyrose;border:1px solid burlywood;padding:15px;text-align:center;font-weight:bold;color:maroon}
.box a{display:inline-block;background:maroon;color:white;text-decoration:none;padding:12px 25px;margin-top:15px}
.center{text-align:center}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Return &amp; Alteration Policy</h1>

<p class="highlight">15 Days Return Policy</p>

<h2>Return</h2>
<p>You can return your order within 15 days of delivery if there is a stitching mistake or damage from our side.</p>

<h2>Alteration</h2>
<p>If the fitting is not correct, we will alter it free of cost within 15 days of delivery.</p>

<h2>Conditions</h2>
<p>
1. The dress should be unused and unwashed.<br>
2. Please bring your Order ID or bill.<br>
3. Custom stitched dresses can be altered, but cannot be returned for change of mind.<br>
4. Fabric bought from outside cannot be returned.
</p>

<h2>Refund</h2>
<p>If a return is approved, the refund will be given within 7 working days by the same payment method.</p>

<h2>How to Return</h2>
<p>Contact us from the Contact page with your Order ID, or visit our boutique with the dress and bill.</p>

<p class="center"><a href="contact.php">Contact Us</a></p>
</div>

<?php include "footer.php"; ?>

</body>
</html>