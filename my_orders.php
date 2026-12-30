<?php
session_start();

$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$mobile = "";
if (isset($_POST["mobile"])) {
    $mobile = trim($_POST["mobile"]);
} elseif (isset($_GET["mobile"])) {
    $mobile = trim($_GET["mobile"]);
} elseif (isset($_SESSION["mobile"])) {
    $mobile = trim($_SESSION["mobile"]);
}

$customerName = "";
if (isset($_SESSION["user_name"])) {
    $customerName = trim($_SESSION["user_name"]);
} elseif (isset($_SESSION["name"])) {
    $customerName = trim($_SESSION["name"]);
} elseif (isset($_SESSION["customer_name"])) {
    $customerName = trim($_SESSION["customer_name"]);
}

$stages = [
    "Order Placed",
    "Cutting",
    "Stitching",
    "Finishing",
    "Ready",
    "Out for Delivery",
    "Delivered"
];

$myOrders = [];
if (file_exists("orders.txt") && ($mobile != "" || $customerName != "")) {
    foreach (file("orders.txt") as $line) {
        $order = json_decode($line, true);
        if (!$order) continue;

        $mobileMatch = ($mobile != "" && isset($order["mobile"]) && $order["mobile"] == $mobile);
        $nameMatch = ($mobile == "" && $customerName != "" && isset($order["name"]) &&
                      strtolower($order["name"]) == strtolower($customerName));

        if ($mobileMatch || $nameMatch) {
            $myOrders[] = $order;
        }
    }
    $myOrders = array_reverse($myOrders);
}

