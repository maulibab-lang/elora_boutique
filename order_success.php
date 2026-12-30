<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$orderId = isset($_GET["order_id"]) ? trim($_GET["order_id"]) : "";
$order = null;

if (file_exists("orders.txt")) {
    foreach (file("orders.txt") as $line) {
        $o = json_decode($line, true);
        if ($o) {
            if ($orderId == "" || strtoupper($o["order_id"]) == strtoupper($orderId)) {
                $order = $o;
            }
        }
    }
}

$photoFile = "boutique_photos/logo.jpg";
if ($order) {
    $photoFile = "boutique_photos/" . strtolower(str_replace(" ", "_", $order["design"])) . ".jpg";
    if (!file_exists($photoFile)) $photoFile = "boutique_photos/logo.jpg";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Order Successful</title>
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
  .wrap { padding:55px 5% 70px; display:flex; flex-direction:column; align-items:center; }
  .tick {
    width:95px; height:95px; border-radius:50%; background:seagreen;
    color:white; font-size:48px; display:flex; align-items:center;
    justify-content:center; margin-bottom:24px;
    box-shadow:0 12px 28px lightgray;
  }
  h1 { font-size:42px; color:maroon; text-align:center; }
  h1 span { color:darkgoldenrod; }
  .small { color:dimgray; font-style:italic; text-align:center; margin:12px 0 38px; line-height:1.8; }
  .box {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:36px; width:720px; max-width:100%;
    box-shadow:0 12px 30px lightgray;
  }
  .head { display:flex; gap:26px; align-items:center; flex-wrap:wrap; }
  .head img { width:140px; height:180px; object-fit:cover; border-radius:16px; }
  .head h2 { color:maroon; font-size:26px; margin-bottom:10px; }
  .meta { color:dimgray; line-height:2; font-size:15px; }
  .meta b { color:maroon; }
  .badge {
    display:inline-block; background:honeydew; color:darkgreen;
    border:1px solid darkseagreen; padding:7px 18px;
    border-radius:20px; font-size:14px; margin-top:12px;
  }
  .details { margin-top:30px; border-top:1px dashed burlywood; padding-top:22px; }
  .row {
    display:flex; justify-content:space-between; gap:20px;
    padding:11px 0; border-bottom:1px dashed burlywood; font-size:15px;
  }
  .row span:first-child { color:sienna; }
  .row span:last-child { color:maroon; text-align:right; }
  .stages { margin-top:32px; text-align:center; }
  .stages h3 { color:maroon; margin-bottom:18px; }
  .stage-list { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
  .stage {
    background:antiquewhite; border:1px dashed darkgoldenrod; color:maroon;
    border-radius:14px; padding:12px 18px; font-size:14px;
  }
  .stage b { color:darkgoldenrod; margin-right:6px; }
  .buttons { display:flex; gap:14px; flex-wrap:wrap; justify-content:center; margin-top:36px; }
  .btn {
    background:maroon; color:white; padding:15px 34px;
    border-radius:30px; font-size:15px; transition:0.3s;
    border:none; font-family:Georgia, serif; cursor:pointer;
  }
  .btn:hover { background:darkgoldenrod; }
  .btn.light { background:white; color:maroon; border:1px solid darkgoldenrod; }
  .btn.light:hover { background:antiquewhite; }
  .empty {
    background:white; border:1px dashed darkgoldenrod; border-radius:20px;
    padding:50px 35px; text-align:center; color:dimgray; line-height:2;
    width:620px; max-width:100%;
  }
  .empty a { color:maroon; font-weight:bold; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    h1 { font-size:32px; }
    .head { justify-content:center; text-align:center; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="wrap">
  <div class="tick">✓</div>
  <h1>Order <span>Successful!</span></h1>
  <p class="small">Thank you for shopping with ELORA.<br>
  Your outfit will be stitched only for you.</p>

  <?php if (!$order) { ?>
    <div class="empty">
      No order found yet.<br>
      <a href="collections.php">See Collection →</a>
    </div>
  <?php } else { ?>
    <div class="box">
      <div class="head">
        <img src="<?php echo $photoFile; ?>" alt="<?php echo htmlspecialchars($order["design"]); ?>">
        <div>
          <h2><?php echo htmlspecialchars($order["design"]); ?></h2>
          <p class="meta">
            Order ID: <b><?php echo htmlspecialchars($order["order_id"]); ?></b><br>
            Expected Delivery: <b><?php echo htmlspecialchars($order["expected_delivery"] ?? ""); ?></b>
          </p>
          <span class="badge">✓ <?php echo htmlspecialchars($order["status"] ?? "Order Placed"); ?></span>
        </div>
      </div>

      <div class="details">
        <div class="row"><span>Customer Name</span><span><?php echo htmlspecialchars($order["name"] ?? ""); ?></span></div>
        <div class="row"><span>Mobile Number</span><span><?php echo htmlspecialchars($order["mobile"] ?? ""); ?></span></div>
        <div class="row"><span>Fabric</span><span><?php echo htmlspecialchars($order["fabric"] ?? "Boutique Fabric"); ?></span></div>
        <div class="row"><span>Neck Style</span><span><?php echo htmlspecialchars($order["neck"] ?? "-"); ?></span></div>
        <div class="row"><span>Sleeve Style</span><span><?php echo htmlspecialchars($order["sleeve"] ?? "-"); ?></span></div>
        <div class="row"><span>Work</span><span><?php echo htmlspecialchars($order["work"] ?? "-"); ?></span></div>
        <?php if (!empty($order["amount"])) { ?>
          <div class="row"><span>Amount</span><span>₹<?php echo number_format($order["amount"]); ?></span></div>
        <?php } ?>
        <?php if (!empty($order["payment_method"])) { ?>
          <div class="row"><span>Payment</span><span><?php echo htmlspecialchars($order["payment_method"]); ?></span></div>
        <?php } ?>
        <div class="row"><span>Order Date</span><span><?php echo htmlspecialchars($order["date"] ?? ""); ?></span></div>
      </div>

      <div class="stages">
        <h3>What Happens Next</h3>
        <div class="stage-list">
          <div class="stage"><b>1</b>Cutting</div>
          <div class="stage"><b>2</b>Stitching</div>
          <div class="stage"><b>3</b>Finishing</div>
          <div class="stage"><b>4</b>Ready</div>
          <div class="stage"><b>5</b>Delivery</div>
        </div>
      </div>

      <div class="buttons">
        <a class="btn" href="tracking.php">Track My Order</a>
        <button class="btn light" onclick="window.print()">Download Invoice</button>
        <a class="btn light" href="collections.php">Continue Shopping</a>
      </div>
    </div>
  <?php } ?>
</div>

<?php include "footer.php"; ?>

</body>
</html>