<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* Take all designs from the photos folder automatically */
$photos = glob("../boutique_photos/*.jpg");
sort($photos);

$products = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;
    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));

    if (strpos($file, "fabric") !== false) {
        $category = "Fabric"; $price = 450;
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

/* Add to Cart */
if (isset($_POST["add_to_cart"])) {
    $id = (int)$_POST["product_id"];
    if (!isset($_SESSION["cart"])) $_SESSION["cart"] = [];
    if (isset($_SESSION["cart"][$id])) {
        $_SESSION["cart"][$id]++;
    } else {
        $_SESSION["cart"][$id] = 1;
    }
    header("Location: products.php?added=1");
    exit;
}
$cart_count = isset($_SESSION["cart"]) ? array_sum($_SESSION["cart"]) : 0;

$categories = ["All", "Saree", "Lehenga", "Blouse", "Gown", "Kurti / Set", "Fabric"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Shop Collection</title>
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
  .cart { background:maroon; color:white; padding:10px 20px; border-radius:25px; font-size:14px; }
  .cart-bar { text-align:center; padding:16px 5% 0; }
  .hero {
    text-align:center; padding:60px 20px;
    background:linear-gradient(to bottom, antiquewhite, ivory);
  }
  .hero h1 { font-size:42px; color:maroon; margin-bottom:14px; }
  .hero h1 span { color:darkgoldenrod; }
  .hero p { color:dimgray; font-style:italic; }
  .container { padding:45px 5% 65px; }
  .heading { text-align:center; margin-bottom:30px; }
  .heading h2 { font-size:32px; color:maroon; margin-bottom:10px; }
  .heading p { color:dimgray; font-style:italic; }
  .filters { display:flex; justify-content:center; gap:12px; flex-wrap:wrap; margin-bottom:35px; }
  .filters input, .filters select {
    padding:13px 20px; border:1px solid darkgoldenrod; border-radius:30px;
    background:white; font-family:Georgia, serif; font-size:15px; outline:none;
  }
  .filters input { width:300px; max-width:100%; }
  .notice {
    background:honeydew; color:darkgreen; border:1px solid darkseagreen;
    text-align:center; padding:14px; margin-bottom:25px; border-radius:14px;
  }
  .grid {
    display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr));
    gap:25px; max-width:1250px; margin:0 auto;
  }
  .product {
    background:white; border:1px solid burlywood; border-radius:18px;
    overflow:hidden; transition:0.3s; position:relative;
  }
  .product:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .product img { width:100%; height:320px; object-fit:cover; display:block; }
  .product-info { padding:18px; }
  .product-info h3 { color:maroon; font-size:18px; margin-bottom:8px; }
  .category { color:sienna; font-size:13px; letter-spacing:1px; margin-bottom:10px; }
  .price { color:maroon; font-size:19px; font-weight:bold; }
  .old-price { color:dimgray; text-decoration:line-through; font-size:14px; margin-left:8px; font-weight:normal; }
  .offer {
    position:absolute; top:12px; left:12px; background:darkgoldenrod;
    color:white; padding:6px 14px; font-size:12px; border-radius:15px; letter-spacing:1px;
  }
  .actions { display:flex; gap:9px; margin-top:16px; }
  .actions .add {
    flex:1; background:maroon; color:white; border:none; padding:12px 7px;
    border-radius:25px; font-family:Georgia, serif; font-size:14px;
    cursor:pointer; transition:0.3s;
  }
  .actions .add:hover { background:darkgoldenrod; }
  .actions .wish, .actions .tryon {
    background:white; color:maroon; border:1px solid darkgoldenrod;
    padding:12px 16px; border-radius:25px; font-family:Georgia, serif;
    font-size:14px; cursor:pointer; transition:0.3s; text-align:center;
  }
  .actions .wish:hover, .actions .tryon:hover { background:antiquewhite; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .hero h1 { font-size:31px; }
  }
</style>
</head>
<body>

<?php include "../header.php"; ?>

<div class="cart-bar">
  <a href="../add_to_cart.php" class="cart">Cart (<?php echo $cart_count; ?>)</a>
