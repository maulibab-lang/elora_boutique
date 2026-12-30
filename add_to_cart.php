<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* All designs from the folder, for cart items added by number */
$photos = glob("boutique_photos/*.jpg");
sort($photos);
$products = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;
    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));
    if (strpos($file, "fabric") !== false) $price = 450;
    elseif (strpos($file, "blouse") !== false) $price = 800;
    elseif (strpos($file, "saree") !== false) $price = 1800;
    elseif (strpos($file, "lehenga") !== false || strpos($file, "poshak") !== false) $price = 3200;
    elseif (strpos($file, "gown") !== false || strpos($file, "dress") !== false) $price = 2500;
    else $price = 1500;
    $products[] = ["name" => $name, "price" => $price, "image" => $file];
}

if (!isset($_SESSION["cart"])) $_SESSION["cart"] = [];
if (!isset($_SESSION["cart_items"])) $_SESSION["cart_items"] = [];

/* Add from Product Details page */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["product_name"])) {
    $_SESSION["cart_items"][] = [
        "name" => $_POST["product_name"],
        "price" => (int)$_POST["price"],
        "size" => isset($_POST["size"]) ? $_POST["size"] : "",
        "neck" => isset($_POST["neck"]) ? $_POST["neck"] : "",
        "sleeve" => isset($_POST["sleeve"]) ? $_POST["sleeve"] : "",
        "work" => isset($_POST["work"]) ? $_POST["work"] : "",
        "fabric" => isset($_POST["fabric"]) ? $_POST["fabric"] : "",
        "colour" => isset($_POST["colour"]) ? $_POST["colour"] : "",
        "delivery" => isset($_POST["delivery"]) ? $_POST["delivery"] : "",
        "qty" => 1
    ];
    header("Location: add_to_cart.php?added=1");
    exit;
}

/* Remove / quantity change */
if (isset($_GET["remove_item"])) {
    unset($_SESSION["cart_items"][(int)$_GET["remove_item"]]);
    $_SESSION["cart_items"] = array_values($_SESSION["cart_items"]);
    header("Location: add_to_cart.php");
    exit;
}
if (isset($_GET["remove"])) {
    unset($_SESSION["cart"][(int)$_GET["remove"]]);
    header("Location: add_to_cart.php");
    exit;
}
if (isset($_GET["qty_item"]) && isset($_GET["change"])) {
    $i = (int)$_GET["qty_item"];
    if (isset($_SESSION["cart_items"][$i])) {
        $_SESSION["cart_items"][$i]["qty"] += (int)$_GET["change"];
        if ($_SESSION["cart_items"][$i]["qty"] < 1) {
            unset($_SESSION["cart_items"][$i]);
            $_SESSION["cart_items"] = array_values($_SESSION["cart_items"]);
        }
    }
    header("Location: add_to_cart.php");
    exit;
}
if (isset($_GET["qty"]) && isset($_GET["change"])) {
    $i = (int)$_GET["qty"];
    if (isset($_SESSION["cart"][$i])) {
        $_SESSION["cart"][$i] += (int)$_GET["change"];
        if ($_SESSION["cart"][$i] < 1) unset($_SESSION["cart"][$i]);
    }
    header("Location: add_to_cart.php");
    exit;
}
if (isset($_GET["clear"])) {
    $_SESSION["cart"] = [];
    $_SESSION["cart_items"] = [];
    header("Location: add_to_cart.php");
    exit;
}

/* Build the cart list */
$cartList = [];
foreach ($_SESSION["cart"] as $id => $qty) {
    if (isset($products[$id])) {
        $cartList[] = [
            "type" => "cart", "id" => $id,
            "name" => $products[$id]["name"],
            "price" => $products[$id]["price"],
            "image" => $products[$id]["image"],
            "detail" => "",
            "qty" => $qty
        ];
    }
}
foreach ($_SESSION["cart_items"] as $i => $item) {
    $photoFile = strtolower(str_replace(" ", "_", $item["name"])) . ".jpg";
    $detail = trim($item["size"] . " | " . $item["neck"] . " | " . $item["sleeve"] .
        " | " . $item["work"] . " | " . $item["fabric"] . " | " . $item["colour"], " |");
    $cartList[] = [
        "type" => "item", "id" => $i,
        "name" => $item["name"],
        "price" => $item["price"],
        "image" => file_exists("boutique_photos/" . $photoFile) ? $photoFile : "logo.jpg",
        "detail" => $detail,
        "qty" => $item["qty"]
    ];
}

