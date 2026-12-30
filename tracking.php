<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$stages = ["Order Placed", "Cutting", "Stitching", "Finishing", "Ready", "Out for Delivery", "Delivered"];
$order = null;
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = trim($_POST["order_id"]);
    $mobile = trim($_POST["mobile"]);
    if (file_exists("orders.txt")) {
        foreach (file("orders.txt") as $line) {
            $o = json_decode($line, true);
            if ($o && strtoupper($o["order_id"]) == strtoupper($orderId) && $o["mobile"] == $mobile) {
                $order = $o;
            }
        }
    }
    if (!$order) $error = "Order not found. Please check your Order ID and mobile number.";
}

$currentStage = 0;
$daysLeft = "";
if ($order) {
    $index = array_search($order["status"], $stages);
    $currentStage = ($index === false) ? 0 : $index;
    $expected = strtotime($order["expected_delivery"]);
    $days = ceil(($expected - strtotime(date("d-m-Y"))) / 86400);
    if ($order["status"] == "Delivered") $daysLeft = "Delivered";
    elseif ($days > 0) $daysLeft = $days . " day(s) left";
    elseif ($days == 0) $daysLeft = "Ready today";
    else $daysLeft = "Please contact the boutique";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Order Tracking</title>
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
  .wrap { padding:40px 5% 65px; display:flex; flex-direction:column; align-items:center; gap:30px; }
  .box {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:36px; width:560px; max-width:100%;
    box-shadow:0 12px 30px lightgray;
  }
  .box h2 { color:maroon; text-align:center; margin-bottom:8px; }
  .box .small { text-align:center; color:dimgray; font-style:italic; margin-bottom:22px; }
  label { display:block; font-size:14px; color:sienna; margin:15px 0 7px; }
  input {
    width:100%; padding:13px 16px; border:1px solid burlywood;
    border-radius:12px; background:ivory; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  input:focus { border-color:darkgoldenrod; }
  .submit {
    width:100%; background:maroon; color:white; border:none;
    padding:15px; border-radius:30px; font-size:16px;
    font-family:Georgia, serif; cursor:pointer; margin-top:24px; transition:0.3s;
  }
  .submit:hover { background:darkgoldenrod; }
  .error {
    background:mistyrose; border:1px solid lightcoral; color:darkred;
    border-radius:12px; padding:13px; text-align:center; margin-bottom:18px; font-size:14px;
  }
  .result { width:820px; max-width:100%; }
  .result .head { display:flex; gap:24px; align-items:center; flex-wrap:wrap; }
  .result .head img { width:130px; height:165px; object-fit:cover; border-radius:16px; }
  .result h3 { color:maroon; font-size:24px; margin-bottom:8px; }
  .result .meta { color:dimgray; line-height:1.9; font-size:15px; }
  .result .meta b { color:maroon; }
  .badge {
    display:inline-block; background:maroon; color:white;
    padding:7px 18px; border-radius:20px; font-size:14px; margin-top:10px;
  }
  .progress { margin-top:38px; }
  .bar { height:10px; background:antiquewhite; border-radius:10px; overflow:hidden; }
  .bar .fill { height:100%; background:darkgoldenrod; border-radius:10px; transition:0.5s; }
  .stage-list { display:flex; justify-content:space-between; margin-top:18px; flex-wrap:wrap; gap:10px; }
  .stage { text-align:center; width:100px; color:lightgray; font-size:13px; }
  .stage .dot {
    width:34px; height:34px; border-radius:50%; margin:0 auto 8px;
    background:white; border:2px solid lightgray; color:lightgray;
    display:flex; align-items:center; justify-content:center; font-size:15px;
  }
  .stage.done { color:maroon; }
  .stage.done .dot { background:maroon; border-color:maroon; color:white; }
  .stage.now { color:darkgoldenrod; font-weight:bold; }
  .stage.now .dot { background:darkgoldenrod; border-color:darkgoldenrod; color:white; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
    .stage { width:80px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>Order <span>Tracking</span></h1>
  <p>See where your order has reached, from cutting to delivery</p>
</div>

<div class="wrap">
  <div class="box">
    <h2>Track Your Order</h2>
    <p class="small">Enter your Order ID and mobile number</p>

    <?php if ($error != "") { ?>
      <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="post">
      <label>Order ID</label>
      <input type="text" name="order_id" placeholder="For example ELORA261226123" required>
      <label>Mobile Number</label>
      <input type="tel" name="mobile" placeholder="Enter your mobile number" required>
      <button class="submit" type="submit">Track Order</button>
    </form>
  </div>

  <?php if ($order) { ?>
    <?php
      $photoFile = "boutique_photos/" . strtolower(str_replace(" ", "_", $order["design"])) . ".jpg";
      if (!file_exists($photoFile)) $photoFile = "boutique_photos/logo.jpg";
      $percent = round(($currentStage / (count($stages) - 1)) * 100);
    ?>
    <div class="box result">
      <div class="head">
        <img src="<?php echo $photoFile; ?>" alt="<?php echo htmlspecialchars($order["design"]); ?>">
        <div>
          <h3><?php echo htmlspecialchars($order["design"]); ?></h3>
          <p class="meta">
            Order ID: <b><?php echo htmlspecialchars($order["order_id"]); ?></b><br>
            Customer: <b><?php echo htmlspecialchars($order["name"]); ?></b><br>
            Fabric: <b><?php echo htmlspecialchars($order["fabric"]); ?></b><br>
            Expected Delivery: <b><?php echo htmlspecialchars($order["expected_delivery"]); ?></b>
            (<?php echo $daysLeft; ?>)
          </p>
          <span class="badge"><?php echo htmlspecialchars($order["status"]); ?></span>
        </div>
      </div>

      <div class="progress">
        <div class="bar"><div class="fill" style="width:<?php echo $percent; ?>%;"></div></div>
        <div class="stage-list">
          <?php foreach ($stages as $i => $stage) { ?>
            <div class="stage <?php echo ($i < $currentStage) ? "done" : (($i == $currentStage) ? "now" : ""); ?>">
              <div class="dot"><?php echo ($i <= $currentStage) ? "✓" : ($i + 1); ?></div>
              <?php echo $stage; ?>
            </div>
          <?php } ?>
        </div>
      </div>
    </div>
  <?php } ?>
</div>

<?php include "footer.php"; ?>

</body>
</html>