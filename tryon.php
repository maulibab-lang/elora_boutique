<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

$photos = glob("boutique_photos/*.jpg");
sort($photos);
$designs = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg" || strpos($file, "fabric") !== false) continue;
    $designs[] = [
        "name" => ucwords(str_replace("_", " ", basename($file, ".jpg"))),
        "image" => $file
    ];
}
$selected = isset($_GET["design"]) ? $_GET["design"] : $designs[0]["image"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Virtual Try-On</title>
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
  .stage {
    position:relative; width:380px; height:540px; max-width:100%;
    background:white; border:1px solid burlywood; border-radius:18px; overflow:hidden;
  }
  .stage .myphoto {
    position:absolute; inset:0; width:100%; height:100%;
    object-fit:cover; display:none;
  }
  .stage .placeholder {
    position:absolute; inset:0; display:flex; align-items:center;
    justify-content:center; text-align:center; color:dimgray;
    font-style:italic; padding:30px; line-height:1.8;
  }
  .stage .dress {
    position:absolute; width:230px; left:75px; top:90px;
    border-radius:16px; cursor:move; opacity:0.92;
    box-shadow:0 10px 25px lightgray; user-select:none;
  }
  .panel {
    background:white; border:1px solid burlywood; border-radius:18px;
    padding:30px; width:420px; max-width:100%;
  }
  .panel h3 { color:maroon; font-size:21px; margin:20px 0 13px; }
  .panel h3:first-child { margin-top:0; }
  label { display:block; font-size:14px; color:sienna; margin:14px 0 7px; }
  select, input[type="file"] {
    width:100%; padding:12px 15px; border:1px solid burlywood;
    border-radius:12px; background:ivory; font-family:Georgia, serif;
    font-size:15px; outline:none;
  }
  input[type="range"] { width:100%; accent-color:maroon; }
  .btn {
    display:block; width:100%; text-align:center; background:maroon;
    color:white; padding:15px; border-radius:30px; font-size:16px;
    margin-top:22px; transition:0.3s;
  }
  .btn:hover { background:darkgoldenrod; }
  .note { color:dimgray; font-size:13px; line-height:1.8; margin-top:16px; font-style:italic; }
  @media (max-width:800px) {
    header { flex-direction:column; gap:12px; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:31px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="title">
  <div class="line"></div>
  <h1>Virtual <span>Try-On</span></h1>
  <p>Choose a design, upload your photo, and see the dress on you</p>
</div>

<div class="wrap">
  <div class="stage" id="stage">
    <div class="placeholder" id="placeholder">
      Upload your photo first,<br>then the design will appear on your photo
    </div>
    <img class="myphoto" id="myPhoto" alt="Your Photo">
    <img class="dress" id="dress"
         src="boutique_photos/<?php echo htmlspecialchars($selected); ?>"
         alt="Design">
  </div>

  <div class="panel">
    <h3>1. Choose a Design</h3>
    <form method="get">
      <select name="design" onchange="this.form.submit()">
        <?php foreach ($designs as $d) { ?>
          <option value="<?php echo $d["image"]; ?>"
            <?php if ($d["image"] == $selected) echo "selected"; ?>>
            <?php echo htmlspecialchars($d["name"]); ?>
          </option>
        <?php } ?>
      </select>
    </form>

    <h3>2. Upload Your Photo</h3>
    <input type="file" accept="image/*" onchange="uploadPhoto(event)">

    <h3>3. Adjust the Dress</h3>
    <label>Dress Size</label>
    <input type="range" min="120" max="360" value="230" oninput="changeSize(this.value)">
    <label>Up / Down</label>
    <input type="range" min="0" max="380" value="90" oninput="moveY(this.value)">
    <label>Left / Right</label>
    <input type="range" min="0" max="260" value="75" oninput="moveX(this.value)">
    <label>Dress Light / Dark</label>
    <input type="range" min="40" max="100" value="92" oninput="changeOpacity(this.value)">

    <p class="note">You can also drag the dress with your mouse to move it.</p>

    <a class="btn" href="order.php?design=<?php echo urlencode(ucwords(str_replace("_", " ", basename($selected, ".jpg")))); ?>">
      Order This Design
    </a>
  </div>
</div>

<?php include "footer.php"; ?>

<script>
var dress = document.getElementById("dress");
function uploadPhoto(event) {
  var img = document.getElementById("myPhoto");
  img.src = URL.createObjectURL(event.target.files[0]);
  img.style.display = "block";
  document.getElementById("placeholder").style.display = "none";
}
function changeSize(v) { dress.style.width = v + "px"; }
function moveY(v) { dress.style.top = v + "px"; }
function moveX(v) { dress.style.left = v + "px"; }
function changeOpacity(v) { dress.style.opacity = v / 100; }
var dragging = false, startX, startY, dressX, dressY;
dress.addEventListener("mousedown", function(e) {
  dragging = true;
  startX = e.clientX; startY = e.clientY;
  dressX = dress.offsetLeft; dressY = dress.offsetTop;
  e.preventDefault();
});
document.addEventListener("mousemove", function(e) {
  if (!dragging) return;
  dress.style.left = (dressX + e.clientX - startX) + "px";
  dress.style.top = (dressY + e.clientY - startY) + "px";
});
document.addEventListener("mouseup", function() { dragging = false; });
</script>

</body>
</html>