</div>

<section class="hero">
  <h1>Discover Your <span>Style</span></h1>
  <p>Explore Exclusive Designer Collections at ELORA</p>
</section>

<div class="container">
  <div class="heading">
    <h2>Our Fashion Collection</h2>
    <p>Find Your Perfect Outfit</p>
  </div>

  <?php if (isset($_GET["added"])) { ?>
    <div class="notice">Product successfully added to your cart!</div>
  <?php } ?>

  <div class="filters">
    <input type="text" id="search" placeholder="Search your favourite outfit..." onkeyup="filterProducts()">
    <select id="category" onchange="filterProducts()">
      <?php foreach ($categories as $cat) { ?>
        <option value="<?php echo $cat; ?>"><?php echo ($cat == "All") ? "All Collections" : $cat; ?></option>
      <?php } ?>
    </select>
    <select id="sort" onchange="sortProducts()">
      <option value="default">Sort By</option>
      <option value="low">Price: Low to High</option>
      <option value="high">Price: High to Low</option>
    </select>
  </div>

  <div class="grid" id="productGrid">
    <?php foreach ($products as $index => $p) { ?>
      <div class="product"
           data-category="<?php echo htmlspecialchars($p["category"]); ?>"
           data-name="<?php echo strtolower(htmlspecialchars($p["name"])); ?>"
           data-price="<?php echo $p["price"]; ?>">
        <div class="offer">Special Offer</div>
        <a href="../product_details.php?id=<?php echo $index; ?>">
          <img src="../boutique_photos/<?php echo htmlspecialchars($p["image"]); ?>"
               alt="<?php echo htmlspecialchars($p["name"]); ?>" loading="lazy">
        </a>
        <div class="product-info">
          <p class="category"><?php echo htmlspecialchars($p["category"]); ?></p>
          <a href="../product_details.php?id=<?php echo $index; ?>">
            <h3><?php echo htmlspecialchars($p["name"]); ?></h3>
          </a>
          <p class="price">
            ₹<?php echo number_format($p["price"]); ?>
            <span class="old-price">₹<?php echo number_format($p["old"]); ?></span>
          </p>
          <div class="actions">
            <form method="POST" style="flex:1; display:flex;">
              <input type="hidden" name="product_id" value="<?php echo $index; ?>">
              <button class="add" type="submit" name="add_to_cart">Add to Cart</button>
            </form>
            <a class="wish" href="../wishlist.php?add=<?php echo urlencode($p["image"]); ?>" title="Add to Wishlist">♡</a>
            <a class="tryon" href="../tryon.php?design=<?php echo urlencode($p["image"]); ?>">Try-On</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

  <p id="empty" style="display:none; text-align:center; margin-top:30px; color:dimgray; font-style:italic;">
    No products found.
  </p>
</div>

<?php include "../footer.php"; ?>

<script>
function filterProducts() {
  var search = document.getElementById("search").value.toLowerCase();
  var category = document.getElementById("category").value;
  var cards = document.querySelectorAll(".product");
  var count = 0;
  for (var i = 0; i < cards.length; i++) {
    var matchName = cards[i].dataset.name.indexOf(search) !== -1;
    var matchCategory = (category === "All" || cards[i].dataset.category === category);
    cards[i].style.display = (matchName && matchCategory) ? "block" : "none";
    if (matchName && matchCategory) count++;
  }
  document.getElementById("empty").style.display = (count === 0) ? "block" : "none";
}
function sortProducts() {
  var grid = document.getElementById("productGrid");
  var cards = Array.prototype.slice.call(grid.children);
  var sort = document.getElementById("sort").value;
  if (sort === "low") {
    cards.sort(function(a, b) { return Number(a.dataset.price) - Number(b.dataset.price); });
  } else if (sort === "high") {
    cards.sort(function(a, b) { return Number(b.dataset.price) - Number(a.dataset.price); });
  }
  for (var i = 0; i < cards.length; i++) grid.appendChild(cards[i]);
}
</script>

</body>
</html>