<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
$whatsappNumber = "917567731121";

/* All designs and fabrics from the folder */
$photos = glob("boutique_photos/*.jpg");
sort($photos);

$products = [];
$fabrics = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;
    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));

    if (strpos($file, "fabric") !== false) {
        $category = "Fabric"; $price = 450;
        $fabrics[] = $name;
    } elseif (strpos($file, "blouse") !== false) {
        $category = "Blouse"; $price = 800;
    } elseif (strpos($file, "saree") !== false) {
        $category = "Saree"; $price = 1800;
    } elseif (strpos($file, "lehenga") !== false || strpos($file, "poshak") !== false) {
        $category = "Lehenga"; $price = 3200;
    } elseif (strpos($file, "gown") !== false || strpos($file, "dress") !== false) {
        $category = "Gown"; $price = 2500;
    } else {
        $category = "Kurti / Set"; $price = 1500;
    }

    $products[] = [
        "name" => $name,
        "category" => $category,
        "price" => $price,
        "old" => round($price * 1.3),
        "image" => $file
    ];
}

$id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
if (!isset($products[$id])) $id = 0;
$product = $products[$id];

/* Save a review */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_review"])) {
    $review = [
        "design" => $product["name"],
        "name" => trim($_POST["review_name"]),
        "rating" => (int)$_POST["rating"],
        "review" => trim($_POST["review_text"]),
        "date" => date("d-m-Y")
    ];
    file_put_contents("reviews.txt", json_encode($review) . PHP_EOL, FILE_APPEND);
    header("Location: product_details.php?id=" . $id . "&reviewed=1");
    exit;
}

/* Read reviews for this design */
$reviews = [];
$totalRating = 0;
if (file_exists("reviews.txt")) {
    foreach (file("reviews.txt") as $line) {
        $r = json_decode($line, true);
        if ($r && isset($r["design"]) && $r["design"] == $product["name"]) {
            $reviews[] = $r;
            $totalRating += (int)$r["rating"];
        }
    }
}
$reviews = array_reverse($reviews);
$averageRating = count($reviews) > 0 ? round($totalRating / count($reviews), 1) : 0;

/* Recently viewed */
if (!isset($_SESSION["recently_viewed"])) $_SESSION["recently_viewed"] = [];
$_SESSION["recently_viewed"] = array_values(array_diff($_SESSION["recently_viewed"], [$id]));
array_unshift($_SESSION["recently_viewed"], $id);
$_SESSION["recently_viewed"] = array_slice($_SESSION["recently_viewed"], 0, 6);

/* Compare design */
$compareId = isset($_GET["compare"]) ? (int)$_GET["compare"] : -1;
$compareProduct = isset($products[$compareId]) ? $products[$compareId] : null;

