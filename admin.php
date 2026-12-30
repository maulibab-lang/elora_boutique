<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

if (!isset($_SESSION["admin"])) {
    header("Location: login.php");
    exit;
}

/* Helper: read a text file of JSON lines */
function readJsonLines($file) {
    $rows = [];
    if (file_exists($file)) {
        foreach (file($file) as $line) {
            $r = json_decode($line, true);
            if ($r) $rows[] = $r;
        }
    }
    return $rows;
}
function writeJsonLines($file, $rows) {
    $lines = "";
    foreach ($rows as $r) $lines .= json_encode($r) . PHP_EOL;
    file_put_contents($file, $lines);
}

/* Price of a design from its name */
function designPrice($name) {
    $n = strtolower($name);
    if (strpos($n, "fabric") !== false) return 450;
    if (strpos($n, "blouse") !== false) return 800;
    if (strpos($n, "saree") !== false) return 1800;
    if (strpos($n, "lehenga") !== false || strpos($n, "poshak") !== false) return 3200;
    if (strpos($n, "gown") !== false || strpos($n, "dress") !== false) return 2500;
    return 1500;
}

$orders = readJsonLines("orders.txt");
$customers = readJsonLines("users.txt");
$reviews = readJsonLines("reviews.txt");
$staff = readJsonLines("staff.txt");
$expenses = readJsonLines("expenses.txt");
$returns = readJsonLines("returns.txt");
$giftCards = readJsonLines("gift_cards.txt");
$messages = readJsonLines("messages.txt");

/* Stock */
$stock = [];
if (file_exists("stock.txt")) {
    $stock = json_decode(file_get_contents("stock.txt"), true);
    if (!$stock) $stock = [];
}

/* Designs and fabrics */
$photos = glob("boutique_photos/*.jpg");
sort($photos);
$designs = [];
$fabricCount = 0;
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;
    if (strpos($file, "fabric") !== false) { $fabricCount++; continue; }
    $designs[] = ucwords(str_replace("_", " ", basename($file, ".jpg")));
}

/* Actions */
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["update_status"])) {
        $i = (int)$_POST["order_index"];
        if (isset($orders[$i])) {
            $orders[$i]["status"] = $_POST["status"];
            writeJsonLines("orders.txt", $orders);
        }
    }
    if (isset($_POST["assign_staff"])) {
        $i = (int)$_POST["order_index"];
        if (isset($orders[$i])) {
            $orders[$i]["staff"] = $_POST["staff_name"];
            writeJsonLines("orders.txt", $orders);
        }
    }
    if (isset($_POST["add_staff"])) {
        $staff[] = [
            "name" => trim($_POST["staff_name"]),
            "role" => $_POST["staff_role"],
            "mobile" => trim($_POST["staff_mobile"])
        ];
        writeJsonLines("staff.txt", $staff);
    }
    if (isset($_POST["add_expense"])) {
        $expenses[] = [
            "title" => trim($_POST["expense_title"]),
            "amount" => (int)$_POST["expense_amount"],
            "date" => date("d-m-Y")
        ];
        writeJsonLines("expenses.txt", $expenses);
    }
    if (isset($_POST["add_return"])) {
        $returns[] = [
            "order_id" => trim($_POST["return_order"]),
            "reason" => trim($_POST["return_reason"]),
            "status" => "Pending",
            "date" => date("d-m-Y")
        ];
        writeJsonLines("returns.txt", $returns);
    }
    if (isset($_POST["update_return"])) {
        $i = (int)$_POST["return_index"];
        if (isset($returns[$i])) {
            $returns[$i]["status"] = $_POST["return_status"];
            writeJsonLines("returns.txt", $returns);
        }
    }
    if (isset($_POST["update_stock"])) {
        $stock[$_POST["stock_design"]] = (int)$_POST["stock_qty"];
        file_put_contents("stock.txt", json_encode($stock));
    }
    if (isset($_POST["activate_gift"])) {
        $i = (int)$_POST["gift_index"];
        if (isset($giftCards[$i])) {
            $giftCards[$i]["status"] = "Active";
            writeJsonLines("gift_cards.txt", $giftCards);
        }
    }
    header("Location: admin.php?done=1");
    exit;
}

