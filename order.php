<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* Design received from the collection */
$design = isset($_GET["design"]) ? $_GET["design"] : "Custom Design";
$photoFile = "boutique_photos/" . strtolower(str_replace(" ", "_", $design)) . ".jpg";
if (!file_exists($photoFile)) $photoFile = "boutique_photos/logo.jpg";

/* Fabric list from the folder */
$fabricPhotos = glob("boutique_photos/*fabric*.jpg");
$fabrics = [];
foreach ($fabricPhotos as $fp) {
    $fabrics[] = ucwords(str_replace("_", " ", basename($fp, ".jpg")));
}

$neckStyles = ["Round Neck", "V Neck", "Sweetheart Neck", "Boat Neck", "High Neck", "Deep Back"];
$sleeveStyles = ["Sleeveless", "Short Sleeve", "Elbow Sleeve", "Full Sleeve", "Puff Sleeve", "Cape Sleeve"];
$workStyles = ["Plain", "Embroidery", "Mirror Work", "Sequin Work", "Lace Border", "Heavy Work"];

$expectedDate = date("d-m-Y", strtotime("+10 days"));
$success = "";
$orderId = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $orderId = "ELORA" . date("dmy") . rand(100, 999);
    $order = [
        "order_id" => $orderId,
        "design" => $_POST["design"],
        "name" => $_POST["name"],
        "mobile" => $_POST["mobile"],
        "address" => $_POST["address"],
        "fabric" => $_POST["fabric"],
        "neck" => $_POST["neck"],
        "sleeve" => $_POST["sleeve"],
        "work" => $_POST["work"],
        "bust" => $_POST["bust"],
        "waist" => $_POST["waist"],
        "hip" => $_POST["hip"],
        "shoulder" => $_POST["shoulder"],
        "sleeve_length" => $_POST["sleeve_length"],
        "dress_length" => $_POST["dress_length"],
        "note" => $_POST["note"],
        "expected_delivery" => $expectedDate,
        "status" => "Order Placed",
        "date" => date("d-m-Y H:i")
    ];
    file_put_contents("orders.txt", json_encode($order) . PHP_EOL, FILE_APPEND);

    header("Location: order_success.php?order_id=" . urlencode($orderId));
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Order & Measurement</title>
<style>
  * { margin:0; padding:0; box-sizing:border-box; }
  body { font-family:Georgia, serif; background:ivory; color:darkslategray; }
  a { text-decoration:none; color:inherit; }
  header {
    display:flex; justify-content:space-between; align-items:center;
    padding:12px 5%; background:ivory; border-bottom:2px solid darkgoldenrod;
    position:sticky; top:0; z-index:10;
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
  .wrap {
    display:flex; gap:35px; justify-content:center; align-items:flex-start;
    padding:40px 5% 65px; flex-wrap:wrap;
  }
  .design-box {
    background:white; border:1px solid burlywood; border-radius:18px;
    overflow:hidden; width:300px; text-align:center;
  }
  .design-box img { width:100%; height:380px; object-fit:cover; display:block; }
  .design-box .body { padding:20px; }
  .design-box h3 { color:maroon; margin-bottom:8px; }
  .design-box p { color:dimgray; font-size:14px; line-height:1.7; }
  .design-box .date {
    margin-top:14px; background:antiquewhite; color:maroon;
    border-radius:12px; padding:12px; font-size:14px;
  }
  form {
    background:white; border:1px solid burlywood; border-radius:18px;
    padding:32px; width:560px; max-width:100%;
  }
  form h3 { color:maroon; font-size:21px; margin:22px 0 14px; }
  form h3:first-child { margin-top:0; }
  .row { display:flex; gap:16px; flex-wrap:wrap; }
  .field { flex:1; min-width:160px; margin-bottom:16px; }
  label { display:block; font-size:14px; color:sienna; margin-bottom:7px; }
  input, select, textarea {
    width:100%; padding:12px 16px; border:1px solid burlywood;
    border-radius:12px; font-family:Georgia, serif; font-size:15px;
    background:ivory; outline:none;
  }
  input:focus, select:focus, textarea:focus { border-color:darkgoldenrod; }
  textarea { resize:vertical; min-height:70px; }
  .guide {
    background:antiquewhite; border:1px dashed darkgoldenrod;
    border-radius:12px; padding:14px 18px; font-size:13px;
    color:maroon; line-height:1.8; margin-bottom:8px;
  }
  .submit {
    width:100%; background:maroon; color:white; border:none;
    padding:15px; border-radius:30px; font-size:17px;
    font-family:Georgia, serif; cursor:pointer; margin-top:12px; transition:0.3s;
  }
  .submit:hover { background:darkgoldenrod; }
  .stages { max-width:900px; margin:0 auto 65px; padding:0 5%; text-align:center; }
  .stages h3 { color:maroon; margin-bottom:20px; font-size:22px; }
  .stage-list { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
  .stage {
    background:white; border:1px dashed darkgoldenrod; color:maroon;
    border-radius:14px; padding:13px 20px; font-size:14px;
  }
  .stage b { color:darkgoldenrod; margin-right:6px; }
  @media (max-width:800px) {
    header { flex-direction:column; gap:12px; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
    form { padding:24px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>Order & <span>Measurement</span></h1>
  <p>Give your measurements online — we stitch it only for you</p>
</div>

<div class="wrap">
  <div class="design-box">
    <img src="<?php echo $photoFile; ?>" alt="<?php echo htmlspecialchars($design); ?>">
    <div class="body">
      <h3><?php echo htmlspecialchars($design); ?></h3>
      <p>First order 10% OFF — code <b>FIRST10</b></p>
      <div class="date">Expected Delivery<br><b><?php echo $expectedDate; ?></b></div>
    </div>
  </div>

  <form method="post">
    <input type="hidden" name="design" value="<?php echo htmlspecialchars($design); ?>">

    <h3>Your Details</h3>
    <div class="row">
      <div class="field">
        <label>Your Name *</label>
        <input type="text" name="name" placeholder="Enter your name" required>
      </div>
      <div class="field">
        <label>Mobile Number *</label>
        <input type="tel" name="mobile" placeholder="Enter mobile number" required>
      </div>
    </div>
    <div class="field">
      <label>Address</label>
      <textarea name="address" placeholder="Enter your address"></textarea>
    </div>

    <h3>Choose Fabric & Style</h3>
    <div class="field">
      <label>Fabric</label>
      <select name="fabric">
        <option>My Own Fabric</option>
        <?php foreach ($fabrics as $fabric) { ?>
          <option><?php echo htmlspecialchars($fabric); ?></option>
        <?php } ?>
      </select>
    </div>
    <div class="row">
      <div class="field">
        <label>Neck Style</label>
        <select name="neck">
          <?php foreach ($neckStyles as $neck) { ?>
            <option><?php echo $neck; ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="field">
        <label>Sleeve Style</label>
        <select name="sleeve">
          <?php foreach ($sleeveStyles as $sleeve) { ?>
            <option><?php echo $sleeve; ?></option>
          <?php } ?>
        </select>
      </div>
      <div class="field">
        <label>Work</label>
        <select name="work">
          <?php foreach ($workStyles as $work) { ?>
            <option><?php echo $work; ?></option>
          <?php } ?>
        </select>
      </div>
    </div>

    <h3>Your Measurements (inch)</h3>
    <div class="guide">
      Measurement Guide: Keep the tape slightly loose, not too tight.
      Write all measurements in inches.
    </div>
    <div class="row">
      <div class="field">
        <label>Bust</label>
        <input type="number" step="0.5" name="bust" placeholder="36">
      </div>
      <div class="field">
        <label>Waist</label>
        <input type="number" step="0.5" name="waist" placeholder="30">
      </div>
      <div class="field">
        <label>Hip</label>
        <input type="number" step="0.5" name="hip" placeholder="38">
      </div>
    </div>
    <div class="row">
      <div class="field">
        <label>Shoulder</label>
        <input type="number" step="0.5" name="shoulder" placeholder="14">
      </div>
      <div class="field">
        <label>Sleeve Length</label>
        <input type="number" step="0.5" name="sleeve_length" placeholder="10">
      </div>
      <div class="field">
        <label>Dress Length</label>
        <input type="number" step="0.5" name="dress_length" placeholder="42">
      </div>
    </div>

    <div class="field">
      <label>Any Note</label>
      <textarea name="note" placeholder="Colour, fitting or anything else..."></textarea>
    </div>

    <button class="submit" type="submit">Place Order</button>
  </form>
</div>

<div class="stages">
  <h3>Order Tracking Stages</h3>
  <div class="stage-list">
    <div class="stage"><b>1</b>Order Placed</div>
    <div class="stage"><b>2</b>Cutting</div>
    <div class="stage"><b>3</b>Stitching</div>
    <div class="stage"><b>4</b>Finishing</div>
    <div class="stage"><b>5</b>Ready</div>
    <div class="stage"><b>6</b>Out for Delivery</div>
    <div class="stage"><b>7</b>Delivered</div>
  </div>
</div>

<?php include "footer.php"; ?>

</body>
</html>