$loyaltyPoints = floor($product["price"] / 100);
$expectedDelivery = date("d-m-Y", strtotime("+10 days"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | <?php echo htmlspecialchars($product["name"]); ?></title>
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
  nav a { margin:0 12px; font-size:15px; }
  nav a:hover, nav a.active { color:maroon; font-weight:bold; }
  .offer { background:maroon; color:wheat; text-align:center; padding:9px; font-size:14px; letter-spacing:1px; }
  .wrap {
    display:flex; gap:45px; justify-content:center; align-items:flex-start;
    padding:50px 5% 35px; flex-wrap:wrap;
  }
  .photo-box { position:relative; }
  .photo-box img.main {
    width:420px; max-width:100%; height:560px; object-fit:cover;
    border-radius:24px; border:4px solid white;
    outline:2px dashed darkgoldenrod; outline-offset:8px;
  }
  .photo-box .cat {
    position:absolute; top:16px; left:16px; background:maroon; color:white;
    padding:7px 18px; border-radius:18px; font-size:13px; letter-spacing:1px;
  }
  .photo-box .heart {
    position:absolute; top:14px; right:16px; width:42px; height:42px;
    border-radius:50%; background:white; color:maroon; font-size:20px;
    display:flex; align-items:center; justify-content:center;
    box-shadow:0 8px 20px lightgray;
  }
  .info { width:560px; max-width:100%; }
  .info .small-cat { color:sienna; letter-spacing:3px; font-size:12px; }
  .info h1 { color:maroon; font-size:40px; line-height:1.25; margin:12px 0; }
  .stars { color:darkgoldenrod; font-size:17px; margin-bottom:14px; }
  .stars span { color:dimgray; font-size:14px; }
  .price { font-size:30px; color:maroon; font-weight:bold; }
  .old-price { color:dimgray; text-decoration:line-through; font-size:18px; margin-left:12px; }
  .price-note { color:dimgray; font-style:italic; margin:8px 0 20px; }
  .points {
    background:antiquewhite; border:1px dashed darkgoldenrod; color:maroon;
    border-radius:14px; padding:14px 18px; margin-bottom:24px; line-height:1.8;
  }
  label { display:block; font-size:14px; color:sienna; margin:15px 0 7px; }
  select, input[type="text"], textarea {
    width:100%; padding:13px 16px; border:1px solid burlywood;
    border-radius:12px; background:white; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  select:focus, input:focus, textarea:focus { border-color:darkgoldenrod; }
  textarea { resize:vertical; min-height:85px; }
  .two { display:flex; gap:16px; flex-wrap:wrap; }
  .two > div { flex:1; min-width:220px; }
  .choices { display:flex; gap:11px; flex-wrap:wrap; margin-top:6px; }
  .choices label {
    margin:0; background:white; border:1px solid burlywood; color:maroon;
    padding:11px 18px; border-radius:25px; cursor:pointer; font-size:14px;
  }
  .buttons { display:flex; gap:13px; flex-wrap:wrap; margin-top:28px; }
  .btn {
    flex:1; min-width:160px; text-align:center; background:maroon; color:white;
    padding:15px 20px; border-radius:30px; font-size:15px;
    border:none; font-family:Georgia, serif; cursor:pointer; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:antiquewhite; }
  .btn.whatsapp { background:seagreen; }
  .btn.whatsapp:hover { background:darkgreen; }
  section { padding:45px 5%; text-align:center; }
  section.alt { background:antiquewhite; }
  section h2 { font-size:32px; color:maroon; }
  section h2 span { color:darkgoldenrod; }
  section .small { color:dimgray; margin:8px 0 34px; font-style:italic; }
  .grid { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; }
  .card {
    background:white; width:245px; border-radius:18px; overflow:hidden;
    border:1px solid burlywood; transition:0.3s; text-align:left;
  }
  .card:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .card img { width:100%; height:300px; object-fit:cover; display:block; }
  .card .body { padding:17px; }
  .card h3 { color:maroon; font-size:17px; margin-bottom:7px; }
  .card .card-price { color:maroon; font-size:16px; }
  .box {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:32px; max-width:820px; margin:0 auto; text-align:left;
    box-shadow:0 12px 28px lightgray;
  }
  .review { border-bottom:1px dashed burlywood; padding:18px 0; }
  .review:last-child { border-bottom:none; }
  .review h3 { color:maroon; margin-bottom:6px; }
  .review p { color:dimgray; line-height:1.8; }
  .notice {
    background:honeydew; border:1px solid darkseagreen; color:darkgreen;
    border-radius:14px; padding:15px; text-align:center; margin-bottom:22px;
  }
  .compare-table { width:100%; border-collapse:collapse; }
  .compare-table th, .compare-table td {
    border:1px solid burlywood; padding:14px; text-align:center;
  }
  .compare-table th { background:antiquewhite; color:maroon; }
  .compare-table img { width:130px; height:165px; object-fit:cover; border-radius:14px; }
  .assistant input { margin-bottom:12px; }
  .assistant .answer {
    background:antiquewhite; border-radius:14px; padding:16px;
    color:maroon; line-height:1.8; margin-top:16px;
  }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .info h1 { font-size:31px; }
    .photo-box img.main { height:450px; }
    .card { width:100%; max-width:330px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="offer">Festival Offer — First order 10% OFF, code FIRST10</div>

<div class="wrap">
  <div class="photo-box">
    <img class="main" src="boutique_photos/<?php echo htmlspecialchars($product["image"]); ?>"
         alt="<?php echo htmlspecialchars($product["name"]); ?>">
    <div class="cat"><?php echo htmlspecialchars($product["category"]); ?></div>
    <a class="heart" href="wishlist.php?add=<?php echo urlencode($product["image"]); ?>" title="Add to Wishlist">♥</a>
  </div>

  <div class="info">
    <div class="small-cat"><?php echo strtoupper(htmlspecialchars($product["category"])); ?> COLLECTION</div>
    <h1><?php echo htmlspecialchars($product["name"]); ?></h1>

    <div class="stars">
      <?php echo str_repeat("★", max(1, round($averageRating))); ?>
      <span>
        <?php if (count($reviews) > 0) { ?>
          <?php echo $averageRating; ?> (<?php echo count($reviews); ?> reviews)
        <?php } else { ?>
          No reviews yet
        <?php } ?>
      </span>
    </div>

    <div>
      <span class="price">₹<?php echo number_format($product["price"]); ?></span>
      <span class="old-price">₹<?php echo number_format($product["old"]); ?></span>
    </div>
    <p class="price-note">
      <?php echo ($product["category"] == "Fabric") ? "Price per metre" : "Stitching price"; ?>
      • Expected delivery: <?php echo $expectedDelivery; ?>
    </p>

    <div class="points">
      ✦ Earn <b><?php echo $loyaltyPoints; ?> loyalty points</b> on this order<br>
      ✦ 15 Days Return Policy • Perfect fitting with your measurements
    </div>

    <form method="post" action="add_to_cart.php">
      <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($product["name"]); ?>">
      <input type="hidden" name="price" value="<?php echo $product["price"]; ?>">

      <div class="two">
        <div>
          <label>Size</label>
          <select name="size">
            <option>Custom Measurement</option>
            <option>S</option>
            <option>M</option>
            <option>L</option>
            <option>XL</option>
            <option>XXL</option>
          </select>
        </div>
        <div>
          <label>Fabric</label>
          <select name="fabric">
            <option>Boutique Fabric</option>
            <option>My Own Fabric</option>
            <?php foreach ($fabrics as $fabric) { ?>
              <option><?php echo htmlspecialchars($fabric); ?></option>
            <?php } ?>
          </select>
        </div>
      </div>

      <div class="two">
        <div>
          <label>Neck Style</label>
          <select name="neck">
            <option>Round Neck</option>
            <option>V Neck</option>
            <option>Boat Neck</option>
            <option>Square Neck</option>
            <option>High Neck</option>
            <option>Deep Back</option>
          </select>
        </div>
        <div>
          <label>Sleeve Style</label>
          <select name="sleeve">
            <option>Half Sleeve</option>
            <option>Full Sleeve</option>
            <option>Sleeveless</option>
            <option>Puff Sleeve</option>
            <option>Cape Sleeve</option>
          </select>
        </div>
      </div>

      <div class="two">
        <div>
          <label>Work</label>
          <select name="work">
            <option>Simple</option>
            <option>Embroidery</option>
            <option>Zari Work</option>
            <option>Mirror Work</option>
            <option>Sequin Work</option>
            <option>Lace Work</option>
          </select>
        </div>
        <div>
          <label>Colour</label>
          <select name="colour">
            <option>Same as Photo</option>
            <option>Red</option>
            <option>Maroon</option>
            <option>Pink</option>
            <option>Green</option>
            <option>Blue</option>
            <option>Yellow</option>
            <option>Cream</option>
          </select>
        </div>
      </div>

      <label>Delivery</label>
      <div class="choices">
        <label><input type="radio" name="delivery" value="Home Delivery" checked> Home Delivery</label>
        <label><input type="radio" name="delivery" value="Store Pickup"> Store Pickup</label>
      </div>

      <div class="buttons">
        <button class="btn" type="submit">Add to Cart</button>
        <a class="btn light" href="order.php?design=<?php echo urlencode($product["name"]); ?>">Buy Now</a>
      </div>
      <div class="buttons">
        <a class="btn light" href="tryon.php?design=<?php echo urlencode($product["image"]); ?>">Virtual Try-On</a>
        <a class="btn light" href="wishlist.php?add=<?php echo urlencode($product["image"]); ?>">Add to Wishlist</a>
      </div>
      <?php if ($whatsappNumber != "") { ?>
        <div class="buttons">
          <a class="btn whatsapp" target="_blank"
             href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode("Hello ELORA, I want to order " . $product["name"]); ?>">
            Order on WhatsApp
          </a>
        </div>
      <?php } ?>
    </form>
  </div>
</div>

<section class="alt">
  <h2>Compare <span>Designs</span></h2>
  <p class="small">Compare this design with another design</p>
  <div class="box">
    <form method="get">
      <input type="hidden" name="id" value="<?php echo $id; ?>">
      <label>Choose a design to compare</label>
      <select name="compare" onchange="this.form.submit()">
        <option value="">Select design</option>
        <?php foreach ($products as $i => $p) { ?>
          <?php if ($i == $id) continue; ?>
          <option value="<?php echo $i; ?>" <?php if ($i == $compareId) echo "selected"; ?>>
            <?php echo htmlspecialchars($p["name"]); ?> — ₹<?php echo number_format($p["price"]); ?>
          </option>
        <?php } ?>
      </select>
    </form>

    <?php if ($compareProduct) { ?>
      <table class="compare-table" style="margin-top:26px;">
        <tr>
          <th></th>
          <th><?php echo htmlspecialchars($product["name"]); ?></th>
          <th><?php echo htmlspecialchars($compareProduct["name"]); ?></th>
        </tr>
        <tr>
          <td><b>Photo</b></td>
          <td><img src="boutique_photos/<?php echo htmlspecialchars($product["image"]); ?>" alt=""></td>
          <td><img src="boutique_photos/<?php echo htmlspecialchars($compareProduct["image"]); ?>" alt=""></td>
        </tr>
        <tr>
          <td><b>Category</b></td>
          <td><?php echo htmlspecialchars($product["category"]); ?></td>
          <td><?php echo htmlspecialchars($compareProduct["category"]); ?></td>
        </tr>
        <tr>
          <td><b>Price</b></td>
          <td>₹<?php echo number_format($product["price"]); ?></td>
          <td>₹<?php echo number_format($compareProduct["price"]); ?></td>
        </tr>
      </table>
    <?php } ?>
  </div>
</section>

<section>
  <h2>Rating & <span>Reviews</span></h2>
  <p class="small">What our customers say</p>
  <div class="box">
    <?php if (isset($_GET["reviewed"])) { ?>
      <div class="notice">Thank you! Your review has been saved.</div>
    <?php } ?>

    <?php if (count($reviews) == 0) { ?>
      <p style="color:dimgray; font-style:italic;">No reviews yet. Be the first to review this design.</p>
    <?php } ?>

    <?php foreach ($reviews as $r) { ?>
      <div class="review">
        <h3><?php echo htmlspecialchars($r["name"]); ?>
          <span style="color:darkgoldenrod;"><?php echo str_repeat("★", (int)$r["rating"]); ?></span>
        </h3>
        <p><?php echo htmlspecialchars($r["review"]); ?></p>
        <p style="font-size:13px;"><?php echo htmlspecialchars($r["date"]); ?></p>
      </div>
    <?php } ?>

    <form method="post" style="margin-top:26px;">
      <h3 style="color:maroon; text-align:center;">Write a Review</h3>
      <label>Your Name *</label>
      <input type="text" name="review_name" placeholder="Enter your name" required>
      <label>Rating</label>
      <select name="rating">
        <option value="5">★★★★★ Excellent</option>
        <option value="4">★★★★ Very Good</option>
        <option value="3">★★★ Good</option>
        <option value="2">★★ Average</option>
        <option value="1">★ Poor</option>
      </select>
      <label>Your Review *</label>
      <textarea name="review_text" placeholder="Write your review..." required></textarea>
      <button class="btn" type="submit" name="save_review" style="width:100%; margin-top:22px;">
        Save Review
      </button>
    </form>
  </div>
</section>

<section class="alt">
  <h2>ELORA <span>Fashion Assistant</span></h2>
  <p class="small">Ask about size, fabric, price or delivery</p>
  <div class="box assistant">
    <input type="text" id="question" placeholder="Ask your question...">
    <button class="btn" type="button" onclick="askAssistant()" style="width:100%;">Ask ELORA</button>
    <div class="answer" id="answer">Hello! Ask me about size, fabric, price, delivery or order tracking.</div>
  </div>
</section>

<section>
  <h2>Recommended <span>For You</span></h2>
  <p class="small">More designs from <?php echo htmlspecialchars($product["category"]); ?></p>
  <div class="grid">
    <?php $shown = 0; ?>
    <?php foreach ($products as $i => $p) { ?>
      <?php if ($i == $id || $p["category"] != $product["category"] || $shown >= 4) continue; ?>
      <?php $shown++; ?>
      <div class="card">
        <a href="product_details.php?id=<?php echo $i; ?>">
          <img src="boutique_photos/<?php echo htmlspecialchars($p["image"]); ?>"
               alt="<?php echo htmlspecialchars($p["name"]); ?>">
        </a>
        <div class="body">
          <a href="product_details.php?id=<?php echo $i; ?>">
            <h3><?php echo htmlspecialchars($p["name"]); ?></h3>
          </a>
          <p class="card-price">₹<?php echo number_format($p["price"]); ?></p>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<?php if (count($_SESSION["recently_viewed"]) > 1) { ?>
<section class="alt">
  <h2>Recently <span>Viewed</span></h2>
  <p class="small">Designs you saw recently</p>
  <div class="grid">
    <?php foreach ($_SESSION["recently_viewed"] as $recentId) { ?>
      <?php if ($recentId == $id || !isset($products[$recentId])) continue; ?>
      <div class="card">
        <a href="product_details.php?id=<?php echo $recentId; ?>">
          <img src="boutique_photos/<?php echo htmlspecialchars($products[$recentId]["image"]); ?>"
               alt="<?php echo htmlspecialchars($products[$recentId]["name"]); ?>">
        </a>
        <div class="body">
          <a href="product_details.php?id=<?php echo $recentId; ?>">
            <h3><?php echo htmlspecialchars($products[$recentId]["name"]); ?></h3>
          </a>
          <p class="card-price">₹<?php echo number_format($products[$recentId]["price"]); ?></p>
        </div>
      </div>
    <?php } ?>
  </div>
</section>
<?php } ?>

<?php include "footer.php"; ?>

<script>
function askAssistant() {
  var q = document.getElementById("question").value.toLowerCase();
  var answer = "Please ask about size, fabric, price, delivery or order tracking.";
  if (q.indexOf("size") !== -1 || q.indexOf("measurement") !== -1) {
    answer = "Choose Custom Measurement and give your measurements online on the order page for perfect fitting.";
  } else if (q.indexOf("fabric") !== -1 || q.indexOf("cloth") !== -1) {
    answer = "You can choose boutique fabric or give your own fabric for stitching.";
  } else if (q.indexOf("price") !== -1 || q.indexOf("cost") !== -1) {
    answer = "This design stitching price is ₹<?php echo number_format($product["price"]); ?>. First order gets 10% OFF with code FIRST10.";
  } else if (q.indexOf("delivery") !== -1 || q.indexOf("days") !== -1) {
    answer = "Expected delivery is <?php echo $expectedDelivery; ?>. Home delivery and store pickup are both available.";
  } else if (q.indexOf("track") !== -1 || q.indexOf("order") !== -1) {
    answer = "Use the Track Order page with your Order ID and mobile number to see where your order has reached.";
  } else if (q.indexOf("return") !== -1) {
    answer = "ELORA has a 15 Days Return Policy for fitting and quality issues.";
  }
  document.getElementById("answer").innerHTML = answer;
}
</script>

</body>
</html>