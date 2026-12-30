<?php
session_start();

$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* All designs from the folder */
$photos = glob("boutique_photos/*.jpg");
sort($photos);

$products = [];
foreach ($photos as $allIndex => $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;

    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));

    if (strpos($file, "fabric") !== false) {
        continue;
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
        "id" => $allIndex - 1,
        "name" => $name,
        "category" => $category,
        "price" => $price,
        "image" => $file
    ];
}

if (!isset($_SESSION["wishlist"]) || !is_array($_SESSION["wishlist"])) {
    $_SESSION["wishlist"] = [];
}

/* Also read older favourite / style board session names */
foreach (["favourites", "favorites", "style_board"] as $key) {
    if (isset($_SESSION[$key]) && is_array($_SESSION[$key])) {
        foreach ($_SESSION[$key] as $item) {
            $_SESSION["wishlist"][] = $item;
        }
    }
}

/* Convert saved values to design file names */
$savedFiles = [];
foreach ($_SESSION["wishlist"] as $item) {
    if (is_array($item)) {
        $item = isset($item["image"]) ? $item["image"] : (isset($item["name"]) ? $item["name"] : "");
    }
    $item = trim((string)$item);
    if ($item == "") continue;

    foreach ($products as $product) {
        $slug = strtolower(str_replace(" ", "_", $product["name"]));
        if ($item == $product["image"] ||
            strtolower($item) == strtolower($product["name"]) ||
            strtolower($item) == $slug) {
            $savedFiles[] = $product["image"];
            break;
        }
    }
}
$_SESSION["wishlist"] = array_values(array_unique($savedFiles));

/* Add to wishlist */
if (isset($_GET["add"])) {
    $add = trim($_GET["add"]);
    foreach ($products as $product) {
        if ($add == $product["image"] ||
            strtolower($add) == strtolower($product["name"])) {
            if (!in_array($product["image"], $_SESSION["wishlist"])) {
                $_SESSION["wishlist"][] = $product["image"];
            }
            break;
        }
    }
    header("Location: wishlist.php");
    exit;
}

/* Remove from wishlist */
if (isset($_GET["remove"])) {
    $_SESSION["wishlist"] = array_values(array_diff(
        $_SESSION["wishlist"], [trim($_GET["remove"])]
    ));
    header("Location: wishlist.php");
    exit;
}

/* Clear wishlist */
if (isset($_GET["clear"])) {
    $_SESSION["wishlist"] = [];
    header("Location: wishlist.php");
    exit;
}

