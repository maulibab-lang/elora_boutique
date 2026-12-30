<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
$whatsappNumber = ""; /* Add your WhatsApp number here, for example 919999999999 */

/* Take all designs from the folder automatically */
$photos = glob("boutique_photos/*.jpg");
sort($photos);

$products = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;
    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));

    if (strpos($file, "fabric") !== false) {
        $category = "Fabric"; $price = 450; $fabric = "Boutique Fabric";
    } elseif (strpos($file, "blouse") !== false) {
        $category = "Blouse"; $price = 800; $fabric = "Silk Blend";
    } elseif (strpos($file, "saree") !== false) {
        $category = "Saree"; $price = 1800; $fabric = "Soft Silk";
    } elseif (strpos($file, "lehenga") !== false || strpos($file, "poshak") !== false) {
        $category = "Lehenga"; $price = 3200; $fabric = "Premium Velvet / Silk";
    } elseif (strpos($file, "gown") !== false || strpos($file, "dress") !== false) {
        $category = "Gown"; $price = 2500; $fabric = "Net and Satin";
    } else {
        $category = "Kurti / Set"; $price = 1500; $fabric = "Georgette / Cotton";
    }

    $products[] = [
        "name" => $name, "price" => $price, "fabric" => $fabric,
        "category" => $category, "image" => $file,
        "description" => "Beautiful " . strtolower($name) .
            " with elegant boutique finishing. Choose your size or give " .
            "your own measurements online, and we stitch it only for you."
    ];
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if (!isset($products[$id])) die("Product not found!");
$product = $products[$id];

/* Recently Viewed */
if (!isset($_SESSION["recent"])) $_SESSION["recent"] = [];
if (!in_array($id, $_SESSION["recent"])) array_unshift($_SESSION["recent"], $id);
$_SESSION["recent"] = array_slice($_SESSION["recent"], 0, 5);

/* Style Board / Wishlist */
if (!isset($_SESSION["style_board"])) $_SESSION["style_board"] = [];
if (isset($_GET["save"])) {
    if (!in_array($id, $_SESSION["style_board"])) $_SESSION["style_board"][] = $id;
}
$saved = in_array($id, $_SESSION["style_board"]);

/* Reviews */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["review_name"])) {
    $review = [
        "product" => $product["name"],
        "name" => $_POST["review_name"],
        "rating" => $_POST["rating"],
        "text" => $_POST["review_text"],
        "date" => date("d-m-Y")
    ];
    file_put_contents("reviews.txt", json_encode($review) . PHP_EOL, FILE_APPEND);
}
$reviews = [];
if (file_exists("reviews.txt")) {
    foreach (file("reviews.txt") as $line) {
        $r = json_decode($line, true);
        if ($r && $r["product"] == $product["name"]) $reviews[] = $r;
    }
}

/* Fabric list */
$fabricPhotos = glob("boutique_photos/*fabric*.jpg");
$fabrics = [];
foreach ($fabricPhotos as $fp) {
    $fabrics[] = ucwords(str_replace("_", " ", basename($fp, ".jpg")));
}
$colours = ["Maroon", "Pink", "Red", "Golden", "Green", "Blue", "Purple", "Cream", "Black", "Yellow"];
$neckStyles = ["Round Neck", "V Neck", "Sweetheart Neck", "Boat Neck", "High Neck", "Deep Back"];
$sleeveStyles = ["Sleeveless", "Short Sleeve", "Elbow Sleeve", "Full Sleeve", "Puff Sleeve", "Cape Sleeve"];
$workStyles = ["Plain", "Embroidery", "Mirror Work", "Sequin Work", "Lace Border", "Heavy Work"];

/* Compare */
$compareId = isset($_GET["compare"]) ? (int)$_GET["compare"] : -1;
$compareProduct = isset($products[$compareId]) ? $products[$compareId] : null;

