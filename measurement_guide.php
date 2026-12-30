<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$guide = [
["Bust", "Measure around the fullest part of the bust, keeping the tape straight at the back."],
["Waist", "Measure around the natural waist, the narrowest part of the body."],
["Hip", "Measure around the fullest part of the hips."],
["Shoulder", "Measure from one shoulder point to the other across the back."],
["Sleeve Length", "Measure from the shoulder point down to where you want the sleeve to end."],
["Armhole", "Measure around the armhole, keeping the tape comfortable, not tight."],
["Neck", "Measure around the base of the neck."],
["Blouse Length", "Measure from the shoulder down to where you want the blouse to end."],
["Dress Length", "Measure from the shoulder down to the full length you want."],
["Bottom Length", "Measure from the waist down to the ankle or desired length."]
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Measurement Guide - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:800px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px}
.box h1,.box h2{color:maroon;text-align:center}
.item{border:1px solid burlywood;background:ivory;padding:15px;margin-top:12px}
.item b{color:maroon}
.note{background:mistyrose;border:1px solid burlywood;padding:15px;margin-top:20px}
.box a{display:inline-block;background:maroon;color:white;text-decoration:none;padding:12px 25px;margin-top:20px}
.center{text-align:center}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Measurement Guide</h1>
<p class="center">Take all measurements in inches. Keep the tape snug, not tight.</p>

<?php foreach ($guide as $g) { ?>
<div class="item">
<b><?php echo $g[0]; ?></b><br>
<?php echo $g[1]; ?>
</div>
<?php } ?>

<div class="note">
<b>Tips:</b><br>
1. Stand straight while measuring.<br>
2. Wear light, fitted clothes.<br>
3. Ask someone to help for correct measurements.<br>
4. Keep 1 inch extra for comfort if you like a loose fit.
</div>

<p class="center"><a href="order.php">Place Your Order</a></p>
</div>

<?php include "footer.php"; ?>

</body>
</html>