<?php
session_start();

$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* Designs list for cart saved by product id */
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

function designPhoto($design, $image = "") {
    if ($image != "") {
        $photo = "boutique_photos/" . basename($image);
        if (file_exists($photo)) return $photo;
    }
    $slug = strtolower(preg_replace("/[^a-zA-Z0-9]+/", "_", $design));
    $photo = "boutique_photos/" . trim($slug, "_") . ".jpg";
    return file_exists($photo) ? $photo : "boutique_photos/logo.jpg";
}

/* Read cart items from both cart styles */
$cartItems = [];

if (isset($_SESSION["cart_items"]) && is_array($_SESSION["cart_items"])) {
    foreach ($_SESSION["cart_items"] as $item) {
        if (!is_array($item)) continue;
        $name = "";
        foreach (["product_name", "name", "design", "title"] as $key) {
            if (!empty($item[$key])) { $name = $item[$key]; break; }
        }
        if ($name == "") continue;
        $cartItems[] = [
            "name" => $name,
            "price" => isset($item["price"]) ? (float)$item["price"] : 1500,
            "qty" => isset($item["qty"]) ? (int)$item["qty"] :
                     (isset($item["quantity"]) ? (int)$item["quantity"] : 1),
            "image" => isset($item["image"]) ? $item["image"] : "",
            "size" => isset($item["size"]) ? $item["size"] : "Custom Measurement",
            "fabric" => isset($item["fabric"]) ? $item["fabric"] : "Boutique Fabric",
            "neck" => isset($item["neck"]) ? $item["neck"] : "Round Neck",
            "sleeve" => isset($item["sleeve"]) ? $item["sleeve"] : "Half Sleeve",
            "work" => isset($item["work"]) ? $item["work"] : "Simple"
        ];
    }
}

if (isset($_SESSION["cart"]) && is_array($_SESSION["cart"])) {
    foreach ($_SESSION["cart"] as $id => $qty) {
        if (!isset($products[(int)$id])) continue;
        $p = $products[(int)$id];
        $cartItems[] = [
            "name" => $p["name"], "price" => $p["price"],
            "qty" => max(1, (int)$qty), "image" => $p["image"],
            "size" => "Custom Measurement", "fabric" => "Boutique Fabric",
            "neck" => "Round Neck", "sleeve" => "Half Sleeve", "work" => "Simple"
        ];
    }
}

$subtotal = 0;
foreach ($cartItems as $item) {
    $subtotal += $item["price"] * $item["qty"];
}

$coupon = isset($_GET["coupon"]) ? strtoupper(trim($_GET["coupon"])) : "";
if (isset($_POST["coupon"])) $coupon = strtoupper(trim($_POST["coupon"]));
$discount = ($coupon == "FIRST10") ? round($subtotal * 10 / 100) : 0;
$couponMessage = "";
if ($coupon != "") {
    $couponMessage = ($coupon == "FIRST10")
        ? "Coupon applied! 10% OFF on your first order."
        : "Coupon not valid. Try FIRST10.";
}

$giftCode = isset($_GET["gift_code"]) ? strtoupper(trim($_GET["gift_code"])) : "";
if (isset($_POST["gift_code"])) $giftCode = strtoupper(trim($_POST["gift_code"]));
$giftAmount = 0;
$giftMessage = "";
if ($giftCode != "" && file_exists("gift_cards.txt")) {
    foreach (file("gift_cards.txt") as $line) {
        $card = json_decode($line, true);
        if ($card && strtoupper($card["code"]) == $giftCode) {
            if (stripos($card["status"], "active") !== false && $card["balance"] > 0) {
                $giftAmount = min($card["balance"], max(0, $subtotal - $discount));
                $giftMessage = "Gift card applied: ₹" . number_format($giftAmount);
            } else {
                $giftMessage = "Gift card is not active yet.";
            }
            break;
        }
    }
    if ($giftMessage == "") $giftMessage = "Gift card not found.";
}

$deliveryCharge = 0;
$total = max(0, $subtotal - $discount - $giftAmount);
$error = "";