$subtotal = 0;
foreach ($cartList as $item) $subtotal += $item["price"] * $item["qty"];
$discount = round($subtotal * 0.10);
$total = $subtotal - $discount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Shopping Cart</title>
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
  .title { text-align:center; padding:45px 20px 5px; }
  .title .line { width:70px; height:3px; background:darkgoldenrod; margin:0 auto 18px; border-radius:5px; }
  .title h1 { font-size:40px; color:maroon; }
  .title h1 span { color:darkgoldenrod; }
  .title p { color:dimgray; font-style:italic; margin-top:10px; }
  .notice {
    max-width:900px; margin:25px auto 0; background:honeydew;
    border:1px solid darkseagreen; color:darkgreen;
    border-radius:16px; padding:16px; text-align:center;
  }
  .wrap {
    display:flex; gap:35px; justify-content:center; align-items:flex-start;
    padding:40px 5% 65px; flex-wrap:wrap;
  }
  .items { width:640px; max-width:100%; }
  .item {
    background:white; border:1px solid burlywood; border-radius:18px;
    padding:18px; display:flex; gap:20px; margin-bottom:18px; align-items:center;
  }
  .item img { width:110px; height:140px; object-fit:cover; border-radius:14px; }
  .item .info { flex:1; }
  .item h3 { color:maroon; font-size:19px; margin-bottom:6px; }
  .item .detail { color:dimgray; font-size:13px; line-height:1.7; }
  .item .price { color:maroon; font-size:18px; font-weight:bold; margin-top:8px; }
  .qty { display:flex; align-items:center; gap:12px; margin-top:12px; }
  .qty a {
    width:32px; height:32px; border:1px solid darkgoldenrod; border-radius:50%;
    display:flex; align-items:center; justify-content:center; color:maroon;
    background:white; transition:0.3s;
  }
  .qty a:hover { background:maroon; color:white; }
  .remove { color:crimson; font-size:14px; font-style:italic; }
  .empty {
    background:white; border:1px dashed darkgoldenrod; border-radius:18px;
    padding:55px 30px; text-align:center; color:dimgray; line-height:2;
  }
  .summary {
    background:white; border:1px solid burlywood; border-radius:18px;
    padding:30px; width:380px; max-width:100%;
  }
  .summary h3 { color:maroon; font-size:22px; margin-bottom:20px; }
  .summary .row {
    display:flex; justify-content:space-between; padding:11px 0;
    border-bottom:1px dashed burlywood; font-size:15px;
  }
  .summary .row.total { font-size:20px; color:maroon; font-weight:bold; border-bottom:none; }
  .summary .offer { color:darkgreen; }
  .btn {
    display:block; width:100%; text-align:center; background:maroon;
    color:white; padding:15px; border-radius:30px; font-size:16px;
    margin-top:20px; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; margin-top:12px; }
  .btn.light:hover { background:antiquewhite; }
  .clear { display:block; text-align:center; color:crimson; font-size:14px; font-style:italic; margin-top:16px; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
    .item { flex-direction:column; text-align:center; }
    .qty { justify-content:center; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>Shopping <span>Cart</span></h1>
  <p>Your selected designs, ready to order</p>
</div>

<?php if (isset($_GET["added"])) { ?>
  <div class="notice">Design added to your cart!</div>
<?php } ?>

<div class="wrap">
  <div class="items">
    <?php if (count($cartList) == 0) { ?>
      <div class="empty">
        Your cart is empty.<br>
        <a href="collections.php" style="color:maroon; font-weight:bold;">See Collection →</a>
      </div>
    <?php } ?>

    <?php foreach ($cartList as $item) { ?>
      <div class="item">
        <img src="boutique_photos/<?php echo htmlspecialchars($item["image"]); ?>"
             alt="<?php echo htmlspecialchars($item["name"]); ?>">
        <div class="info">
          <h3><?php echo htmlspecialchars($item["name"]); ?></h3>
          <?php if ($item["detail"] != "") { ?>
            <p class="detail"><?php echo htmlspecialchars($item["detail"]); ?></p>
          <?php } ?>
          <p class="price">₹<?php echo number_format($item["price"] * $item["qty"]); ?></p>
          <div class="qty">
            <?php if ($item["type"] == "cart") { ?>
              <a href="add_to_cart.php?qty=<?php echo $item["id"]; ?>&change=-1">−</a>
              <b><?php echo $item["qty"]; ?></b>
              <a href="add_to_cart.php?qty=<?php echo $item["id"]; ?>&change=1">+</a>
              <a class="remove" href="add_to_cart.php?remove=<?php echo $item["id"]; ?>">Remove</a>
            <?php } else { ?>
              <a href="add_to_cart.php?qty_item=<?php echo $item["id"]; ?>&change=-1">−</a>
              <b><?php echo $item["qty"]; ?></b>
              <a href="add_to_cart.php?qty_item=<?php echo $item["id"]; ?>&change=1">+</a>
              <a class="remove" href="add_to_cart.php?remove_item=<?php echo $item["id"]; ?>">Remove</a>
            <?php } ?>
          </div>
        </div>
      </div>
    <?php } ?>
  </div>

  <div class="summary">
    <h3>Order Summary</h3>
    <div class="row"><span>Subtotal</span><span>₹<?php echo number_format($subtotal); ?></span></div>
    <div class="row offer"><span>First Order Offer (FIRST10)</span><span>− ₹<?php echo number_format($discount); ?></span></div>
    <div class="row"><span>Delivery</span><span>Free</span></div>
    <div class="row total"><span>Total</span><span>₹<?php echo number_format($total); ?></span></div>

    <?php if (count($cartList) > 0) { ?>
      <a class="btn" href="checkout.php">Checkout</a>
    <?php } ?>
    <a class="btn light" href="collections.php">Continue Shopping</a>
    <?php if (count($cartList) > 0) { ?>
      <a class="clear" href="add_to_cart.php?clear=1">Clear Cart</a>
    <?php } ?>
  </div>
</div>

<?php include "footer.php"; ?>

</body>
</html>