<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* Take all photos from the folder automatically */
$photos = glob("boutique_photos/*.jpg");
sort($photos);

$designs = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;

    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));

    /* Decide the category from the file name */
    if (strpos($file, "fabric") !== false) {
        $category = "Fabric"; $price = 450;
    } elseif (strpos($file, "blouse") !== false) {
        $category = "Blouse"; $price = 800;
    } elseif (strpos($file, "saree") !== false) {
        $category = "Saree"; $price = 1800;
    } elseif (strpos($file, "lehenga") !== false || strpos($file, "poshak") !== false) {
        $category = "Lehenga"; $price = 3200;
    } elseif (strpos($file, "gown") !== false || strpos($file, "dress") !== false) {
        $category = "Gown"; $price = 2500;
    } else {
        $category = "Kurti / Set"; $price = 1500;
    }

    $designs[] = [
        "name" => $name,
        "photo" => $photo,
        "file" => $file,
        "category" => $category,
        "price" => $price
    ];
}

$categories = ["All", "Saree", "Lehenga", "Blouse", "Gown", "Kurti / Set", "Fabric"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Shop Collection</title>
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
  .bag { background:maroon; color:white; border-radius:20px; padding:8px 18px; font-size:14px; }
  .bag-bar { text-align:center; padding:16px 5% 0; }
  .title { text-align:center; padding:50px 20px 10px; }
  .title .line { width:70px; height:3px; background:darkgoldenrod; margin:0 auto 18px; border-radius:5px; }
  .title h1 { font-size:42px; color:maroon; }
  .title h1 span { color:darkgoldenrod; }
  .title p { color:dimgray; font-style:italic; margin-top:10px; }
  .tools { text-align:center; padding:28px 5% 8px; }
  .tools input, .tools select {
    padding:12px 20px; border:1px solid darkgoldenrod; border-radius:30px;
    font-family:Georgia, serif; font-size:15px; background:white; outline:none;
  }
  .tools input { width:300px; max-width:90%; }
  .tools select { margin-left:10px; cursor:pointer; }
  .filters { margin-top:20px; display:flex; gap:12px; flex-wrap:wrap; justify-content:center; }
  .filters button {
    background:white; color:maroon; border:1px solid darkgoldenrod;
    padding:9px 24px; border-radius:25px; font-family:Georgia, serif;
    font-size:14px; cursor:pointer; transition:0.3s;
  }
  .filters button:hover, .filters button.active { background:maroon; color:white; }
  .count { text-align:center; color:sienna; margin:24px 0 4px; font-size:14px; letter-spacing:1px; }
  .grid { display:flex; flex-wrap:wrap; gap:24px; justify-content:center; padding:26px 5% 65px; }
  .card {
    background:white; width:255px; border-radius:18px; overflow:hidden;
    border:1px solid burlywood; transition:0.3s;
  }
  .card:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .card .photo { position:relative; display:block; }
  .card img { width:100%; height:320px; object-fit:cover; display:block; }
  .card .cat {
    position:absolute; top:12px; left:12px; background:maroon; color:white;
    font-size:12px; padding:5px 14px; border-radius:15px; letter-spacing:1px;
  }
  .card .heart {
    position:absolute; top:10px; right:12px; background:white; color:lightgray;
    border:none; width:36px; height:36px; border-radius:50%;
    font-size:18px; cursor:pointer; transition:0.3s; z-index:2;
    display:flex; align-items:center; justify-content:center;
  }
  .card .heart:hover { color:crimson; }
  .card .body { padding:18px; }
  .card h3 { color:maroon; font-size:18px; margin-bottom:7px; }
  .card .stars { color:darkgoldenrod; font-size:14px; margin-bottom:9px; }
  .card .price { font-size:17px; color:darkslategray; margin-bottom:15px; }
  .card .price small { color:dimgray; font-size:12px; }
  .card .buttons { display:flex; gap:10px; }
  .card .order {
    flex:1; text-align:center; background:maroon; color:white;
    padding:11px 0; border-radius:25px; font-size:14px; transition:0.3s;
  }
  .card .order:hover { background:darkgoldenrod; }
  .card .add {
    flex:1; background:white; color:maroon; border:1px solid darkgoldenrod;
    padding:11px 0; border-radius:25px; font-size:14px;
    font-family:Georgia, serif; cursor:pointer; transition:0.3s;
  }
  .card .add:hover { background:antiquewhite; }
  .empty { display:none; text-align:center; color:dimgray; padding:40px; font-style:italic; }
  @media (max-width:800px) {
    header { flex-direction:column; gap:12px; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:32px; }
    .tools select { margin:12px 0 0; }
    .card { width:100%; max-width:330px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="bag-bar">
  <a class="bag" href="add_to_cart.php">Bag (<span id="bagCount">0</span>)</a>
</div>

<div class="title">
  <div class="line"></div>
  <h1>Shop <span>Collection</span></h1>
  <p>Choose your design — we stitch it to your measurements</p>
</div>

<div class="tools">
  <input type="text" id="search" placeholder="Search design or fabric..." onkeyup="filterDesigns()">
  <select id="sort" onchange="sortDesigns()">
    <option value="name">Sort: Name</option>
    <option value="low">Price: Low to High</option>
    <option value="high">Price: High to Low</option>
  </select>
  <div class="filters">
    <?php foreach ($categories as $cat) { ?>
      <button onclick="setCategory('<?php echo $cat; ?>', this)"
        <?php if ($cat == "All") echo 'class="active"'; ?>>
        <?php echo $cat; ?>
      </button>
    <?php } ?>
  </div>
</div>

<div class="count"><span id="showCount"><?php echo count($designs); ?></span> designs & fabrics</div>

<div class="grid" id="grid">
  <?php foreach ($designs as $index => $design) { ?>
    <div class="card" data-category="<?php echo $design["category"]; ?>"
         data-name="<?php echo strtolower($design["name"]); ?>"
         data-price="<?php echo $design["price"]; ?>">
      <div style="position:relative;">
        <a class="photo" href="product_details.php?id=<?php echo $index; ?>">
          <img src="<?php echo $design["photo"]; ?>" alt="<?php echo $design["name"]; ?>">
          <div class="cat"><?php echo $design["category"]; ?></div>
        </a>
        <a class="heart" href="wishlist.php?add=<?php echo urlencode($design["file"]); ?>" title="Add to Wishlist">♥</a>
      </div>
      <div class="body">
        <a href="product_details.php?id=<?php echo $index; ?>">
          <h3><?php echo $design["name"]; ?></h3>
        </a>
        <div class="stars">★★★★★</div>
        <div class="price">₹<?php echo number_format($design["price"]); ?>
          <small><?php echo ($design["category"] == "Fabric") ? "/ metre" : "stitching"; ?></small>
        </div>
        <div class="buttons">
          <a class="order" href="order.php?design=<?php echo urlencode($design["name"]); ?>">Order</a>
          <button class="add" onclick="addToBag()">Add to Bag</button>
        </div>
      </div>
    </div>
  <?php } ?>
</div>

<div class="empty" id="empty">No design found. Try another search.</div>

<?php include "footer.php"; ?>

<script>
var currentCategory = "All";
var bag = 0;
function setCategory(cat, btn) {
  currentCategory = cat;
  var buttons = document.querySelectorAll(".filters button");
  for (var i = 0; i < buttons.length; i++) buttons[i].classList.remove("active");
  btn.classList.add("active");
  filterDesigns();
}
function filterDesigns() {
  var search = document.getElementById("search").value.toLowerCase();
  var cards = document.querySelectorAll(".card");
  var shown = 0;
  for (var i = 0; i < cards.length; i++) {
    var matchCat = (currentCategory == "All" || cards[i].dataset.category == currentCategory);
    var matchName = cards[i].dataset.name.indexOf(search) !== -1;
    cards[i].style.display = (matchCat && matchName) ? "block" : "none";
    if (matchCat && matchName) shown++;
  }
  document.getElementById("showCount").innerHTML = shown;
  document.getElementById("empty").style.display = (shown == 0) ? "block" : "none";
}
function sortDesigns() {
  var sortBy = document.getElementById("sort").value;
  var grid = document.getElementById("grid");
  var cards = Array.prototype.slice.call(grid.querySelectorAll(".card"));
  cards.sort(function(a, b) {
    if (sortBy == "low") return a.dataset.price - b.dataset.price;
    if (sortBy == "high") return b.dataset.price - a.dataset.price;
    return a.dataset.name.localeCompare(b.dataset.name);
  });
  for (var i = 0; i < cards.length; i++) grid.appendChild(cards[i]);
}
function addToBag() {
  bag++;
  document.getElementById("bagCount").innerHTML = bag;
}
</script>

</body>
</html>