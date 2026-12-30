<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$mobile = "";
if (isset($_SESSION["mobile"])) $mobile = trim($_SESSION["mobile"]);
elseif (isset($_GET["mobile"])) $mobile = trim($_GET["mobile"]);

$message = "";

/* Read users */
function readUsers() {
    $users = [];
    if (file_exists("users.txt")) {
        foreach (file("users.txt") as $line) {
            $u = json_decode($line, true);
            if ($u) $users[] = $u;
        }
    }
    return $users;
}

/* Find this customer */
$users = readUsers();
$customer = null;
foreach ($users as $u) {
    if (isset($u["mobile"]) && $u["mobile"] == $mobile) {
        $customer = $u;
        break;
    }
}

/* Save profile changes */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["save_profile"])) {
    $newName = trim($_POST["name"]);
    $newMobile = trim($_POST["mobile"]);
    $newAddress = trim($_POST["address"]);

    $found = false;
    foreach ($users as $i => $u) {
        if (isset($u["mobile"]) && $u["mobile"] == $mobile) {
            $users[$i]["name"] = $newName;
            $users[$i]["mobile"] = $newMobile;
            $users[$i]["address"] = $newAddress;
            $customer = $users[$i];
            $found = true;
            break;
        }
    }
    if (!$found) {
        $customer = ["name" => $newName, "mobile" => $newMobile, "address" => $newAddress];
        $users[] = $customer;
    }

    $fp = fopen("users.txt", "w");
    foreach ($users as $u) {
        fwrite($fp, json_encode($u) . "\n");
    }
    fclose($fp);

    $_SESSION["mobile"] = $newMobile;
    $_SESSION["user_name"] = $newName;
    $mobile = $newMobile;
    $message = "Profile saved successfully.";
}

/* My orders count */
$myOrders = [];
if (file_exists("orders.txt")) {
    foreach (file("orders.txt") as $line) {
        $o = json_decode($line, true);
        if ($o && isset($o["mobile"]) && $o["mobile"] == $mobile) {
            $myOrders[] = $o;
        }
    }
}

$name = $customer["name"] ?? ($_SESSION["user_name"] ?? "");
$address = $customer["address"] ?? "";
?>
<!DOCTYPE html>
<html>
<head>
<title>Customer Profile - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:700px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px}
h1{color:maroon;text-align:center}
h2{color:maroon}
label{display:block;margin-top:15px;font-weight:bold}
input,textarea{width:100%;padding:10px;margin-top:5px;border:1px solid burlywood;box-sizing:border-box}
button{background:maroon;color:white;border:0;padding:12px 25px;margin-top:20px;cursor:pointer}
.msg{background:honeydew;color:darkgreen;padding:10px;text-align:center}
.links{text-align:center;margin-top:20px}
.links a{color:maroon;text-decoration:none;margin:0 10px;font-weight:bold}
.order{border:1px solid burlywood;padding:12px;margin-top:10px;background:ivory}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Customer Profile</h1>

<?php if ($message != "") { ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<?php if ($mobile == "") { ?>
<p align="center">Please login first to see your profile.</p>
<p class="links"><a href="login.php">Login</a></p>
<?php } else { ?>

<form method="post">
<label>Full Name</label>
<input type="text" name="name" value="<?php echo htmlspecialchars($name); ?>" required>

<label>Mobile Number</label>
<input type="text" name="mobile" value="<?php echo htmlspecialchars($mobile); ?>" required>

<label>Address</label>
<textarea name="address" rows="3"><?php echo htmlspecialchars($address); ?></textarea>

<button type="submit" name="save_profile">Save Profile</button>
</form>

<h2>My Orders (<?php echo count($myOrders); ?>)</h2>

<?php if (count($myOrders) == 0) { ?>
<p>No orders yet.</p>
<?php } else { ?>
<?php foreach (array_reverse($myOrders) as $o) { ?>
<div class="order">
<b>Order ID:</b> <?php echo htmlspecialchars($o["order_id"] ?? ""); ?><br>
<b>Design:</b> <?php echo htmlspecialchars($o["design"] ?? ""); ?><br>
<b>Status:</b> <?php echo htmlspecialchars($o["status"] ?? "Order Placed"); ?>
</div>
<?php } ?>
<?php } ?>

<p class="links">
<a href="my_orders.php">My Orders</a> |
<a href="wishlist.php">Wishlist</a> |
<a href="collections.php">Collections</a>
</p>

<?php } ?>
</div>

<?php include "footer.php"; ?>

</body>
</html>