<?php
session_start();

$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

function findOrder($orderId) {
    if (!file_exists("orders.txt")) return null;
    foreach (file("orders.txt") as $line) {
        $order = json_decode($line, true);
        if ($order && isset($order["order_id"]) &&
            strtoupper($order["order_id"]) == strtoupper(trim($orderId))) {
            return $order;
        }
    }
    return null;
}

function designPhoto($design) {
    $slug = strtolower(preg_replace("/[^a-zA-Z0-9]+/", "_", $design));
    $slug = trim($slug, "_");
    $photo = "boutique_photos/" . $slug . ".jpg";
    return file_exists($photo) ? $photo : "boutique_photos/logo.jpg";
}

/* Place the reorder */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["place_reorder"])) {
    $oldOrder = findOrder($_POST["old_order_id"]);

    if ($oldOrder) {
        $newOrder = $oldOrder;
        $newOrder["order_id"] = "ELORA" . date("dmy") . rand(100, 999);
        $newOrder["reorder_of"] = $oldOrder["order_id"];
        $newOrder["name"] = trim($_POST["name"]);
        $newOrder["mobile"] = trim($_POST["mobile"]);
        $newOrder["address"] = trim($_POST["address"]);
        $newOrder["date"] = date("d-m-Y H:i");
        $newOrder["expected_delivery"] = date("d-m-Y", strtotime("+10 days"));
        $newOrder["status"] = "Order Placed";
        unset($newOrder["staff"]);

        file_put_contents("orders.txt", json_encode($newOrder) . PHP_EOL, FILE_APPEND);

        header("Location: order_success.php?order_id=" . urlencode($newOrder["order_id"]));
        exit;
    }
}

$orderId = isset($_GET["order_id"]) ? trim($_GET["order_id"]) : "";
$mobile = isset($_GET["mobile"]) ? trim($_GET["mobile"]) : "";
$order = ($orderId != "") ? findOrder($orderId) : null;

