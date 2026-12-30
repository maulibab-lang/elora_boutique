<?php
if (!isset($boutiqueName)) $boutiqueName = "ELORA";
if (!isset($tagline)) $tagline = "Elegance in Every Thread";
?>
<style>
.elora-footer{background:maroon;color:floralwhite;text-align:center;padding:25px 10px;margin-top:40px;font-family:Verdana,sans-serif}
.elora-footer h2{color:goldenrod;margin:0;letter-spacing:3px}
.elora-footer p{margin:6px 0}
.elora-footer a{color:floralwhite;text-decoration:none;margin:0 9px;font-size:14px}
.elora-footer a:hover{color:goldenrod;text-decoration:underline}
.elora-footer .small{font-size:12px;color:burlywood}
</style>

<div class="elora-footer">
<h2><?php echo $boutiqueName; ?></h2>
<p><?php echo $tagline; ?></p>
<p>
<a href="index.php">Home</a>
<a href="collections.php">Collections</a>
<a href="about.php">About Us</a>
<a href="contact.php">Contact Us</a>
<a href="return_policy.php">Return Policy</a>
<a href="measurement_guide.php">Measurement Guide</a>
</p>
<p>Bhavnagar, Gujarat</p>
<p class="small">© <?php echo date("Y"); ?> ELORA. All rights reserved.</p>
</div>