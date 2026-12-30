<?php
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";

/* All designs from the folder */
$photos = glob("boutique_photos/*.jpg");
sort($photos);

$products = [];
foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg") continue;
    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));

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

    $products[] = [
        "name" => $name, "category" => $category,
        "price" => $price, "image" => $file
    ];
}

/* Festival collections */
$festivals = [
    ["Diwali Collection", "Bright and beautiful outfits for the festival of lights", ["saree", "lehenga", "gown"]],
    ["Navratri Collection", "Colourful chaniya choli and festive sets for garba nights", ["poshak", "lehenga", "sharara"]],
    ["Wedding Collection", "Bridal lehengas and rich sarees for your special day", ["bridal", "velvet", "mirror"]],
    ["Rakhi Collection", "Sweet and simple outfits for Raksha Bandhan", ["kurti", "dress", "saree"]],
    ["Eid Collection", "Elegant sharara sets and graceful festive wear", ["sharara", "gown", "cape"]]
];

function festivalDesigns($products, $keywords) {
    $list = [];
    foreach ($products as $index => $p) {
        if ($p["category"] == "Fabric") continue;
        $file = strtolower($p["image"]);
        foreach ($keywords as $word) {
            if (strpos($file, $word) !== false) {
                $list[] = ["id" => $index, "product" => $p];
                break;
            }
        }
        if (count($list) == 4) break;
    }
    return $list;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $boutiqueName; ?> | Festival Collection</title>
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
  .offer { background:maroon; color:wheat; text-align:center; padding:9px; font-size:14px; letter-spacing:1px; }
  .title { text-align:center; padding:50px 20px 10px; }
  .title .line { width:70px; height:3px; background:darkgoldenrod; margin:0 auto 18px; border-radius:5px; }
  .title h1 { font-size:42px; color:maroon; }
  .title h1 span { color:darkgoldenrod; }
  .title p { color:dimgray; font-style:italic; margin-top:10px; }
  .jump { display:flex; gap:12px; flex-wrap:wrap; justify-content:center; padding:28px 5% 5px; }
  .jump a {
    background:white; color:maroon; border:1px solid darkgoldenrod;
    padding:10px 24px; border-radius:25px; font-size:14px; transition:0.3s;
  }
  .jump a:hover { background:maroon; color:white; }
  section { padding:55px 5% 15px; text-align:center; }
  section.alt { background:antiquewhite; }
  section h2 { font-size:33px; color:maroon; }
  section h2 span { color:darkgoldenrod; }
  section .small { color:dimgray; margin:8px 0 36px; font-style:italic; }
  .grid { display:flex; gap:22px; flex-wrap:wrap; justify-content:center; padding-bottom:45px; }
  .card {
    background:white; width:255px; border-radius:18px; overflow:hidden;
    border:1px solid burlywood; transition:0.3s; text-align:left; position:relative;
  }
  .card:hover { transform:translateY(-7px); box-shadow:0 12px 25px lightgray; }
  .card img { width:100%; height:320px; object-fit:cover; display:block; }
  .card .tag {
    position:absolute; top:12px; left:12px; background:darkgoldenrod; color:white;
    font-size:12px; padding:5px 14px; border-radius:15px; letter-spacing:1px;
  }
  .card .body { padding:18px; }
  .card h3 { color:maroon; font-size:18px; margin-bottom:7px; }
  .card .stars { color:darkgoldenrod; font-size:14px; margin-bottom:9px; }
  .card .price { font-size:17px; margin-bottom:15px; }
  .card .price small { color:dimgray; font-size:12px; }
  .card .buttons { display:flex; gap:10px; }
  .card .order {
    flex:1; text-align:center; background:maroon; color:white;
    padding:11px 0; border-radius:25px; font-size:14px; transition:0.3s;
  }
  .card .order:hover { background:darkgoldenrod; }
  .card .tryon {
    flex:1; text-align:center; background:white; color:maroon;
    border:1px solid darkgoldenrod; padding:11px 0; border-radius:25px;
    font-size:14px; transition:0.3s;
  }
  .card .tryon:hover { background:antiquewhite; }
  @media (max-width:800px) {
    header { flex-direction:column; }
    nav a { margin:0 7px; font-size:14px; }
    .title h1 { font-size:32px; }
    .card { width:100%; max-width:330px; }
  }
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="offer">Festival Offer — First order 10% OFF, code FIRST10</div>

<div class="title">
  <div class="line"></div>
  <h1>Festival <span>Collection</span></h1>
  <p>Special outfits for every celebration</p>
</div>

<div class="jump">
  <?php foreach ($festivals as $festival) { ?>
    <a href="#<?php echo strtolower(str_replace(" ", "-", $festival[0])); ?>"><?php echo $festival[0]; ?></a>
  <?php } ?>
</div>

<?php foreach ($festivals as $i => $festival) { ?>
  <?php $designs = festivalDesigns($products, $festival[2]); ?>
  <section class="<?php echo ($i % 2 == 1) ? "alt" : ""; ?>"
           id="<?php echo strtolower(str_replace(" ", "-", $festival[0])); ?>">
    <h2><?php echo $festival[0]; ?></h2>
    <p class="small"><?php echo $festival[1]; ?></p>
    <div class="grid">
      <?php foreach ($designs as $item) { ?>
        <div class="card">
          <div class="tag"><?php echo $item["product"]["category"]; ?></div>
          <a href="product_details.php?id=<?php echo $item["id"]; ?>">
            <img src="boutique_photos/<?php echo htmlspecialchars($item["product"]["image"]); ?>"
                 alt="<?php echo htmlspecialchars($item["product"]["name"]); ?>">
          </a>
          <div class="body">
            <a href="product_details.php?id=<?php echo $item["id"]; ?>">
              <h3><?php echo htmlspecialchars($item["product"]["name"]); ?></h3>
            </a>
            <div class="stars">★★★★★</div>
            <div class="price">₹<?php echo number_format($item["product"]["price"]); ?> <small>stitching</small></div>
            <div class="buttons">
              <a class="order" href="order.php?design=<?php echo urlencode($item["product"]["name"]); ?>">Order</a>
              <a class="tryon" href="tryon.php?design=<?php echo urlencode($item["product"]["image"]); ?>">Try-On</a>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
  </section>
<?php } ?>

<?php include "footer.php"; ?>

</body>
</html>