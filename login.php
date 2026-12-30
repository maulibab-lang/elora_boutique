<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* Admin login - change these to your own */
$adminEmail = "admin@elora.com";
$adminPassword = "admin123";

$message = "";
$error = "";

/* Logout */
if (isset($_GET["logout"])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* Register */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["register"])) {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $mobile = trim($_POST["mobile"]);
    $password = $_POST["password"];

    $exists = false;
    if (file_exists("users.txt")) {
        foreach (file("users.txt") as $line) {
            $u = json_decode($line, true);
            if ($u && $u["email"] == $email) $exists = true;
        }
    }
    if ($exists) {
        $error = "This email is already registered. Please login.";
    } else {
        $user = [
            "name" => $name,
            "email" => $email,
            "mobile" => $mobile,
            "password" => password_hash($password, PASSWORD_DEFAULT),
            "date" => date("d-m-Y")
        ];
        file_put_contents("users.txt", json_encode($user) . PHP_EOL, FILE_APPEND);
        $_SESSION["user_name"] = $name;
        $_SESSION["user_email"] = $email;
        $_SESSION["mobile"] = $mobile;
        header("Location: index.php");
        exit;
    }
}

/* Login */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["login"])) {
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if ($email == $adminEmail && $password == $adminPassword) {
        $_SESSION["admin"] = true;
        $_SESSION["user_name"] = "Admin";
        header("Location: admin.php");
        exit;
    }

    $found = null;
    if (file_exists("users.txt")) {
        foreach (file("users.txt") as $line) {
            $u = json_decode($line, true);
            if ($u && $u["email"] == $email) $found = $u;
        }
    }
    if ($found && password_verify($password, $found["password"])) {
        $_SESSION["user_name"] = $found["name"];
        $_SESSION["user_email"] = $found["email"];
        $_SESSION["mobile"] = isset($found["mobile"]) ? $found["mobile"] : "";
        header("Location: index.php");
        exit;
    } else {
        $error = "Wrong email or password. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Login</title>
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
  .wrap {
    display:flex; gap:45px; justify-content:center; align-items:center;
    padding:60px 5% 70px; flex-wrap:wrap;
    background:linear-gradient(to bottom, antiquewhite, ivory);
  }
  .side { text-align:center; max-width:360px; }
  .side img.photo {
    width:300px; height:410px; object-fit:cover;
    border-radius:160px 160px 18px 18px; border:4px solid white;
    outline:2px dashed darkgoldenrod; outline-offset:10px;
  }
  .side h2 { color:maroon; font-size:30px; margin-top:28px; }
  .side p { color:dimgray; font-style:italic; margin-top:10px; line-height:1.8; }
  .box {
    background:white; border:1px solid burlywood; border-radius:20px;
    padding:36px; width:440px; max-width:100%;
    box-shadow:0 12px 30px lightgray;
  }
  .box .logo-big {
    width:76px; height:76px; border-radius:50%; object-fit:cover;
    border:3px solid darkgoldenrod; display:block; margin:0 auto 14px;
  }
  .box h1 { text-align:center; color:maroon; font-size:30px; }
  .box .small { text-align:center; color:dimgray; font-style:italic; margin:8px 0 24px; }
  .tabs { display:flex; gap:10px; margin-bottom:24px; }
  .tabs button {
    flex:1; padding:12px; border-radius:25px; cursor:pointer;
    font-family:Georgia, serif; font-size:15px; transition:0.3s;
    background:white; color:maroon; border:1px solid darkgoldenrod;
  }
  .tabs button.active { background:maroon; color:white; }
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
  .welcome {
    background:honeydew; border:1px solid darkseagreen; color:darkgreen;
    border-radius:12px; padding:16px; text-align:center; line-height:2;
  }
  .welcome a { color:maroon; font-weight:bold; }
  #registerForm { display:none; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .side img.photo { width:260px; height:360px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="wrap">
  <div class="side">
    <img class="photo" src="boutique_photos/purple_velvet_bridal_lehenga.jpg" alt="ELORA Design">
    <h2>Welcome to ELORA</h2>
    <p>Your design. Your measurements.<br>Stitched only for you.</p>
  </div>

  <div class="box">
    <img class="logo-big" src="boutique_photos/logo.jpg" alt="ELORA Logo">
    <h1>ELORA</h1>
    <p class="small">Elegance in Every Thread</p>

    <?php if (isset($_SESSION["user_name"])) { ?>
      <div class="welcome">
        Welcome, <b><?php echo htmlspecialchars($_SESSION["user_name"]); ?></b>!<br>
        <a href="index.php">Go to Home →</a><br>
        <a href="my_orders.php">My Orders →</a><br>
        <a href="login.php?logout=1">Logout</a>
      </div>
    <?php } else { ?>

      <?php if ($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
      <?php } ?>

      <div class="tabs">
        <button id="loginTab" class="active" onclick="showForm('login')">Login</button>
        <button id="registerTab" onclick="showForm('register')">Register</button>
      </div>

      <form id="loginForm" method="post">
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>
        <label>Password</label>
        <input type="password" name="password" placeholder="Enter your password" required>
        <button class="submit" type="submit" name="login">Login</button>
      </form>

      <form id="registerForm" method="post">
        <label>Your Name</label>
        <input type="text" name="name" placeholder="Enter your name" required>
        <label>Email Address</label>
        <input type="email" name="email" placeholder="Enter your email" required>
        <label>Mobile Number</label>
        <input type="tel" name="mobile" placeholder="Enter mobile number" required>
        <label>Create Password</label>
        <input type="password" name="password" placeholder="Create a password" required>
        <button class="submit" type="submit" name="register">Create Account</button>
      </form>

    <?php } ?>
  </div>
</div>

<?php include "footer.php"; ?>

<script>
function showForm(which) {
  document.getElementById("loginForm").style.display = (which == "login") ? "block" : "none";
  document.getElementById("registerForm").style.display = (which == "register") ? "block" : "none";
  document.getElementById("loginTab").classList.toggle("active", which == "login");
  document.getElementById("registerTab").classList.toggle("active", which == "register");
}
</script>

</body>
</html>