/* Recommended */
$related = [];
foreach ($products as $i => $p) {
    if ($i != $id && $p["category"] == $product["category"]) {
        $related[] = ["id" => $i, "product" => $p];
    }
    if (count($related) == 4) break;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($product["name"]); ?> | ELORA</title>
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
  nav a:hover { color:maroon; }
  .flash { background:maroon; color:wheat; text-align:center; padding:9px; font-size:14px; letter-spacing:1px; }
  .back { max-width:1150px; margin:26px auto 0; padding:0 20px; }
  .back a { color:maroon; font-size:15px; }
  .container {
    max-width:1150px; margin:22px auto 50px; padding:20px;
    display:grid; grid-template-columns:1fr 1fr; gap:55px;
  }
  .product-image {
    background:white; padding:16px; border:1px solid burlywood;
    border-radius:18px; overflow:hidden; position:relative;
  }
  .product-image img {
    width:100%; height:560px; object-fit:cover;
    border-radius:12px; transition:transform 0.4s; display:block;
  }
  .product-image:hover img { transform:scale(1.08); }
  .cat {
    position:absolute; top:28px; left:28px; background:maroon; color:white;
    font-size:12px; padding:6px 16px; border-radius:15px; letter-spacing:1px;
  }
  .tag { color:darkgoldenrod; letter-spacing:3px; font-size:12px; }
  h1 { font-size:37px; color:maroon; margin:16px 0 8px; }
  .stars { color:darkgoldenrod; }
  .price { color:maroon; font-size:30px; margin:16px 0; font-weight:bold; }
  .price small { color:dimgray; font-size:14px; font-weight:normal; }
  .description { line-height:1.8; color:dimgray; margin-bottom:20px; }
  .info { padding:13px 0; border-bottom:1px dashed burlywood; }
  .info b { color:maroon; }
  label { display:block; margin:18px 0 9px; color:sienna; font-size:15px; }
  select, input[type="text"], textarea {
    padding:12px 15px; width:100%; border:1px solid burlywood;
    border-radius:12px; background:white; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  .row { display:flex; gap:14px; flex-wrap:wrap; }
  .row .field { flex:1; min-width:150px; }
  .colours { display:flex; gap:10px; flex-wrap:wrap; margin-top:6px; }
  .colours label {
    margin:0; background:white; border:1px solid burlywood; color:maroon;
    padding:8px 16px; border-radius:20px; cursor:pointer; font-size:14px;
  }
  button, .buy, .whatsapp, .tryon-btn {
    width:100%; padding:15px; margin-top:15px; cursor:pointer;
    font-size:15px; letter-spacing:1px; border-radius:30px;
    font-family:Georgia, serif; text-align:center; display:block; transition:0.3s;
  }
  .cart { background:maroon; color:white; border:none; }
  .cart:hover { background:darkgoldenrod; }
  .buy { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .buy:hover { background:maroon; color:white; }
  .tryon-btn { background:antiquewhite; color:maroon; border:1px dashed darkgoldenrod; }
  .tryon-btn:hover { background:maroon; color:white; }
  .whatsapp { background:seagreen; color:white; border:none; }
  .whatsapp:hover { background:darkgreen; }
  .small-links { display:flex; gap:18px; flex-wrap:wrap; margin-top:15px; }
  .small-links a { color:sienna; font-size:14px; font-style:italic; }
  .small-links a:hover { color:maroon; }
  .policy {
    background:antiquewhite; border:1px dashed darkgoldenrod;
    padding:20px; margin-top:26px; line-height:2; font-size:14px; border-radius:16px;
  }
  .policy b { color:maroon; }
  .section { max-width:1150px; margin:0 auto 55px; padding:0 20px; }
  .section h2 { color:maroon; text-align:center; margin-bottom:28px; font-size:29px; }
  .box { background:white; border:1px solid burlywood; border-radius:18px; padding:28px; }
  .grid { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; }
  .card {
    background:white; width:240px; border-radius:18px; overflow:hidden;
    border:1px solid burlywood; transition:0.3s;
  }
  .card:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .card img { width:100%; height:290px; object-fit:cover; display:block; }
  .card .body { padding:16px; }
  .card h3 { color:maroon; font-size:17px; margin-bottom:7px; }
  .card p { color:dimgray; font-size:15px; }
  .compare-grid { display:flex; gap:25px; flex-wrap:wrap; justify-content:center; }
  .review { border-bottom:1px dashed burlywood; padding:15px 0; }
  .review b { color:maroon; }
  .review .r-stars { color:darkgoldenrod; }
  .review p { color:dimgray; margin-top:6px; line-height:1.7; }
  .assistant { max-width:650px; margin:0 auto; }
  .chat {
    background:ivory; border:1px solid burlywood; border-radius:14px;
    padding:18px; min-height:110px; line-height:1.8; font-size:15px;
  }
  .chat b { color:maroon; }
  footer { background:maroon; color:ivory; text-align:center; padding:36px 20px; }
  footer img { width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid gold; }
  footer .flogo { font-size:24px; letter-spacing:6px; color:gold; margin-top:10px; }
  footer p { font-size:13px; margin-top:8px; color:wheat; }
  @media (max-width:800px) {
    header { flex-direction:column; gap:12px; }
    nav a { margin:0 7px; font-size:14px; }
    .container { grid-template-columns:1fr; gap:25px; }
    .product-image img { height:420px; }
    h1 { font-size:30px; }
  }
</style>
</head>
<body>

<header>
  <div class="brand">
    <img src="boutique_photos/logo.jpg" alt="ELORA Logo">
    <div class="logo"><?php echo $boutiqueName; ?></div>
  </div>
  <nav>
    <a href="index.php">Home</a>
    <a href="collections.php">Collections</a>
    <a href="tryon.php">Virtual Try-On</a>
    <a href="index.php#about">About Us</a>
    <a href="index.php#contact">Contact Us</a>
    <a href="login.php">Login</a>
  </nav>
</header>

<div class="flash">Flash Sale — First order 10% OFF, code FIRST10 | Ends in <span id="countdown">--:--:--</span></div>

<div class="back"><a href="collections.php">← Back to Collections</a></div>

<div class="container">
  <div class="product-image">
    <img src="boutique_photos/<?php echo htmlspecialchars($product["image"]); ?>"
         alt="<?php echo htmlspecialchars($product["name"]); ?>">
    <div class="cat"><?php echo $product["category"]; ?></div>
  </div>

  <div class="details">
    <div class="tag">ELORA DESIGNER COLLECTION</div>
    <h1><?php echo htmlspecialchars($product["name"]); ?></h1>
    <div class="stars">★★★★★ (<?php echo count($reviews); ?> reviews)</div>
    <div class="price">₹<?php echo number_format($product["price"]); ?>
      <small><?php echo ($product["category"] == "Fabric") ? "/ metre" : "stitching"; ?></small>
    </div>
    <p class="description"><?php echo htmlspecialchars($product["description"]); ?></p>

    <div class="info"><b>Fabric:</b> <?php echo htmlspecialchars($product["fabric"]); ?></div>
    <div class="info"><b>Category:</b> <?php echo htmlspecialchars($product["category"]); ?></div>
    <div class="info"><b>Expected Delivery:</b> <?php echo date("d-m-Y", strtotime("+10 days")); ?></div>
    <div class="info"><b>Loyalty Points:</b> Earn <?php echo floor($product["price"] / 100); ?> points on this order</div>

    <form action="add_to_cart.php" method="POST">
      <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product["name"]); ?>">
      <input type="hidden" name="price" value="<?php echo $product["price"]; ?>">

      <label><b>Select Your Size</b></label>
      <select name="size" required>
        <option value="">Choose Size</option>
        <option>Small (S)</option><option>Medium (M)</option>
        <option>Large (L)</option><option>Extra Large (XL)</option>
        <option>XXL</option><option>Custom Measurement</option>
      </select>

      <label><b>Custom Dress Designer</b></label>
      <div class="row">
        <div class="field">
          <select name="neck">
            <?php foreach ($neckStyles as $neck) echo "<option>$neck</option>"; ?>
          </select>
        </div>
        <div class="field">
          <select name="sleeve">
            <?php foreach ($sleeveStyles as $sleeve) echo "<option>$sleeve</option>"; ?>
          </select>
        </div>
        <div class="field">
          <select name="work">
            <?php foreach ($workStyles as $work) echo "<option>$work</option>"; ?>
          </select>
        </div>
      </div>

      <label><b>Fabric & Colour Library</b></label>
      <select name="fabric">
        <option>My Own Fabric</option>
        <?php foreach ($fabrics as $fabric) echo "<option>$fabric</option>"; ?>
      </select>
      <div class="colours">
        <?php foreach ($colours as $colour) { ?>
          <label><input type="radio" name="colour" value="<?php echo $colour; ?>"> <?php echo $colour; ?></label>
        <?php } ?>
      </div>

      <label><b>Delivery Option</b></label>
      <select name="delivery">
        <option>Home Delivery</option>
        <option>Store Pickup</option>
      </select>

      <button class="cart" type="submit">ADD TO CART</button>
    </form>

    <a class="buy" href="order.php?design=<?php echo urlencode($product["name"]); ?>">BUY NOW</a>
    <a class="tryon-btn" href="tryon.php?design=<?php echo urlencode($product["image"]); ?>">Virtual Try-On</a>

    <?php if ($whatsappNumber != "") { ?>
      <a class="whatsapp" target="_blank"
         href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode("Hello ELORA, I want to order " . $product["name"]); ?>">
        Order on WhatsApp
      </a>
    <?php } ?>

    <div class="small-links">
      <a href="product_details.php?id=<?php echo $id; ?>&save=1">
        <?php echo $saved ? "♥ Saved in Style Board" : "♡ Save to Style Board"; ?>
      </a>
      <a href="order.php?design=<?php echo urlencode($product["name"]); ?>">Give measurements online →</a>
      <a href="#" onclick="window.print(); return false;">Download Invoice</a>
    </div>

    <div class="policy">
      <b>Delivery Information</b>
      <p>Delivery available across India. Store pickup also available.</p>
      <b>Return Policy</b>
      <p>15 Days Return Policy as per ELORA terms.</p>
      <b>Gift Cards</b>
      <p>Gift cards available — ask us on WhatsApp or at the store.</p>
      <b>Quality Promise</b>
      <p>Premium fabrics and carefully selected designs.</p>
    </div>
  </div>
</div>

<div class="section">
  <h2>Compare Products</h2>
  <div class="box">
    <form method="get">
      <input type="hidden" name="id" value="<?php echo $id; ?>">
      <label><b>Compare with</b></label>
      <select name="compare" onchange="this.form.submit()">
        <option value="">Choose another design</option>
        <?php foreach ($products as $i => $p) { if ($i != $id) { ?>
          <option value="<?php echo $i; ?>" <?php if ($i == $compareId) echo "selected"; ?>>
            <?php echo htmlspecialchars($p["name"]); ?>
          </option>
        <?php } } ?>
      </select>
    </form>
    <?php if ($compareProduct) { ?>
      <br>
      <div class="compare-grid">
        <div class="card">
          <img src="boutique_photos/<?php echo htmlspecialchars($product["image"]); ?>" alt="">
          <div class="body">
            <h3><?php echo htmlspecialchars($product["name"]); ?></h3>
            <p>₹<?php echo number_format($product["price"]); ?><br>
               <?php echo $product["fabric"]; ?><br><?php echo $product["category"]; ?></p>
          </div>
        </div>
        <div class="card">
          <img src="boutique_photos/<?php echo htmlspecialchars($compareProduct["image"]); ?>" alt="">
          <div class="body">
            <h3><?php echo htmlspecialchars($compareProduct["name"]); ?></h3>
            <p>₹<?php echo number_format($compareProduct["price"]); ?><br>
               <?php echo $compareProduct["fabric"]; ?><br><?php echo $compareProduct["category"]; ?></p>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Rating & Reviews</h2>
  <div class="box">
    <?php if (count($reviews) == 0) { ?>
      <p style="color:dimgray;">No reviews yet. Be the first to write a review.</p>
    <?php } ?>
    <?php foreach ($reviews as $r) { ?>
      <div class="review">
        <b><?php echo htmlspecialchars($r["name"]); ?></b>
        <span class="r-stars"><?php echo str_repeat("★", (int)$r["rating"]); ?></span>
        <small>(<?php echo $r["date"]; ?>)</small>
        <p><?php echo htmlspecialchars($r["text"]); ?></p>
      </div>
    <?php } ?>
    <form method="post">
      <label><b>Your Name</b></label>
      <input type="text" name="review_name" required>
      <label><b>Rating</b></label>
      <select name="rating">
        <option value="5">★★★★★</option><option value="4">★★★★</option>
        <option value="3">★★★</option><option value="2">★★</option>
        <option value="1">★</option>
      </select>
      <label><b>Your Review</b></label>
      <textarea name="review_text" required></textarea>
      <button class="cart" type="submit">Submit Review</button>
    </form>
  </div>
</div>

<?php if (count($related) > 0) { ?>
<div class="section">
  <h2>Recommended For You</h2>
  <div class="grid">
    <?php foreach ($related as $item) { ?>
      <a class="card" href="product_details.php?id=<?php echo $item["id"]; ?>">
        <img src="boutique_photos/<?php echo htmlspecialchars($item["product"]["image"]); ?>" alt="">
        <div class="body">
          <h3><?php echo htmlspecialchars($item["product"]["name"]); ?></h3>
          <p>₹<?php echo number_format($item["product"]["price"]); ?></p>
        </div>
      </a>
    <?php } ?>
  </div>
</div>
<?php } ?>

<?php if (count($_SESSION["recent"]) > 1) { ?>
<div class="section">
  <h2>Recently Viewed</h2>
  <div class="grid">
    <?php foreach ($_SESSION["recent"] as $rid) { if ($rid != $id && isset($products[$rid])) { ?>
      <a class="card" href="product_details.php?id=<?php echo $rid; ?>">
        <img src="boutique_photos/<?php echo htmlspecialchars($products[$rid]["image"]); ?>" alt="">
        <div class="body">
          <h3><?php echo htmlspecialchars($products[$rid]["name"]); ?></h3>
          <p>₹<?php echo number_format($products[$rid]["price"]); ?></p>
        </div>
      </a>
    <?php } } ?>
  </div>
</div>
<?php } ?>

<div class="section">
  <h2>ELORA Fashion Assistant</h2>
  <div class="box assistant">
    <div class="chat" id="chat">
      <b>ELORA:</b> Hello! Ask me anything about size, fabric, price or your order.
    </div>
    <label><b>Your Question</b></label>
    <input type="text" id="question" placeholder="For example: What is the price?">
    <button class="cart" onclick="askElora()">Ask ELORA</button>
  </div>
</div>

<footer>
  <img src="boutique_photos/logo.jpg" alt="ELORA Logo">
  <div class="flogo"><?php echo $boutiqueName; ?></div>
  <p><?php echo $tagline; ?></p>
  <p>© <?php echo date("Y"); ?> <?php echo $boutiqueName; ?> Designer Boutique</p>
</footer>

<script>
function askElora() {
  var q = document.getElementById("question").value.toLowerCase();
  var chat = document.getElementById("chat");
  var answer = "I am the ELORA Fashion Assistant. Ask me about size, fabric, price or delivery, and I will help you.";
  if (q.indexOf("price") !== -1 || q.indexOf("cost") !== -1)
    answer = "The price of this design is ₹<?php echo number_format($product["price"]); ?>. On your first order, you get 10% OFF with code FIRST10.";
  else if (q.indexOf("size") !== -1 || q.indexOf("measurement") !== -1)
    answer = "Sizes are available from S to XXL. For custom measurements, click Buy Now and give your measurements online.";
  else if (q.indexOf("fabric") !== -1 || q.indexOf("cloth") !== -1)
    answer = "This design uses <?php echo $product["fabric"]; ?>. You can choose boutique fabric or give your own fabric.";
  else if (q.indexOf("delivery") !== -1 || q.indexOf("when") !== -1)
    answer = "Expected delivery is <?php echo date("d-m-Y", strtotime("+10 days")); ?>. Store pickup is also available.";
  else if (q.indexOf("return") !== -1)
    answer = "We have a 15 Days Return Policy as per ELORA terms.";
  else if (q.indexOf("order") !== -1)
    answer = "To order, click Buy Now, or message us on WhatsApp.";
  chat.innerHTML += "<br><b>You:</b> " + document.getElementById("question").value;
  chat.innerHTML += "<br><b>ELORA:</b> " + answer;
  document.getElementById("question").value = "";
}

function updateCountdown() {
  var now = new Date();
  var end = new Date();
  end.setHours(23, 59, 59, 999);
  var diff = end - now;
  var h = Math.floor(diff / 3600000);
  var m = Math.floor(diff % 3600000 / 60000);
  var s = Math.floor(diff % 60000 / 1000);
  document.getElementById("countdown").innerHTML =
    (h < 10 ? "0" : "") + h + ":" + (m < 10 ? "0" : "") + m + ":" + (s < 10 ? "0" : "") + s;
}
setInterval(updateCountdown, 1000);
updateCountdown();
</script>

</body>
</html>