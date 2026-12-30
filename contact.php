<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* Add your own details here */
$boutiqueAddress = "Bhavnagar, Gujarat";
$boutiquePhone = "7567731121";
$boutiqueEmail = "";   /* For example elora@gmail.com */
$whatsappNumber = "917567731121";

$success = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $message = [
        "name" => trim($_POST["name"]),
        "mobile" => trim($_POST["mobile"]),
        "subject" => trim($_POST["subject"]),
        "message" => trim($_POST["message"]),
        "date" => date("d-m-Y H:i")
    ];
    file_put_contents("messages.txt", json_encode($message) . PHP_EOL, FILE_APPEND);
    $success = "Thank you! Your message has been sent. We will reply soon.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Contact Us</title>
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
  .info { width:380px; max-width:100%; }
  .info-card {
    background:white; border:1px solid burlywood; border-radius:18px;
    padding:28px; margin-bottom:20px; text-align:center; transition:0.3s;
  }
  .info-card:hover { transform:translateY(-5px); box-shadow:0 12px 25px lightgray; }
  .info-card .icon { font-size:28px; color:darkgoldenrod; margin-bottom:12px; }
  .info-card h3 { color:maroon; margin-bottom:9px; font-size:20px; }
  .info-card p { color:dimgray; line-height:1.8; font-size:15px; }
  .info-card a { color:maroon; font-weight:bold; }
  .whatsapp-btn {
    display:block; background:seagreen; color:white; text-align:center;
    padding:16px; border-radius:30px; font-size:16px; transition:0.3s;
  }
  .whatsapp-btn:hover { background:darkgreen; }
  form {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:36px; width:560px; max-width:100%;
    box-shadow:0 12px 30px lightgray;
  }
  form h2 { color:maroon; text-align:center; margin-bottom:8px; }
  form .small { text-align:center; color:dimgray; font-style:italic; margin-bottom:22px; }
  label { display:block; font-size:14px; color:sienna; margin:15px 0 7px; }
  input, select, textarea {
    width:100%; padding:13px 16px; border:1px solid burlywood;
    border-radius:12px; background:ivory; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  input:focus, select:focus, textarea:focus { border-color:darkgoldenrod; }
  textarea { resize:vertical; min-height:110px; }
  .submit {
    width:100%; background:maroon; color:white; border:none;
    padding:15px; border-radius:30px; font-size:16px;
    font-family:Georgia, serif; cursor:pointer; margin-top:24px; transition:0.3s;
  }
  .submit:hover { background:darkgoldenrod; }
  .success {
    background:honeydew; border:1px solid darkseagreen; color:darkgreen;
    border-radius:12px; padding:15px; text-align:center; margin-bottom:20px;
  }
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
  <h1>Contact <span>Us</span></h1>
  <p>We would love to hear from you</p>
</div>

<div class="wrap">
  <div class="info">
    <div class="info-card">
      <div class="icon">✦</div>
      <h3>Visit Us</h3>
      <p>ELORA Designer Boutique<br><?php echo $boutiqueAddress; ?></p>
    </div>
    <div class="info-card">
      <div class="icon">✦</div>
      <h3>Call Us</h3>
      <p>
        <?php if ($boutiquePhone != "") { ?>
          <a href="tel:<?php echo $boutiquePhone; ?>"><?php echo $boutiquePhone; ?></a><br>
        <?php } ?>
        Monday to Saturday<br>10:00 AM to 8:00 PM
      </p>
    </div>
    <div class="info-card">
      <div class="icon">✦</div>
      <h3>Email Us</h3>
      <p>
        <?php if ($boutiqueEmail != "") { ?>
          <a href="mailto:<?php echo $boutiqueEmail; ?>"><?php echo $boutiqueEmail; ?></a>
        <?php } else { ?>
          Send us a message using the form
        <?php } ?>
      </p>
    </div>
    <?php if ($whatsappNumber != "") { ?>
      <a class="whatsapp-btn" target="_blank"
         href="https://wa.me/<?php echo $whatsappNumber; ?>?text=<?php echo urlencode("Hello ELORA, I have a question."); ?>">
        Chat on WhatsApp
      </a>
    <?php } ?>
  </div>

  <form method="post">
    <h2>Send a Message</h2>
    <p class="small">Ask about a design, order or measurement</p>

    <?php if ($success != "") { ?>
      <div class="success">✓ <?php echo $success; ?></div>
    <?php } ?>

    <label>Your Name *</label>
    <input type="text" name="name" placeholder="Enter your name" required>

    <label>Mobile Number *</label>
    <input type="tel" name="mobile" placeholder="Enter mobile number" required>

    <label>Subject</label>
    <select name="subject">
      <option>Design Question</option>
      <option>Order Question</option>
      <option>Measurement Help</option>
      <option>Fabric Question</option>
      <option>Return / Alteration</option>
      <option>Other</option>
    </select>

    <label>Your Message *</label>
    <textarea name="message" placeholder="Write your message..." required></textarea>

    <button class="submit" type="submit">Send Message</button>
  </form>
</div>

<?php include "footer.php"; ?>

</body>
</html>