function designPhoto($design) {
    $slug = strtolower(preg_replace("/[^a-zA-Z0-9]+/", "_", $design));
    $slug = trim($slug, "_");
    $photo = "boutique_photos/" . $slug . ".jpg";
    return file_exists($photo) ? $photo : "boutique_photos/logo.jpg";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | My Orders</title>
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
  .search-box {
    max-width:760px; margin:35px auto 10px; padding:0 5%;
  }
  .search-inner {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:30px; text-align:center; box-shadow:0 12px 30px lightgray;
  }
  .search-inner h2 { color:maroon; margin-bottom:8px; }
  .search-inner p { color:dimgray; font-style:italic; margin-bottom:20px; }
  .search-row { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
  .search-row input {
    width:320px; max-width:100%; padding:13px 16px;
    border:1px solid burlywood; border-radius:30px; background:ivory;
    font-family:Georgia, serif; font-size:15px; outline:none;
  }
  .search-row input:focus { border-color:darkgoldenrod; }
  .search-row button {
    background:maroon; color:white; border:none; padding:13px 32px;
    border-radius:30px; font-family:Georgia, serif; font-size:15px;
    cursor:pointer; transition:0.3s;
  }
  .search-row button:hover { background:darkgoldenrod; }
  .orders { max-width:980px; margin:0 auto; padding:35px 5% 65px; }
  .count { text-align:center; color:dimgray; font-style:italic; margin-bottom:25px; }
  .order-card {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:28px; margin-bottom:24px; box-shadow:0 12px 28px lightgray;
  }
  .order-head { display:flex; gap:26px; align-items:center; flex-wrap:wrap; }
  .order-head img {
    width:135px; height:175px; object-fit:cover; border-radius:16px;
  }
  .order-info { flex:1; min-width:240px; }
  .order-info h2 { color:maroon; font-size:25px; margin-bottom:10px; }
  .meta { color:dimgray; line-height:2; font-size:15px; }
  .meta b { color:maroon; }
  .badge {
    display:inline-block; background:antiquewhite; color:maroon;
    border:1px solid darkgoldenrod; padding:7px 18px;
    border-radius:20px; font-size:14px; margin-top:12px;
  }
  .progress { margin-top:28px; }
  .bar {
    height:10px; background:antiquewhite; border-radius:20px; overflow:hidden;
  }
  .bar-fill { height:100%; background:darkgoldenrod; border-radius:20px; }
  .stage-list {
    display:flex; justify-content:space-between; gap:8px;
    margin-top:14px; flex-wrap:wrap;
  }
  .stage { color:dimgray; font-size:12px; text-align:center; flex:1; min-width:82px; }
  .stage .dot {
    width:24px; height:24px; border-radius:50%; margin:0 auto 7px;
    background:white; border:2px solid burlywood; color:dimgray;
    display:flex; align-items:center; justify-content:center; font-size:12px;
  }
  .stage.done { color:maroon; }
  .stage.done .dot { background:maroon; border-color:maroon; color:white; }
  .stage.current { color:maroon; font-weight:bold; }
  .stage.current .dot { background:darkgoldenrod; border-color:darkgoldenrod; color:white; }
  .buttons { display:flex; gap:12px; flex-wrap:wrap; margin-top:28px; }
  .btn {
    background:maroon; color:white; padding:13px 28px;
    border-radius:30px; font-size:14px; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:antiquewhite; }
  .empty {
    background:white; border:1px dashed darkgoldenrod; border-radius:20px;
    padding:50px 35px; text-align:center; color:dimgray; line-height:2;
  }
  .empty a { color:maroon; font-weight:bold; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
    .order-head { justify-content:center; text-align:center; }
    .buttons { justify-content:center; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>My <span>Orders</span></h1>
  <p>See all your ELORA orders in one place</p>
</div>

<div class="search-box">
  <div class="search-inner">
    <h2>Find Your Orders</h2>
    <p>Enter the mobile number you used while ordering</p>
    <form method="post" class="search-row">
      <input type="tel" name="mobile" placeholder="Enter mobile number"
             value="<?php echo htmlspecialchars($mobile); ?>" required>
      <button type="submit">Show My Orders</button>
    </form>
  </div>
</div>

<div class="orders">
  <?php if ($mobile == "" && $customerName == "") { ?>
    <div class="empty">
      Enter your mobile number above to see your orders.<br>
      <a href="collections.php">See Collection →</a>
    </div>

  <?php } elseif (count($myOrders) == 0) { ?>
    <div class="empty">
      No orders found for this mobile number.<br>
      Please check the number and try again.<br>
      <a href="collections.php">See Collection →</a>
    </div>

  <?php } else { ?>
    <p class="count"><?php echo count($myOrders); ?> order<?php echo count($myOrders) == 1 ? "" : "s"; ?> found</p>

    <?php foreach ($myOrders as $order) { ?>
      <?php
        $status = isset($order["status"]) ? $order["status"] : "Order Placed";
        $stageIndex = array_search($status, $stages);
        if ($stageIndex === false) $stageIndex = 0;
        $progress = round(($stageIndex + 1) * 100 / count($stages));
      ?>
      <div class="order-card">
        <div class="order-head">
          <img src="<?php echo designPhoto($order["design"]); ?>"
               alt="<?php echo htmlspecialchars($order["design"]); ?>">
          <div class="order-info">
            <h2><?php echo htmlspecialchars($order["design"]); ?></h2>
            <p class="meta">
              Order ID: <b><?php echo htmlspecialchars($order["order_id"]); ?></b><br>
              Order Date: <b><?php echo htmlspecialchars($order["date"] ?? ""); ?></b><br>
              Expected Delivery: <b><?php echo htmlspecialchars($order["expected_delivery"] ?? ""); ?></b><br>
              Fabric: <b><?php echo htmlspecialchars($order["fabric"] ?? "Boutique Fabric"); ?></b>
            </p>
            <span class="badge"><?php echo htmlspecialchars($status); ?></span>
          </div>
        </div>

        <div class="progress">
          <div class="bar">
            <div class="bar-fill" style="width:<?php echo $progress; ?>%"></div>
          </div>
          <div class="stage-list">
            <?php foreach ($stages as $i => $stage) { ?>
              <div class="stage <?php echo ($i < $stageIndex) ? "done" : (($i == $stageIndex) ? "current" : ""); ?>">
                <div class="dot"><?php echo ($i < $stageIndex) ? "✓" : ($i + 1); ?></div>
                <?php echo $stage; ?>
              </div>
            <?php } ?>
          </div>
        </div>

        <div class="buttons">
          <a class="btn" href="tracking.php">Track Order</a>
          <a class="btn light" href="order_success.php?order_id=<?php echo urlencode($order["order_id"]); ?>">View Order</a>
          <a class="btn light" href="reorder.php?order_id=<?php echo urlencode($order["order_id"]); ?>">Reorder</a>
        </div>
      </div>
    <?php } ?>
  <?php } ?>
</div>

<?php include "footer.php"; ?>

</body>
</html>