if ($order && $mobile != "" && isset($order["mobile"]) && $order["mobile"] != $mobile) {
    $order = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Reorder</title>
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
  .title p { color:dimgray; font-style:italic; margin-top:10px; line-height:1.8; }
  .wrap { padding:40px 5% 65px; display:flex; justify-content:center; }
  .box {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:36px; width:760px; max-width:100%;
    box-shadow:0 12px 30px lightgray;
  }
  .head { display:flex; gap:26px; align-items:center; flex-wrap:wrap; }
  .head img { width:140px; height:180px; object-fit:cover; border-radius:16px; }
  .head h2 { color:maroon; font-size:26px; margin-bottom:10px; }
  .meta { color:dimgray; line-height:2; font-size:15px; }
  .meta b { color:maroon; }
  .badge {
    display:inline-block; background:antiquewhite; color:maroon;
    border:1px solid darkgoldenrod; padding:7px 18px;
    border-radius:20px; font-size:14px; margin-top:12px;
  }
  .details { margin-top:28px; border-top:1px dashed burlywood; padding-top:20px; }
  .row {
    display:flex; justify-content:space-between; gap:20px;
    padding:11px 0; border-bottom:1px dashed burlywood; font-size:15px;
  }
  .row span:first-child { color:sienna; }
  .row span:last-child { color:maroon; text-align:right; }
  form { margin-top:28px; }
  form h3 { color:maroon; text-align:center; margin-bottom:6px; }
  form .small { text-align:center; color:dimgray; font-style:italic; margin-bottom:18px; }
  label { display:block; font-size:14px; color:sienna; margin:15px 0 7px; }
  input, textarea {
    width:100%; padding:13px 16px; border:1px solid burlywood;
    border-radius:12px; background:ivory; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  input:focus, textarea:focus { border-color:darkgoldenrod; }
  textarea { resize:vertical; min-height:85px; }
  .buttons { display:flex; gap:13px; flex-wrap:wrap; justify-content:center; margin-top:28px; }
  .btn {
    background:maroon; color:white; padding:15px 34px;
    border-radius:30px; font-size:15px; transition:0.3s;
    border:none; font-family:Georgia, serif; cursor:pointer;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:antiquewhite; }
  .empty { text-align:center; color:dimgray; line-height:2; }
  .empty a { color:maroon; font-weight:bold; }
  .search-row { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-top:22px; }
  .search-row input { width:250px; max-width:100%; border-radius:30px; }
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
    .head { justify-content:center; text-align:center; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>Reorder <span>Design</span></h1>
  <p>Order the same design again with the same fabric,<br>style and measurements</p>
</div>

<div class="wrap">
  <div class="box">
    <?php if (!$order) { ?>
      <div class="empty">
        <h2 style="color:maroon;">Find Your Previous Order</h2>
        Enter your Order ID and mobile number to reorder.
        <form method="get" class="search-row">
          <input type="text" name="order_id" placeholder="Enter Order ID" required>
          <input type="tel" name="mobile" placeholder="Enter mobile number" required>
          <button type="submit">Find Order</button>
        </form>
        <p style="margin-top:22px;"><a href="my_orders.php">← Back to My Orders</a></p>
      </div>

    <?php } else { ?>
      <div class="head">
        <img src="<?php echo designPhoto($order["design"]); ?>"
             alt="<?php echo htmlspecialchars($order["design"]); ?>">
        <div>
          <h2><?php echo htmlspecialchars($order["design"]); ?></h2>
          <p class="meta">
            Previous Order ID: <b><?php echo htmlspecialchars($order["order_id"]); ?></b><br>
            Previous Order Date: <b><?php echo htmlspecialchars($order["date"] ?? ""); ?></b><br>
            New Expected Delivery: <b><?php echo date("d-m-Y", strtotime("+10 days")); ?></b>
          </p>
          <span class="badge">Same design • Same measurements</span>
        </div>
      </div>

      <div class="details">
        <?php if (isset($order["fabric"])) { ?>
          <div class="row"><span>Fabric</span><span><?php echo htmlspecialchars($order["fabric"]); ?></span></div>
        <?php } ?>
        <?php if (isset($order["neck"])) { ?>
          <div class="row"><span>Neck Style</span><span><?php echo htmlspecialchars($order["neck"]); ?></span></div>
        <?php } ?>
        <?php if (isset($order["sleeve"])) { ?>
          <div class="row"><span>Sleeve Style</span><span><?php echo htmlspecialchars($order["sleeve"]); ?></span></div>
        <?php } ?>
        <?php if (isset($order["work"])) { ?>
          <div class="row"><span>Work</span><span><?php echo htmlspecialchars($order["work"]); ?></span></div>
        <?php } ?>
      </div>

      <form method="post">
        <h3>Confirm Your Details</h3>
        <p class="small">Your old measurements will be used again</p>

        <input type="hidden" name="old_order_id" value="<?php echo htmlspecialchars($order["order_id"]); ?>">

        <label>Your Name *</label>
        <input type="text" name="name" required
               value="<?php echo isset($order["name"]) ? htmlspecialchars($order["name"]) : ""; ?>">

        <label>Mobile Number *</label>
        <input type="tel" name="mobile" required
               value="<?php echo isset($order["mobile"]) ? htmlspecialchars($order["mobile"]) : ""; ?>">

        <label>Delivery Address *</label>
        <textarea name="address" required><?php echo isset($order["address"]) ? htmlspecialchars($order["address"]) : ""; ?></textarea>

        <div class="buttons">
          <button class="btn" type="submit" name="place_reorder">Place Reorder</button>
          <a class="btn light" href="my_orders.php">Back to My Orders</a>
        </div>
      </form>
    <?php } ?>
  </div>
</div>

<?php include "footer.php"; ?>

</body>
</html>