/* Export orders as Excel (CSV) */
if (isset($_GET["export"])) {
    header("Content-Type: text/csv");
    header("Content-Disposition: attachment; filename=elora_orders.csv");
    echo "Order ID,Customer,Mobile,Design,Fabric,Status,Expected Delivery,Date\n";
    foreach ($orders as $o) {
        echo '"' . $o["order_id"] . '","' . $o["name"] . '","' . $o["mobile"] . '","' .
             $o["design"] . '","' . $o["fabric"] . '","' . $o["status"] . '","' .
             $o["expected_delivery"] . '","' . $o["date"] . "\"\n";
    }
    exit;
}

/* Analytics */
$today = date("d-m-Y");
$thisMonth = date("m-Y");
$todayOrders = 0; $monthOrders = 0; $totalSales = 0; $monthSales = 0;
$statuses = ["Order Placed", "Cutting", "Stitching", "Finishing", "Ready", "Out for Delivery", "Delivered"];
$statusCount = array_fill_keys($statuses, 0);
foreach ($orders as $o) {
    $price = designPrice($o["design"]);
    $totalSales += $price;
    if (strpos($o["date"], $today) !== false) $todayOrders++;
    if (strpos($o["date"], $thisMonth) !== false) { $monthOrders++; $monthSales += $price; }
    if (isset($statusCount[$o["status"]])) $statusCount[$o["status"]]++;
}
$pendingCount = count($orders) - $statusCount["Delivered"];
$totalExpenses = 0;
foreach ($expenses as $e) $totalExpenses += $e["amount"];
$profit = $totalSales - $totalExpenses;