$savedProducts = [];
foreach ($products as $product) {
    if (in_array($product["image"], $_SESSION["wishlist"])) {
        $savedProducts[] = ["id" => $product["id"], "product" => $product];
    }
}

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | My Wishlist</title>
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
  .title { text-align:center; padding:45px 20px 5px; }
  .title .line { width:70px; height:3px; background:darkgoldenrod; margin:0 auto 18px; border-radius:5px; }
  .title h1 { font-size:40px; color:maroon; }
  .title h1 span { color:darkgoldenrod; }
  .title p { color:dimgray; font-style:italic; margin-top:10px; }
  section { padding:40px 5% 55px; text-align:center; }
  section.alt { background:antiquewhite; }
  section h2 { font-size:32px; color:maroon; }
  section h2 span { color:darkgoldenrod; }
  section .small { color:dimgray; margin:8px 0 34px; font-style:italic; }
  .grid { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; }
  .card {
    background:white; width:255px; border-radius:18px; overflow:hidden;
    border:1px solid burlywood; transition:0.3s; text-align:left; position:relative;
  }
  .card:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .card img { width:100%; height:320px; object-fit:cover; display:block; }
  .card .tag {
    position:absolute; top:12px; left:12px; background:darkgoldenrod; color:white;
    font-size:12px; padding:5px 14px; border-radius:15px; letter-spacing:1px;
  }
  .card .heart {
    position:absolute; top:10px; right:12px; width:38px; height:38px;
    border-radius:50%; background:white; color:maroon; font-size:19px;
    display:flex; align-items:center; justify-content:center;
    box-shadow:0 6px 16px lightgray;
  }
  .card .body { padding:18px; }
  .card h3 { color:maroon; font-size:18px; margin-bottom:7px; }
  .card .stars { color:darkgoldenrod; font-size:14px; margin-bottom:9px; }
  .card .price { font-size:17px; margin-bottom:15px; }
  .card .price small { color:dimgray; font-size:12px; }
  .buttons { display:flex; gap:9px; flex-wrap:wrap; }
  .btn {
    flex:1; text-align:center; background:maroon; color:white;
    padding:11px 8px; border-radius:25px; font-size:13px;
    border:none; font-family:Georgia, serif; cursor:pointer; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:antiquewhite; }
  .btn.remove { background:white; color:crimson; border:1px solid crimson; }
  .btn.remove:hover { background:crimson; color:white; }
  .empty {
    background:white; border:1px dashed darkgoldenrod; border-radius:20px;
    padding:55px 35px; text-align:center; color:dimgray; line-height:2;
    max-width:650px; margin:0 auto;
  }
  .empty .big-heart { font-size:48px; color:maroon; }
  .empty a { color:maroon; font-weight:bold; }
  .clear-link { display:inline-block; margin-top:28px; color:crimson; font-size:14px; }
  .search-row {
    display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-bottom:34px;
  }
  .search-row input {
    width:340px; max-width:100%; padding:13px 18px;
    border:1px solid burlywood; border-radius:30px; background:white;
    font-family:Georgia, serif; font-size:15px; outline:none;
  }
  .search-row input:focus { border-color:darkgoldenrod; }
  .search-row button {
    background:maroon; color:white; border:none; padding:13px 30px;
    border-radius:30px; font-family:Georgia, serif; font-size:15px;
    cursor:pointer; transition:0.3s;
  }
  .search-row button:hover { background:darkgoldenrod; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
    .card { width:100%; max-width:330px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>My <span>Wishlist</span></h1>
  <p>Your favourite designs, saved with love</p>
</div>

<section>
  <h2>Saved <span>Designs</span></h2>
  <p class="small"><?php echo count($savedProducts); ?> design<?php echo count($savedProducts) == 1 ? "" : "s"; ?> in your wishlist</p>

  <?php if (count($savedProducts) == 0) { ?>
    <div class="empty">
      <div class="big-heart">♡</div>
      Your wishlist is empty.<br>
      Tap the heart on any design to save it here.<br>
      <a href="collections.php">See Collection →</a>
    </div>
  <?php } else { ?>
    <div class="grid">
      <?php foreach ($savedProducts as $item) { ?>
        <div class="card">
          <div class="tag"><?php echo $item["product"]["category"]; ?></div>
          <a class="heart" href="wishlist.php?remove=<?php echo urlencode($item["product"]["image"]); ?>" title="Remove">♥</a>
          <a href="product_details.php?id=<?php echo $item["id"]; ?>">
            <img src="boutique_photos/<?php echo htmlspecialchars($item["product"]["image"]); ?>"
                 alt="<?php echo htmlspecialchars($item["product"]["name"]); ?>">
          </a>
          <div class="body">
            <a href="product_details.php?id=<?php echo $item["id"]; ?>">
              <h3><?php echo htmlspecialchars($item["product"]["name"]); ?></h3>
            </a>
            <div class="stars">★★★★★</div>
            <div class="price">₹<?php echo number_format($item["product"]["price"]); ?> <small>stitching</small></div>
            <div class="buttons">
              <a class="btn" href="order.php?design=<?php echo urlencode($item["product"]["name"]); ?>">Order</a>
              <a class="btn light" href="tryon.php?design=<?php echo urlencode($item["product"]["image"]); ?>">Try-On</a>
            </div>
            <div class="buttons" style="margin-top:9px;">
              <form method="post" action="add_to_cart.php" style="flex:1;">
                <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($item["product"]["name"]); ?>">
                <input type="hidden" name="price" value="<?php echo $item["product"]["price"]; ?>">
                <input type="hidden" name="size" value="Custom Measurement">
                <button class="btn light" type="submit" style="width:100%;">Move to Bag</button>
              </form>
              <a class="btn remove" href="wishlist.php?remove=<?php echo urlencode($item["product"]["image"]); ?>">Remove</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
    <a class="clear-link" href="wishlist.php?clear=1">Clear full wishlist</a>
  <?php } ?>
</section>

<section class="alt">
  <h2>Add More <span>Designs</span></h2>
  <p class="small">Tap the heart to save a design</p>

  <form method="get" class="search-row">
    <input type="text" name="search" placeholder="Search saree, lehenga, gown..."
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
  </form>

  <div class="grid">
    <?php foreach ($products as $product) { ?>
      <?php
        if ($search != "" &&
            stripos($product["name"], $search) === false &&
            stripos($product["category"], $search) === false) {
            continue;
        }
        $saved = in_array($product["image"], $_SESSION["wishlist"]);
      ?>
      <div class="card">
        <div class="tag"><?php echo $product["category"]; ?></div>
        <?php if ($saved) { ?>
          <a class="heart" href="wishlist.php?remove=<?php echo urlencode($product["image"]); ?>" title="Remove">♥</a>
        <?php } else { ?>
          <a class="heart" href="wishlist.php?add=<?php echo urlencode($product["image"]); ?>" title="Save">♡</a>
        <?php } ?>
        <a href="product_details.php?id=<?php echo $product["id"]; ?>">
          <img src="boutique_photos/<?php echo htmlspecialchars($product["image"]); ?>"
               alt="<?php echo htmlspecialchars($product["name"]); ?>">
        </a>
        <div class="body">
          <a href="product_details.php?id=<?php echo $product["id"]; ?>">
            <h3><?php echo htmlspecialchars($product["name"]); ?></h3>
          </a>
          <div class="stars">★★★★★</div>
          <div class="price">₹<?php echo number_format($product["price"]); ?> <small>stitching</small></div>
          <div class="buttons">
            <?php if ($saved) { ?>
              <a class="btn light" href="wishlist.php?remove=<?php echo urlencode($product["image"]); ?>">Saved ♥</a>
            <?php } else { ?>
              <a class="btn" href="wishlist.php?add=<?php echo urlencode($product["image"]); ?>">Add to Wishlist</a>
            <?php } ?>
            <a class="btn light" href="order.php?design=<?php echo urlencode($product["name"]); ?>">Order</a>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>
</section>

<?php include "footer.php"; ?>

</body>
</html>