/* Place order */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["place_order"])) {
    $name = trim($_POST["name"]);
    $mobile = trim($_POST["mobile"]);
    $address = trim($_POST["address"]);
    $deliveryType = $_POST["delivery_type"];
    $paymentMethod = $_POST["payment_method"];

    if (count($cartItems) == 0) {
        $error = "Your bag is empty.";
    } elseif ($name == "" || $mobile == "") {
        $error = "Please enter your name and mobile number.";
    } elseif ($deliveryType == "Home Delivery" && $address == "") {
        $error = "Please enter your delivery address.";
    } else {
        $firstOrderId = "";

        foreach ($cartItems as $item) {
            $orderId = "ELORA" . date("dmy") . rand(100, 999);
            if ($firstOrderId == "") $firstOrderId = $orderId;

            $order = [
                "order_id" => $orderId,
                "design" => $item["name"],
                "name" => $name,
                "mobile" => $mobile,
                "address" => $address,
                "fabric" => $item["fabric"],
                "neck" => $item["neck"],
                "sleeve" => $item["sleeve"],
                "work" => $item["work"],
                "size" => $item["size"],
                "price" => $item["price"],
                "quantity" => $item["qty"],
                "amount" => $item["price"] * $item["qty"],
                "coupon" => $coupon,
                "gift_card" => $giftCode,
                "delivery_type" => $deliveryType,
                "payment_method" => $paymentMethod,
                "date" => date("d-m-Y H:i"),
                "expected_delivery" => date("d-m-Y", strtotime("+10 days")),
                "status" => "Order Placed"
            ];
            file_put_contents("orders.txt", json_encode($order) . PHP_EOL, FILE_APPEND);
        }

        /* Deduct gift card balance */
        if ($giftAmount > 0 && file_exists("gift_cards.txt")) {
            $lines = [];
            foreach (file("gift_cards.txt") as $line) {
                $card = json_decode($line, true);
                if ($card && strtoupper($card["code"]) == $giftCode) {
                    $card["balance"] = max(0, $card["balance"] - $giftAmount);
                }
                if ($card) $lines[] = json_encode($card);
            }
            file_put_contents("gift_cards.txt", implode(PHP_EOL, $lines) . PHP_EOL);
        }

        unset($_SESSION["cart_items"]);
        unset($_SESSION["cart"]);

        header("Location: order_success.php?order_id=" . urlencode($firstOrderId));
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Checkout</title>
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
  .wrap {
    display:flex; gap:32px; justify-content:center; align-items:flex-start;
    padding:40px 5% 65px; flex-wrap:wrap;
  }
  .box {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:34px; box-shadow:0 12px 30px lightgray;
  }
  .form-box { width:560px; max-width:100%; }
  .summary { width:430px; max-width:100%; }
  .box h2 { color:maroon; margin-bottom:8px; }
  .box .small { color:dimgray; font-style:italic; margin-bottom:20px; }
  label { display:block; font-size:14px; color:sienna; margin:15px 0 7px; }
  input[type="text"], input[type="tel"], textarea {
    width:100%; padding:13px 16px; border:1px solid burlywood;
    border-radius:12px; background:ivory; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  input:focus, textarea:focus { border-color:darkgoldenrod; }
  textarea { resize:vertical; min-height:85px; }
  .choices { display:flex; gap:11px; flex-wrap:wrap; margin-top:6px; }
  .choices label {
    margin:0; background:ivory; border:1px solid burlywood; color:maroon;
    padding:12px 18px; border-radius:25px; cursor:pointer; font-size:14px;
  }
  .submit {
    width:100%; background:maroon; color:white; border:none;
    padding:16px; border-radius:30px; font-size:16px;
    font-family:Georgia, serif; cursor:pointer; margin-top:26px; transition:0.3s;
  }
  .submit:hover { background:darkgoldenrod; }
  .error {
    background:mistyrose; border:1px solid crimson; color:crimson;
    border-radius:12px; padding:14px; text-align:center; margin-bottom:18px;
  }
  .item { display:flex; gap:16px; align-items:center; padding:15px 0; border-bottom:1px dashed burlywood; }
  .item img { width:72px; height:92px; object-fit:cover; border-radius:12px; }
  .item h3 { color:maroon; font-size:16px; margin-bottom:6px; }
  .item p { color:dimgray; font-size:13px; line-height:1.7; }
  .item .amount { margin-left:auto; color:maroon; white-space:nowrap; }
  .row {
    display:flex; justify-content:space-between; gap:18px;
    padding:11px 0; border-bottom:1px dashed burlywood; font-size:15px;
  }
  .row span:first-child { color:sienna; }
  .row span:last-child { color:maroon; }
  .row.total { font-size:19px; font-weight:bold; border-bottom:none; padding-top:16px; }
  .apply-row { display:flex; gap:10px; margin-top:18px; }
  .apply-row input {
    flex:1; padding:12px 15px; border:1px solid burlywood; border-radius:25px;
    background:ivory; font-family:Georgia, serif; font-size:14px; outline:none;
  }
  .apply-row button {
    background:white; color:maroon; border:1px solid darkgoldenrod;
    padding:12px 22px; border-radius:25px; font-family:Georgia, serif;
    cursor:pointer; transition:0.3s;
  }
  .apply-row button:hover { background:antiquewhite; }
  .message { color:darkgreen; font-size:14px; margin-top:10px; text-align:center; }
  .empty {
    background:white; border:1px dashed darkgoldenrod; border-radius:20px;
    padding:55px 35px; text-align:center; color:dimgray; line-height:2;
    width:650px; max-width:100%;
  }
  .empty a { color:maroon; font-weight:bold; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>Check<span>out</span></h1>
  <p>Almost done — confirm your details and place your order</p>
</div>

<div class="wrap">
  <?php if (count($cartItems) == 0) { ?>
    <div class="empty">
      Your bag is empty.<br>
      Add a design to your bag first.<br>
      <a href="collections.php">See Collection →</a>
    </div>
  <?php } else { ?>

    <form method="post" class="box form-box">
      <h2>Your Details</h2>
      <p class="small">We will stitch and deliver your outfit with care</p>

      <?php if ($error != "") { ?>
        <div class="error"><?php echo htmlspecialchars($error); ?></div>
      <?php } ?>

      <input type="hidden" name="coupon" value="<?php echo htmlspecialchars($coupon); ?>">
      <input type="hidden" name="gift_code" value="<?php echo htmlspecialchars($giftCode); ?>">

      <label>Your Name *</label>
      <input type="text" name="name" placeholder="Enter your name" required>

      <label>Mobile Number *</label>
      <input type="tel" name="mobile" placeholder="Enter mobile number" required>

      <label>Delivery Address</label>
      <textarea name="address" placeholder="Enter your full address"></textarea>

      <label>Delivery Type</label>
      <div class="choices">
        <label><input type="radio" name="delivery_type" value="Home Delivery" checked> Home Delivery</label>
        <label><input type="radio" name="delivery_type" value="Store Pickup"> Store Pickup</label>
      </div>

      <label>Payment Method</label>
      <div class="choices">
        <label><input type="radio" name="payment_method" value="Cash on Delivery" checked> Cash on Delivery</label>
        <label><input type="radio" name="payment_method" value="UPI on Delivery"> UPI on Delivery</label>
        <label><input type="radio" name="payment_method" value="Card at Boutique"> Card at Boutique</label>
      </div>

      <button class="submit" type="submit" name="place_order">
        Place Order • ₹<?php echo number_format($total); ?>
      </button>
    </form>

    <div class="box summary">
      <h2>Order Summary</h2>
      <p class="small"><?php echo count($cartItems); ?> item<?php echo count($cartItems) == 1 ? "" : "s"; ?> in your bag</p>

      <?php foreach ($cartItems as $item) { ?>
        <div class="item">
          <img src="<?php echo designPhoto($item["name"], $item["image"]); ?>"
               alt="<?php echo htmlspecialchars($item["name"]); ?>">
          <div>
            <h3><?php echo htmlspecialchars($item["name"]); ?></h3>
            <p>Size: <?php echo htmlspecialchars($item["size"]); ?><br>
               Quantity: <?php echo $item["qty"]; ?></p>
          </div>
          <div class="amount">₹<?php echo number_format($item["price"] * $item["qty"]); ?></div>
        </div>
      <?php } ?>

      <form method="get" class="apply-row">
        <input type="text" name="coupon" placeholder="Coupon code (FIRST10)"
               value="<?php echo htmlspecialchars($coupon); ?>">
        <input type="hidden" name="gift_code" value="<?php echo htmlspecialchars($giftCode); ?>">
        <button type="submit">Apply</button>
      </form>
      <?php if ($couponMessage != "") { ?>
        <p class="message"><?php echo htmlspecialchars($couponMessage); ?></p>
      <?php } ?>

      <form method="get" class="apply-row">
        <input type="text" name="gift_code" placeholder="Gift card code"
               value="<?php echo htmlspecialchars($giftCode); ?>">
        <input type="hidden" name="coupon" value="<?php echo htmlspecialchars($coupon); ?>">
        <button type="submit">Apply</button>
      </form>
      <?php if ($giftMessage != "") { ?>
        <p class="message"><?php echo htmlspecialchars($giftMessage); ?></p>
      <?php } ?>

      <div style="margin-top:22px;">
        <div class="row"><span>Subtotal</span><span>₹<?php echo number_format($subtotal); ?></span></div>
        <div class="row"><span>Coupon Discount</span><span>- ₹<?php echo number_format($discount); ?></span></div>
        <div class="row"><span>Gift Card</span><span>- ₹<?php echo number_format($giftAmount); ?></span></div>
        <div class="row"><span>Delivery</span><span>FREE</span></div>
        <div class="row total"><span>Total</span><span>₹<?php echo number_format($total); ?></span></div>
      </div>

      <p class="small" style="text-align:center; margin-top:18px;">
        Expected delivery: <?php echo date("d-m-Y", strtotime("+10 days")); ?>
      </p>
    </div>

  <?php } ?>
</div>

<?php include "footer.php"; ?>

</body>
</html>