/* Low stock */
$lowStock = [];
foreach ($designs as $d) {
    $qty = isset($stock[$d]) ? $stock[$d] : 5;
    if ($qty <= 2) $lowStock[] = ["name" => $d, "qty" => $qty];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Admin Dashboard</title>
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
  .logout { background:maroon; color:white; padding:10px 22px; border-radius:25px; font-size:14px; }
  .logout-bar { text-align:center; padding:16px 5% 0; }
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
  .stats { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; padding:40px 5% 10px; }
  .stat {
    background:white; border:1px solid burlywood; border-radius:18px;
    padding:28px; width:210px; text-align:center; transition:0.3s;
  }
  .stat:hover { transform:translateY(-6px); box-shadow:0 12px 25px lightgray; }
  .stat .number { font-size:34px; color:maroon; font-weight:bold; }
  .stat .label { color:sienna; margin-top:8px; font-size:15px; }
  .section { max-width:1150px; margin:0 auto; padding:45px 5% 10px; }
  .section h2 { color:maroon; text-align:center; margin-bottom:28px; font-size:29px; }
  .box { background:white; border:1px solid burlywood; border-radius:18px; padding:28px; overflow-x:auto; }
  table { width:100%; border-collapse:collapse; font-size:14px; }
  th { background:antiquewhite; color:maroon; padding:13px; text-align:left; }
  td { padding:13px; border-bottom:1px dashed burlywood; vertical-align:top; line-height:1.7; }
  select, input {
    padding:10px 14px; border:1px solid burlywood; border-radius:20px;
    background:ivory; font-family:Georgia, serif; font-size:14px; outline:none;
  }
  .update, .add-btn {
    background:maroon; color:white; border:none; padding:10px 20px;
    border-radius:20px; font-family:Georgia, serif; font-size:14px;
    cursor:pointer; margin-left:8px; transition:0.3s;
  }
  .update:hover, .add-btn:hover { background:darkgoldenrod; }
  .status { display:inline-block; background:antiquewhite; color:maroon; padding:5px 14px; border-radius:15px; font-size:13px; }
  .empty { text-align:center; color:dimgray; font-style:italic; padding:25px; }
  .board { display:flex; gap:16px; flex-wrap:wrap; justify-content:center; }
  .board .stage {
    background:white; border:1px dashed darkgoldenrod; border-radius:16px;
    padding:22px; width:150px; text-align:center;
  }
  .board .stage .number { font-size:30px; color:maroon; font-weight:bold; }
  .board .stage .label { color:sienna; font-size:14px; margin-top:6px; }
  .form-row { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; margin-bottom:22px; }
  .alert { background:mistyrose; border:1px solid lightcoral; color:darkred; border-radius:12px; padding:13px 18px; margin-bottom:12px; }
  .info-note { background:antiquewhite; border:1px dashed darkgoldenrod; color:maroon; border-radius:12px; padding:13px 18px; margin-bottom:12px; }
  .review { border-bottom:1px dashed burlywood; padding:15px 0; }
  .review b { color:maroon; }
  .review .r-stars { color:darkgoldenrod; }
  .review p { color:dimgray; margin-top:6px; line-height:1.7; }
  .quick { display:flex; gap:16px; flex-wrap:wrap; justify-content:center; padding:40px 5% 65px; }
  .quick a, .quick button {
    background:white; border:1px solid darkgoldenrod; color:maroon;
    padding:14px 30px; border-radius:30px; transition:0.3s;
    font-family:Georgia, serif; font-size:15px; cursor:pointer;
  }
  .quick a:hover, .quick button:hover { background:maroon; color:white; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
    .stat { width:100%; max-width:300px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="logout-bar">
  <a class="logout" href="login.php?logout=1">Admin Logout</a>
</div>

<div class="title">
  <div class="line"></div>
  <h1>Admin <span>Dashboard</span></h1>
  <p>Welcome back — here is your boutique today</p>
</div>

<?php if (isset($_GET["done"])) { ?>
  <div class="notice">Saved successfully!</div>
<?php } ?>

<div class="stats">
  <div class="stat"><div class="number"><?php echo count($orders); ?></div><div class="label">Total Orders</div></div>
  <div class="stat"><div class="number"><?php echo $pendingCount; ?></div><div class="label">Pending Orders</div></div>
  <div class="stat"><div class="number"><?php echo count($customers); ?></div><div class="label">Customers</div></div>
  <div class="stat"><div class="number"><?php echo count($designs); ?></div><div class="label">Designs</div></div>
  <div class="stat"><div class="number"><?php echo $fabricCount; ?></div><div class="label">Fabrics</div></div>
  <div class="stat"><div class="number"><?php echo count($reviews); ?></div><div class="label">Reviews</div></div>
</div>

<div class="section">
  <h2>Notification Center</h2>
  <div class="box">
    <?php if ($pendingCount > 0) { ?>
      <div class="info-note">You have <b><?php echo $pendingCount; ?></b> pending orders to complete.</div>
    <?php } ?>
    <?php if ($todayOrders > 0) { ?>
      <div class="info-note"><b><?php echo $todayOrders; ?></b> new order(s) received today.</div>
    <?php } ?>
    <?php if (count($messages) > 0) { ?>
      <div class="info-note">You have <b><?php echo count($messages); ?></b> customer message(s).</div>
    <?php } ?>
    <?php foreach ($lowStock as $ls) { ?>
      <div class="alert">Low Stock Alert: <b><?php echo htmlspecialchars($ls["name"]); ?></b> — only <?php echo $ls["qty"]; ?> left.</div>
    <?php } ?>
    <?php if ($pendingCount == 0 && $todayOrders == 0 && count($lowStock) == 0 && count($messages) == 0) { ?>
      <p class="empty">No new notifications.</p>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Sales Analytics</h2>
  <div class="stats" style="padding:0;">
    <div class="stat"><div class="number"><?php echo $todayOrders; ?></div><div class="label">Orders Today</div></div>
    <div class="stat"><div class="number"><?php echo $monthOrders; ?></div><div class="label">Orders This Month</div></div>
    <div class="stat"><div class="number">₹<?php echo number_format($monthSales); ?></div><div class="label">Sales This Month</div></div>
    <div class="stat"><div class="number">₹<?php echo number_format($totalSales); ?></div><div class="label">Total Sales</div></div>
  </div>
</div>

<div class="section">
  <h2>Profit Calculator</h2>
  <div class="stats" style="padding:0;">
    <div class="stat"><div class="number">₹<?php echo number_format($totalSales); ?></div><div class="label">Total Sales</div></div>
    <div class="stat"><div class="number">₹<?php echo number_format($totalExpenses); ?></div><div class="label">Total Expenses</div></div>
    <div class="stat"><div class="number">₹<?php echo number_format($profit); ?></div><div class="label">Profit</div></div>
  </div>
</div>

<div class="section">
  <h2>Tailoring Management</h2>
  <div class="board">
    <?php foreach ($statuses as $s) { ?>
      <div class="stage">
        <div class="number"><?php echo $statusCount[$s]; ?></div>
        <div class="label"><?php echo $s; ?></div>
      </div>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Recent Orders</h2>
  <div class="box">
    <?php if (count($orders) == 0) { ?>
      <p class="empty">No orders yet.</p>
    <?php } else { ?>
      <table>
        <tr>
          <th>Order ID</th><th>Customer</th><th>Design</th>
          <th>Expected Delivery</th><th>Status</th><th>Change Status</th><th>Assign Staff</th>
        </tr>
        <?php foreach ($orders as $i => $o) { ?>
          <tr>
            <td><b><?php echo htmlspecialchars($o["order_id"]); ?></b><br><small><?php echo htmlspecialchars($o["date"]); ?></small></td>
            <td><?php echo htmlspecialchars($o["name"]); ?><br><small><?php echo htmlspecialchars($o["mobile"]); ?></small></td>
            <td><?php echo htmlspecialchars($o["design"]); ?><br><small><?php echo htmlspecialchars($o["fabric"]); ?></small></td>
            <td><?php echo htmlspecialchars($o["expected_delivery"]); ?></td>
            <td><span class="status"><?php echo htmlspecialchars($o["status"]); ?></span>
              <?php if (!empty($o["staff"])) { ?><br><small>Staff: <?php echo htmlspecialchars($o["staff"]); ?></small><?php } ?>
            </td>
            <td>
              <form method="post">
                <input type="hidden" name="order_index" value="<?php echo $i; ?>">
                <select name="status">
                  <?php foreach ($statuses as $s) { ?>
                    <option <?php if ($s == $o["status"]) echo "selected"; ?>><?php echo $s; ?></option>
                  <?php } ?>
                </select>
                <button class="update" type="submit" name="update_status">Update</button>
              </form>
            </td>
            <td>
              <form method="post">
                <input type="hidden" name="order_index" value="<?php echo $i; ?>">
                <select name="staff_name">
                  <option value="">Choose Staff</option>
                  <?php foreach ($staff as $st) { ?>
                    <option><?php echo htmlspecialchars($st["name"]); ?> (<?php echo htmlspecialchars($st["role"]); ?>)</option>
                  <?php } ?>
                </select>
                <button class="update" type="submit" name="assign_staff">Assign</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Stock Management</h2>
  <div class="box">
    <form method="post" class="form-row">
      <select name="stock_design">
        <?php foreach ($designs as $d) { ?><option><?php echo htmlspecialchars($d); ?></option><?php } ?>
      </select>
      <input type="number" name="stock_qty" placeholder="Stock quantity" min="0" required>
      <button class="add-btn" type="submit" name="update_stock">Update Stock</button>
    </form>
    <?php if (count($lowStock) == 0) { ?>
      <p class="empty">All designs have enough stock.</p>
    <?php } else { ?>
      <?php foreach ($lowStock as $ls) { ?>
        <div class="alert">Low Stock: <b><?php echo htmlspecialchars($ls["name"]); ?></b> — <?php echo $ls["qty"]; ?> left<?php echo ($ls["qty"] == 0) ? " (Out of Stock)" : ""; ?></div>
      <?php } ?>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Staff Management</h2>
  <div class="box">
    <form method="post" class="form-row">
      <input type="text" name="staff_name" placeholder="Staff name" required>
      <select name="staff_role">
        <option>Tailor</option><option>Designer</option><option>Delivery</option><option>Helper</option>
      </select>
      <input type="tel" name="staff_mobile" placeholder="Mobile number">
      <button class="add-btn" type="submit" name="add_staff">Add Staff</button>
    </form>
    <?php if (count($staff) == 0) { ?>
      <p class="empty">No staff added yet.</p>
    <?php } else { ?>
      <table>
        <tr><th>Name</th><th>Role</th><th>Mobile</th></tr>
        <?php foreach ($staff as $st) { ?>
          <tr>
            <td><?php echo htmlspecialchars($st["name"]); ?></td>
            <td><?php echo htmlspecialchars($st["role"]); ?></td>
            <td><?php echo htmlspecialchars($st["mobile"]); ?></td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Expense Management</h2>
  <div class="box">
    <form method="post" class="form-row">
      <input type="text" name="expense_title" placeholder="Expense name, for example Fabric" required>
      <input type="number" name="expense_amount" placeholder="Amount ₹" min="1" required>
      <button class="add-btn" type="submit" name="add_expense">Add Expense</button>
    </form>
    <?php if (count($expenses) == 0) { ?>
      <p class="empty">No expenses added yet.</p>
    <?php } else { ?>
      <table>
        <tr><th>Expense</th><th>Amount</th><th>Date</th></tr>
        <?php foreach ($expenses as $e) { ?>
          <tr>
            <td><?php echo htmlspecialchars($e["title"]); ?></td>
            <td>₹<?php echo number_format($e["amount"]); ?></td>
            <td><?php echo htmlspecialchars($e["date"]); ?></td>
          </tr>
        <?php } ?>
        <tr><td><b>Total</b></td><td><b>₹<?php echo number_format($totalExpenses); ?></b></td><td></td></tr>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Return Management</h2>
  <div class="box">
    <form method="post" class="form-row">
      <input type="text" name="return_order" placeholder="Order ID" required>
      <input type="text" name="return_reason" placeholder="Return reason" required>
      <button class="add-btn" type="submit" name="add_return">Add Return</button>
    </form>
    <?php if (count($returns) == 0) { ?>
      <p class="empty">No returns yet.</p>
    <?php } else { ?>
      <table>
        <tr><th>Order ID</th><th>Reason</th><th>Date</th><th>Status</th><th>Change</th></tr>
        <?php foreach ($returns as $i => $r) { ?>
          <tr>
            <td><?php echo htmlspecialchars($r["order_id"]); ?></td>
            <td><?php echo htmlspecialchars($r["reason"]); ?></td>
            <td><?php echo htmlspecialchars($r["date"]); ?></td>
            <td><span class="status"><?php echo htmlspecialchars($r["status"]); ?></span></td>
            <td>
              <form method="post">
                <input type="hidden" name="return_index" value="<?php echo $i; ?>">
                <select name="return_status">
                  <?php foreach (["Pending", "Approved", "Rejected", "Completed"] as $rs) { ?>
                    <option <?php if ($rs == $r["status"]) echo "selected"; ?>><?php echo $rs; ?></option>
                  <?php } ?>
                </select>
                <button class="update" type="submit" name="update_return">Update</button>
              </form>
            </td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Gift Cards</h2>
  <div class="box">
    <?php if (count($giftCards) == 0) { ?>
      <p class="empty">No gift cards yet.</p>
    <?php } else { ?>
      <table>
        <tr><th>Code</th><th>From</th><th>To</th><th>Balance</th><th>Status</th><th>Action</th></tr>
        <?php foreach ($giftCards as $i => $g) { ?>
          <tr>
            <td><b><?php echo htmlspecialchars($g["code"]); ?></b></td>
            <td><?php echo htmlspecialchars($g["from"]); ?></td>
            <td><?php echo htmlspecialchars($g["to"]); ?></td>
            <td>₹<?php echo number_format($g["balance"]); ?></td>
            <td><span class="status"><?php echo htmlspecialchars($g["status"]); ?></span></td>
            <td>
              <?php if (stripos($g["status"], "active") === false) { ?>
                <form method="post">
                  <input type="hidden" name="gift_index" value="<?php echo $i; ?>">
                  <button class="update" type="submit" name="activate_gift">Activate</button>
                </form>
              <?php } else { ?>
                Active
              <?php } ?>
            </td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Customer Messages</h2>
  <div class="box">
    <?php if (count($messages) == 0) { ?>
      <p class="empty">No customer messages yet.</p>
    <?php } else { ?>
      <table>
        <tr><th>Name</th><th>Mobile</th><th>Subject</th><th>Message</th><th>Date</th></tr>
        <?php foreach (array_reverse($messages) as $m) { ?>
          <tr>
            <td><?php echo htmlspecialchars($m["name"]); ?></td>
            <td><?php echo htmlspecialchars($m["mobile"]); ?></td>
            <td><?php echo htmlspecialchars($m["subject"]); ?></td>
            <td><?php echo htmlspecialchars($m["message"]); ?></td>
            <td><?php echo htmlspecialchars($m["date"]); ?></td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Customers</h2>
  <div class="box">
    <?php if (count($customers) == 0) { ?>
      <p class="empty">No customers registered yet.</p>
    <?php } else { ?>
      <table>
        <tr><th>Name</th><th>Email</th><th>Mobile</th><th>Joined</th></tr>
        <?php foreach ($customers as $c) { ?>
          <tr>
            <td><?php echo htmlspecialchars($c["name"]); ?></td>
            <td><?php echo htmlspecialchars($c["email"]); ?></td>
            <td><?php echo htmlspecialchars($c["mobile"]); ?></td>
            <td><?php echo htmlspecialchars($c["date"]); ?></td>
          </tr>
        <?php } ?>
      </table>
    <?php } ?>
  </div>
</div>

<div class="section">
  <h2>Customer Reviews</h2>
  <div class="box">
    <?php if (count($reviews) == 0) { ?>
      <p class="empty">No reviews yet.</p>
    <?php } ?>
    <?php foreach ($reviews as $r) { ?>
      <div class="review">
        <b><?php echo htmlspecialchars($r["name"]); ?></b>
        <span class="r-stars"><?php echo str_repeat("★", (int)$r["rating"]); ?></span>
        <small>for <?php echo htmlspecialchars(isset($r["design"]) ? $r["design"] : (isset($r["product"]) ? $r["product"] : "")); ?>
        (<?php echo htmlspecialchars($r["date"]); ?>)</small>
        <p><?php echo htmlspecialchars(isset($r["review"]) ? $r["review"] : (isset($r["text"]) ? $r["text"] : "")); ?></p>
      </div>
    <?php } ?>
  </div>
</div>

<div class="quick">
  <a href="admin.php?export=1">Export Orders (Excel)</a>
  <button onclick="window.print()">Download Report (PDF)</button>
  <a href="index.php">View Website</a>
  <a href="collections.php">Collections</a>
  <a href="customer/products.php">Customer Products</a>
</div>

<?php include "footer.php"; ?>

</body>
</html>