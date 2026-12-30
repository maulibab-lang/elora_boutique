<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$stitchingPrices = [
"Blouse" => 800,
"Saree Blouse with Lining" => 1000,
"Kurti" => 1200,
"Dress" => 1800,
"Chaniya Choli" => 2500,
"Gown" => 3000,
"Rajputi Poshak" => 3500,
"Bridal Outfit" => 5000
];

$fabricPrices = [
"No Fabric (Own Fabric)" => 0,
"Cotton" => 250,
"Rayon" => 300,
"Georgette" => 350,
"Silk" => 600,
"Velvet" => 700,
"Net" => 400
];

$result = null;
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["calculate"])) {
    $design = $_POST["design"];
    $fabric = $_POST["fabric"];
    $metres = floatval($_POST["metres"]);
    $urgent = isset($_POST["urgent"]);
    $coupon = strtoupper(trim($_POST["coupon"]));

    $stitching = $stitchingPrices[$design];
    $fabricCost = $fabricPrices[$fabric] * $metres;
    $total = $stitching + $fabricCost;

    $urgentCharge = 0;
    if ($urgent) {
        $urgentCharge = round($total * 0.20);
        $total += $urgentCharge;
    }

    $discount = 0;
    if ($coupon == "ELORA10") {
        $discount = round($total * 0.10);
        $total -= $discount;
    }

    $result = [
        "design" => $design,
        "stitching" => $stitching,
        "fabric" => $fabric,
        "metres" => $metres,
        "fabricCost" => $fabricCost,
        "urgentCharge" => $urgentCharge,
        "discount" => $discount,
        "total" => $total
    ];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Price Calculator - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:650px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px}
.box h1{color:maroon;text-align:center}
.box label{display:block;margin-top:15px;font-weight:bold}
.box input,.box select{width:100%;padding:10px;margin-top:5px;border:1px solid burlywood;box-sizing:border-box}
.box button{background:maroon;color:white;border:0;padding:12px 25px;margin-top:20px;cursor:pointer}
.result{border:1px solid burlywood;background:ivory;padding:18px;margin-top:22px;line-height:1.8}
.total{color:maroon;font-size:22px;font-weight:bold}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Price Calculator</h1>

<form method="post">
<label>Design Type</label>
<select name="design">
<?php foreach ($stitchingPrices as $name => $price) { ?>
<option><?php echo $name; ?></option>
<?php } ?>
</select>

<label>Fabric</label>
<select name="fabric">
<?php foreach ($fabricPrices as $name => $price) { ?>
<option><?php echo $name; ?></option>
<?php } ?>
</select>

<label>Fabric Metres</label>
<input type="number" name="metres" step="0.5" min="0" value="2">

<label><input type="checkbox" name="urgent" style="width:auto"> Urgent Order (+20%)</label>

<label>Coupon Code (ELORA10 = 10% Off)</label>
<input type="text" name="coupon">

<button type="submit" name="calculate">Calculate Price</button>
</form>

<?php if ($result) { ?>
<div class="result">
<b>Design:</b> <?php echo $result["design"]; ?><br>
<b>Stitching:</b> ₹<?php echo $result["stitching"]; ?><br>
<b>Fabric:</b> <?php echo $result["fabric"]; ?> (<?php echo $result["metres"]; ?> metre) = ₹<?php echo $result["fabricCost"]; ?><br>
<?php if ($result["urgentCharge"] > 0) { ?>
<b>Urgent Charge:</b> ₹<?php echo $result["urgentCharge"]; ?><br>
<?php } ?>
<?php if ($result["discount"] > 0) { ?>
<b>Coupon Discount:</b> - ₹<?php echo $result["discount"]; ?><br>
<?php } ?>
<span class="total">Total: ₹<?php echo $result["total"]; ?></span>
</div>
<?php } ?>

</div>

<?php include "footer.php"; ?>

</body>
</html>