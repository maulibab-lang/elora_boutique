<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$features = [
    ["Custom Designs", "Choose a design and make it your own with your favourite neck, sleeve and work style."],
    ["Online Measurements", "Give your measurements online from home. No need to visit the boutique again and again."],
    ["Boutique Fabric", "Pick beautiful fabric from our collection, or give your own fabric for stitching."],
    ["Virtual Try-On", "Upload your photo and see how the design will look on you before you order."],
    ["Order Tracking", "Track your order at every stage, from cutting and stitching to delivery."],
    ["Perfect Fitting", "Every outfit is stitched only for you, with care in every stitch."]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | About Us</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:Georgia, serif; background:ivory; color:darkslategray; }
  a { text-decoration:none; color:inherit; }
  header {
    display:flex; justify-content:space-between; align-items:center;
    padding:12px 5%; background:ivory; border-bottom:2px solid darkgoldenrod;
    position:sticky; top:0; z-index:10; flex-wrap:wrap; gap:12px;
  }
  .brand { display:flex; align-items:center; gap:12px; }
  .brand img { width:46px; height:46px; border-radius:50%; object-fit:cover; border:2px solid darkgoldenrod; }
  .logo { font-size:24px; letter-spacing:6px; color:maroon; font-weight:bold; }
  nav a { margin:0 14px; font-size:15px; }
  nav a:hover, nav a.active { color:maroon; font-weight:bold; }
  .hero {
    display:flex; align-items:center; justify-content:center; gap:65px;
    padding:65px 6% 75px; flex-wrap:wrap;
    background:linear-gradient(to bottom, antiquewhite, ivory);
  }
  .hero-text { max-width:500px; }
  .hero-text img.logo-big {
    width:92px; height:92px; border-radius:50%; object-fit:cover;
    border:3px solid darkgoldenrod; margin-bottom:18px;
  }
  .welcome { letter-spacing:4px; font-size:12px; color:sienna; }
  .hero-text h1 { font-size:46px; color:maroon; line-height:1.2; margin:12px 0; }
  .hero-text h1 span { color:darkgoldenrod; }
  .hero-text p { color:dimgray; line-height:1.9; margin-bottom:18px; }
  .btn {
    display:inline-block; background:maroon; color:white;
    padding:13px 36px; border-radius:30px; margin-right:12px; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:maroon; color:white; }
  .hero-photo { position:relative; }
  .hero-photo .main {
    width:330px; height:460px; object-fit:cover;
    border-radius:165px 165px 18px 18px; border:4px solid white;
    outline:2px dashed darkgoldenrod; outline-offset:10px;
  }
  .hero-photo .mini {
    position:absolute; width:110px; height:140px; object-fit:cover;
    border:4px solid white; border-radius:14px; box-shadow:0 10px 22px lightgray;
  }
  .hero-photo .mini.one { left:-55px; bottom:35px; transform:rotate(-7deg); }
  .hero-photo .mini.two { right:-45px; top:45px; transform:rotate(7deg); }
  section { padding:60px 5%; text-align:center; }
  section h2 { font-size:34px; color:maroon; }
  section h2 span { color:darkgoldenrod; }
  section .small { color:dimgray; margin:8px 0 38px; font-style:italic; }
  .cards { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; }
  .card {
    background:white; width:330px; max-width:100%; border-radius:18px;
    border:1px solid burlywood; padding:32px 26px; transition:0.3s;
  }
  .card:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .card .icon { font-size:30px; color:darkgoldenrod; margin-bottom:14px; }
  .card h3 { color:maroon; margin-bottom:10px; font-size:21px; }
  .card p { color:dimgray; line-height:1.8; font-size:15px; }
  .story { background:antiquewhite; }
  .story p {
    max-width:720px; margin:0 auto 18px; line-height:2; color:dimgray; font-size:16px;
  }
  .story .quote { color:maroon; font-size:22px; font-style:italic; margin-top:28px; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .hero { gap:55px; padding-top:45px; }
    .hero-text { text-align:center; }
    .hero-text h1 { font-size:35px; }
    .hero-photo .main { width:285px; height:405px; }
    .hero-photo .mini.one { left:-25px; }
    .hero-photo .mini.two { right:-20px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="hero">
  <div class="hero-text">
    <img class="logo-big" src="boutique_photos/logo.jpg" alt="ELORA Logo">
    <div class="welcome">ABOUT ELORA</div>
    <h1>Elegance in <span>Every Thread</span></h1>
    <p>ELORA is a designer boutique where your outfit is made only for you.
    Choose a design, pick your fabric, give your measurements online,
    and we stitch it with love and care.</p>
    <p>From beautiful sarees and lehengas to gowns, kurtis and custom designs,
    every piece at ELORA is made to make you feel special.</p>
    <a class="btn" href="collections.php">See Collection</a>
    <a class="btn light" href="tryon.php">Virtual Try-On</a>
  </div>

  <div class="hero-photo">
    <img class="main" src="boutique_photos/red_mirror_work_bridal_lehenga.jpg" alt="ELORA Lehenga">
    <img class="mini one" src="boutique_photos/peach_organza_saree.jpg" alt="ELORA Saree">
    <img class="mini two" src="boutique_photos/golden_gown.jpg" alt="ELORA Gown">
  </div>
</div>

<section>
  <h2>Why Choose <span>ELORA</span></h2>
  <p class="small">Made for you, stitched for you</p>
  <div class="cards">
    <?php foreach ($features as $feature) { ?>
      <div class="card">
        <div class="icon">✦</div>
        <h3><?php echo $feature[0]; ?></h3>
        <p><?php echo $feature[1]; ?></p>
      </div>
    <?php } ?>
  </div>
</section>

<section class="story">
  <h2>Our <span>Story</span></h2>
  <p class="small">Discover • Design • Shop</p>
  <p>ELORA started with a simple dream — every woman should get an outfit
  that fits her perfectly and matches her own style. No fixed sizes,
  no compromise. Just your design, your measurements, and our stitching.</p>
  <p>Today, with online measurements, virtual try-on and order tracking,
  ELORA brings the boutique experience to your home, wherever you are.</p>
  <p class="quote">"Your design. Your measurements. Stitched for you."</p>
</section>

<?php include "footer.php"; ?>

</body>
</html>