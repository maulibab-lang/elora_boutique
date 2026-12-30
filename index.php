<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$collections = [
    ["Designer Sarees", "Traditional Beauty & Modern Elegance", "boutique_photos/peach_organza_saree.jpg"],
    ["Lehengas", "Perfect Outfits for Special Occasions", "boutique_photos/red_mirror_work_bridal_lehenga.jpg"],
    ["Western Wear", "Modern Fashion for Every Day", "boutique_photos/blue_gown.jpg"],
    ["Custom Designs", "Design Your Own Dream Outfit", "boutique_photos/printed_fabrics.jpg"]
];

$features = [
    ["Virtual Try-On", "tryon.php"],
    ["Custom Designer Studio", "collections.php"],
    ["Smart Size & Measurement Guide", "order.php"],
    ["Live Order Tracking", "tracking.php"],
    ["ELORA Fashion Assistant", "product_details.php?id=0"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Designer Boutique</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:Georgia, serif; background:ivory; color:darkslategray; }
  a { text-decoration:none; color:inherit; }
  header {
    display:flex; justify-content:space-between; align-items:center;
    padding:12px 5%; background:ivory; border-bottom:2px solid darkgoldenrod;
    position:sticky; top:0; z-index:10;
  }
  .brand { display:flex; align-items:center; gap:12px; }
  .brand img { width:46px; height:46px; border-radius:50%; object-fit:cover; border:2px solid darkgoldenrod; }
  .logo { font-size:24px; letter-spacing:6px; color:maroon; font-weight:bold; }
  nav a { margin:0 14px; font-size:15px; }
  nav a:hover, nav a.active { color:maroon; font-weight:bold; }
  .offer { background:maroon; color:wheat; text-align:center; padding:8px; font-size:13px; letter-spacing:1px; }
  .hero {
    display:flex; align-items:center; justify-content:center; gap:70px;
    padding:65px 6% 75px; flex-wrap:wrap;
    background:linear-gradient(to bottom, antiquewhite, ivory);
  }
  .hero-text { max-width:480px; text-align:left; }
  .hero-text img.logo-big {
    width:92px; height:92px; border-radius:50%; object-fit:cover;
    border:3px solid darkgoldenrod; margin-bottom:18px;
  }
  .welcome { letter-spacing:4px; font-size:12px; color:sienna; }
  .hero-text h1 { font-size:48px; color:maroon; line-height:1.2; margin:12px 0; }
  .hero-text h1 span { color:darkgoldenrod; }
  .hero-text p { color:dimgray; line-height:1.8; margin-bottom:26px; }
  .btn {
    display:inline-block; background:maroon; color:white;
    padding:13px 36px; border-radius:30px; margin-right:12px; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:maroon; color:white; }
  .steps { display:flex; gap:14px; margin-top:34px; flex-wrap:wrap; }
  .step {
    background:white; border:1px dashed darkgoldenrod; border-radius:14px;
    padding:14px 18px; text-align:center; font-size:13px; color:maroon; min-width:130px;
  }
  .step b { display:block; font-size:18px; color:darkgoldenrod; margin-bottom:4px; }
  .hero-photo { position:relative; }
  .hero-photo .main {
    width:340px; height:470px; object-fit:cover;
    border-radius:170px 170px 18px 18px; border:4px solid white;
    outline:2px dashed darkgoldenrod; outline-offset:10px;
  }
  .hero-photo .mini {
    position:absolute; width:110px; height:140px; object-fit:cover;
    border:4px solid white; border-radius:14px; box-shadow:0 10px 22px lightgray;
  }
  .hero-photo .mini.one { left:-55px; bottom:35px; transform:rotate(-7deg); }
  .hero-photo .mini.two { right:-45px; top:45px; transform:rotate(7deg); }
  .badge {
    position:absolute; right:-20px; bottom:22px; background:darkgoldenrod;
    color:white; font-size:13px; padding:9px 18px; border-radius:20px;
  }
  section { padding:60px 5%; text-align:center; }
  section h2 { font-size:34px; color:maroon; }
  section .small { color:dimgray; margin:8px 0 38px; font-style:italic; }
  .cards { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; }
  .card {
    background:white; width:265px; border-radius:18px; overflow:hidden;
    border:1px solid burlywood; transition:0.3s; text-align:left; display:block;
  }
  .card:hover { transform:translateY(-8px); box-shadow:0 12px 25px lightgray; }
  .card img { width:100%; height:300px; object-fit:cover; display:block; }
  .card .body { padding:20px; }
  .card h3 { color:maroon; margin-bottom:7px; font-size:21px; }
  .card p { color:dimgray; font-size:14px; line-height:1.6; }
  .experience { background:antiquewhite; }
  .features { display:flex; gap:16px; flex-wrap:wrap; justify-content:center; }
  .feature {
    background:white; border:1px solid burlywood; border-radius:30px;
    padding:13px 26px; font-size:15px; color:maroon; transition:0.3s;
  }
  .feature:hover { background:maroon; color:white; }
  .tryon-part { background:antiquewhite; }
  .tryon-wrap {
    display:flex; gap:40px; justify-content:center; align-items:center; flex-wrap:wrap;
  }
  .tryon-wrap img {
    width:260px; height:350px; object-fit:cover;
    border-radius:170px 170px 18px 18px; border:4px solid white;
    outline:2px dashed darkgoldenrod; outline-offset:8px;
  }
  .tryon-steps { max-width:420px; text-align:left; }
  .tryon-step {
    background:white; border:1px dashed darkgoldenrod; border-radius:14px;
    padding:15px 20px; margin-bottom:14px; color:maroon;
  }
  .tryon-step b { color:darkgoldenrod; margin-right:8px; }
  .about p { max-width:650px; margin:0 auto; line-height:1.9; color:dimgray; }
  @media (max-width:800px) {
    header { flex-direction:column; gap:12px; }
    nav a { margin:0 7px; font-size:14px; }
    .hero { gap:55px; padding-top:45px; }
    .hero-text { text-align:center; }
    .steps { justify-content:center; }
    .hero-text h1 { font-size:36px; }
    .hero-photo .main { width:290px; height:410px; }
    .hero-photo .mini.one { left:-25px; }
    .hero-photo .mini.two { right:-20px; }
    .card { width:100%; max-width:340px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="offer">First order 10% OFF — code FIRST10</div>

<div class="hero">
  <div class="hero-text">
    <img class="logo-big" src="boutique_photos/logo.jpg" alt="ELORA Logo">
    <div class="welcome">WELCOME TO ELORA</div>
    <h1>Your design. Your <span>measurements</span>. Stitched for you.</h1>
    <p>Choose a design, pick boutique fabric or give your own,
    customize neck, sleeve and work, give measurements online —
    and track where your order has reached, from cutting to delivery.</p>
    <a class="btn" href="collections.php">See Collection</a>
    <a class="btn light" href="tryon.php">Virtual Try-On</a>

    <div class="steps">
      <div class="step"><b>1</b>Choose design + fabric</div>
      <div class="step"><b>2</b>Give measurements online</div>
      <div class="step"><b>3</b>Track till delivery</div>
    </div>
  </div>

  <div class="hero-photo">
    <img class="main" src="boutique_photos/purple_velvet_bridal_lehenga.jpg" alt="Bridal Lehenga">
    <img class="mini one" src="boutique_photos/pink_butterfly_saree.jpg" alt="Saree">
    <img class="mini two" src="boutique_photos/golden_gown.jpg" alt="Gown">
    <a class="badge" href="collections.php">Open Collection →</a>
  </div>
</div>

<section id="collections">
  <h2>Collections</h2>
  <p class="small">Explore Our Exclusive Fashion Collections</p>
  <div class="cards">
    <?php foreach ($collections as $item) { ?>
      <a class="card" href="collections.php">
        <img src="<?php echo $item[2]; ?>" alt="<?php echo $item[0]; ?>">
        <div class="body">
          <h3><?php echo $item[0]; ?></h3>
          <p><?php echo $item[1]; ?></p>
        </div>
      </a>
    <?php } ?>
  </div>
</section>

<section class="experience" id="features">
  <h2>Experience <?php echo $boutiqueName; ?></h2>
  <p class="small"></p>
  <div class="features">
    <?php foreach ($features as $feature) { ?>
      <a class="feature" href="<?php echo $feature[1]; ?>">✦ <?php echo $feature[0]; ?></a>
    <?php } ?>
  </div>
</section>

<section class="tryon-part" id="tryon">
  <h2>Virtual <span style="color:darkgoldenrod;">Try-On</span></h2>
  <p class="small">Choose a design, upload your photo, and see the dress on you</p>
  <div class="tryon-wrap">
    <img src="boutique_photos/purple_velvet_bridal_lehenga.jpg" alt="Virtual Try-On">
    <div class="tryon-steps">
      <div class="tryon-step"><b>1</b>Choose a design</div>
      <div class="tryon-step"><b>2</b>Upload your photo</div>
      <div class="tryon-step"><b>3</b>See the dress on your photo</div>
      <a class="btn" href="tryon.php">Try It On →</a>
    </div>
  </div>
</section>

<section class="about" id="about">
  <h2>About <?php echo $boutiqueName; ?></h2>
  <p class="small"></p>
  <p>Where Elegance Meets Your Personal Style.
  Discover, Design and Shop Your Favourite Fashion.</p>
</section>

<?php include "footer.php"; ?>

</body>
</html>