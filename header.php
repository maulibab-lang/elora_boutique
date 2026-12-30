<?php
if (!isset($boutiqueName)) $boutiqueName = "ELORA";
if (!isset($tagline)) $tagline = "Elegance in Every Thread";
$whatsappNumber = "917567731121";
?>
<style>
.elora-header{background:floralwhite;text-align:center;padding:15px 10px 10px 10px;border-bottom:2px solid burlywood;font-family:Verdana,sans-serif}
.elora-header img{width:90px;height:90px;object-fit:cover;border-radius:50%;border:2px solid goldenrod}
.elora-header h1{color:maroon;margin:5px 0 0 0;font-size:32px;letter-spacing:3px}
.elora-header p{color:darkgoldenrod;margin:2px 0 12px 0;font-size:13px}
.elora-nav{line-height:2}
.elora-nav a{color:maroon;text-decoration:none;margin:0 9px;font-weight:bold;font-size:14px}
.elora-nav a:hover{color:darkgoldenrod;text-decoration:underline}
.whatsapp-btn{position:fixed;right:20px;bottom:20px;background:seagreen;color:white;text-decoration:none;padding:14px 20px;border-radius:30px;font-family:Verdana,sans-serif;font-weight:bold;box-shadow:2px 2px 8px gray;z-index:999}
.whatsapp-btn:hover{background:darkgreen}
</style>

<div class="elora-header">
<img src="boutique_photos/logo.jpg" alt="ELORA Logo">
<h1><?php echo $boutiqueName; ?></h1>
<p><?php echo $tagline; ?></p>

<div class="elora-nav">
<a href="index.php">Home</a>
<a href="collections.php">Collections</a>
<a href="festival.php">Festival</a>
<a href="tryon.php">Virtual Try-On</a>
<a href="price_calculator.php">Price Calculator</a>
<a href="measurement_guide.php">Measurement Guide</a>
<a href="trial.php">Trial</a>
<a href="reviews.php">Reviews</a>
<a href="gallery.php">Gallery</a>
<a href="tracking.php">Track Order</a>
<a href="my_orders.php">My Orders</a>
<a href="wishlist.php">Wishlist</a>
<a href="add_to_cart.php">Cart</a>
<a href="profile.php">Profile</a>
<a href="about.php">About Us</a>
<a href="contact.php">Contact Us</a>
<a href="gift_card.php">Gift Cards</a>
<a href="return_policy.php">Return Policy</a>
<a href="login.php">Login</a>
<a href="logout.php">Logout</a>
</div>
</div>

<a class="whatsapp-btn" target="_blank" href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode("Hello ELORA, I want to know about your designs."); ?>">WhatsApp Us</a>