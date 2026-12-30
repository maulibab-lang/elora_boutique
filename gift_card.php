<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
$amounts = [500, 1000, 1500, 2000, 3000, 5000];

$success = "";
$giftCode = "";
$balanceResult = "";

function readGiftCards() {
    $cards = [];
    if (file_exists("gift_cards.txt")) {
        foreach (file("gift_cards.txt") as $line) {
            $c = json_decode($line, true);
            if ($c) $cards[] = $c;
        }
    }
    return $cards;
}

/* Buy a gift card */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["buy"])) {
    $giftCode = "ELORA-GIFT-" . strtoupper(substr(md5(uniqid()), 0, 6));
    $card = [
        "code" => $giftCode,
        "amount" => (int)$_POST["amount"],
        "balance" => (int)$_POST["amount"],
        "from" => trim($_POST["from_name"]),
        "to" => trim($_POST["to_name"]),
        "mobile" => trim($_POST["mobile"]),
        "message" => trim($_POST["message"]),
        "status" => "Pending Activation",
        "date" => date("d-m-Y")
    ];
    file_put_contents("gift_cards.txt", json_encode($card) . PHP_EOL, FILE_APPEND);
    $success = "Gift card created! Please complete the payment at the boutique or on WhatsApp to activate it.";
}

/* Check balance */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["check"])) {
    $code = strtoupper(trim($_POST["gift_code"]));
    $found = null;
    foreach (readGiftCards() as $c) {
        if (strtoupper($c["code"]) == $code) $found = $c;
    }
    if ($found) {
        $balanceResult = "Gift Card " . $found["code"] . " — Balance ₹" .
            number_format($found["balance"]) . " (" . $found["status"] . ")";
    } else {
        $balanceResult = "Gift card not found. Please check the code.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Gift Cards</title>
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
  .wrap {
    display:flex; gap:35px; justify-content:center; align-items:flex-start;
    padding:40px 5% 65px; flex-wrap:wrap;
  }
  .gift-card {
    width:420px; max-width:100%; border-radius:22px; padding:36px;
    background:linear-gradient(135deg, maroon, sienna);
    color:ivory; box-shadow:0 16px 35px lightgray; position:relative; overflow:hidden;
  }
  .gift-card img {
    width:70px; height:70px; border-radius:50%; object-fit:cover;
    border:2px solid gold; margin-bottom:16px;
  }
  .gift-card .name { font-size:28px; letter-spacing:6px; color:gold; }
  .gift-card .tag { font-style:italic; color:wheat; margin:6px 0 30px; }
  .gift-card .amount { font-size:42px; font-weight:bold; }
  .gift-card .code { letter-spacing:2px; margin-top:26px; color:wheat; }
  .gift-card .note { font-size:13px; color:wheat; margin-top:8px; }
  form {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:36px; width:520px; max-width:100%;
    box-shadow:0 12px 30px lightgray;
  }
  form h2 { color:maroon; text-align:center; margin-bottom:8px; }
  form .small { text-align:center; color:dimgray; font-style:italic; margin-bottom:22px; }
  label { display:block; font-size:14px; color:sienna; margin:15px 0 7px; }
  input, textarea {
    width:100%; padding:13px 16px; border:1px solid burlywood;
    border-radius:12px; background:ivory; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  input:focus, textarea:focus { border-color:darkgoldenrod; }
  textarea { resize:vertical; min-height:80px; }
  .amounts { display:flex; gap:10px; flex-wrap:wrap; margin-top:6px; }
  .amounts label {
    margin:0; background:white; border:1px solid darkgoldenrod; color:maroon;
    padding:11px 20px; border-radius:25px; cursor:pointer; font-size:15px;
  }
  .submit {
    width:100%; background:maroon; color:white; border:none;
    padding:15px; border-radius:30px; font-size:16px;
    font-family:Georgia, serif; cursor:pointer; margin-top:24px; transition:0.3s;
  }
  .submit:hover { background:darkgoldenrod; }
  .success {
    background:honeydew; border:1px solid darkseagreen; color:darkgreen;
    border-radius:12px; padding:16px; text-align:center; margin-bottom:20px; line-height:1.8;
  }
  .check-box {
    max-width:900px; margin:0 auto 65px; padding:0 5%;
  }
  .check-box .inner {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:32px; text-align:center;
  }
  .check-box h2 { color:maroon; margin-bottom:8px; }
  .check-box p { color:dimgray; font-style:italic; margin-bottom:20px; }
  .check-row { display:flex; gap:12px; justify-content:center; flex-wrap:wrap; }
  .check-row input { width:320px; max-width:100%; }
  .check-row button {
    background:maroon; color:white; border:none; padding:13px 32px;
    border-radius:30px; font-family:Georgia, serif; font-size:15px;
    cursor:pointer; transition:0.3s;
  }
  .check-row button:hover { background:darkgoldenrod; }
  .balance { margin-top:20px; color:maroon; font-size:17px; }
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
  <h1>Gift <span>Cards</span></h1>
  <p>Gift elegance to someone you love</p>
</div>

<div class="wrap">
  <div class="gift-card">
    <img src="boutique_photos/logo.jpg" alt="ELORA Logo">
    <div class="name">ELORA</div>
    <div class="tag">Elegance in Every Thread</div>
    <div class="amount">Gift Card</div>
    <div class="code"><?php echo ($giftCode != "") ? $giftCode : "ELORA-GIFT-XXXXXX"; ?></div>
    <div class="note">Use this card for any design, fabric or stitching at ELORA.</div>
  </div>

  <form method="post">
    <h2>Buy a Gift Card</h2>
    <p class="small">Choose an amount and write a sweet message</p>

    <?php if ($success != "") { ?>
      <div class="success">✓ <?php echo $success; ?><br>
        Your Gift Card Code: <b><?php echo $giftCode; ?></b></div>
    <?php } ?>

    <label>Choose Amount</label>
    <div class="amounts">
      <?php foreach ($amounts as $amount) { ?>
        <label>
          <input type="radio" name="amount" value="<?php echo $amount; ?>"
            <?php if ($amount == 1000) echo "checked"; ?>>
          ₹<?php echo number_format($amount); ?>
        </label>
      <?php } ?>
    </div>

    <label>Your Name *</label>
    <input type="text" name="from_name" placeholder="Enter your name" required>

    <label>Gift For *</label>
    <input type="text" name="to_name" placeholder="Enter their name" required>

    <label>Mobile Number *</label>
    <input type="tel" name="mobile" placeholder="Enter mobile number" required>

    <label>Your Message</label>
    <textarea name="message" placeholder="Write a sweet message..."></textarea>

    <button class="submit" type="submit" name="buy">Buy Gift Card</button>
  </form>
</div>

<div class="check-box">
  <div class="inner">
    <h2>Check Gift Card Balance</h2>
    <p>Enter your gift card code</p>
    <form method="post" class="check-row" style="box-shadow:none; padding:0; width:auto;">
      <input type="text" name="gift_code" placeholder="ELORA-GIFT-XXXXXX" required>
      <button type="submit" name="check">Check Balance</button>
    </form>
    <?php if ($balanceResult != "") { ?>
      <p class="balance"><?php echo htmlspecialchars($balanceResult); ?></p>
    <?php } ?>
  </div>
</div>

<?php include "footer.php"; ?>

</body>
</html>