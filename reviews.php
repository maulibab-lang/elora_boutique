<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
$message = "";

/* Save review */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["add_review"])) {
    $review = [
        "name" => trim($_POST["name"]),
        "design" => trim($_POST["design"]),
        "rating" => intval($_POST["rating"]),
        "text" => trim($_POST["text"]),
        "date" => date("d-m-Y")
    ];
    file_put_contents("reviews.txt", json_encode($review) . "\n", FILE_APPEND);
    $message = "Thank you! Your review has been added.";
}

/* Read reviews */
$reviews = [];
if (file_exists("reviews.txt")) {
    foreach (file("reviews.txt") as $line) {
        $r = json_decode($line, true);
        if ($r) $reviews[] = $r;
    }
}
$reviews = array_reverse($reviews);

/* Designs list */
$photos = glob("boutique_photos/*.jpg");
sort($photos);
?>
<!DOCTYPE html>
<html>
<head>
<title>Reviews - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:750px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px}
.box h1,.box h2{color:maroon;text-align:center}
.box label{display:block;margin-top:15px;font-weight:bold}
.box input,.box select,.box textarea{width:100%;padding:10px;margin-top:5px;border:1px solid burlywood;box-sizing:border-box}
.box button{background:maroon;color:white;border:0;padding:12px 25px;margin-top:20px;cursor:pointer}
.msg{background:honeydew;color:darkgreen;padding:10px;text-align:center}
.review{border:1px solid burlywood;background:ivory;padding:15px;margin-top:15px}
.stars{color:darkgoldenrod;font-size:20px}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Customer Reviews</h1>

<?php if ($message != "") { ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<form method="post">
<label>Your Name</label>
<input type="text" name="name" required>

<label>Design</label>
<select name="design">
<?php foreach ($photos as $photo) {
    $file = basename($photo);
    if ($file == "logo.jpg" || strpos($file, "fabric") !== false) continue;
    $name = ucwords(str_replace("_", " ", basename($file, ".jpg")));
?>
<option><?php echo $name; ?></option>
<?php } ?>
</select>

<label>Rating</label>
<select name="rating">
<option value="5">★★★★★ Excellent</option>
<option value="4">★★★★ Very Good</option>
<option value="3">★★★ Good</option>
<option value="2">★★ Average</option>
<option value="1">★ Poor</option>
</select>

<label>Your Review</label>
<textarea name="text" rows="4" required></textarea>

<button type="submit" name="add_review">Add Review</button>
</form>

<h2>All Reviews (<?php echo count($reviews); ?>)</h2>

<?php if (count($reviews) == 0) { ?>
<p align="center">No reviews yet. Be the first to write one.</p>
<?php } ?>

<?php foreach ($reviews as $r) { ?>
<div class="review">
<b><?php echo htmlspecialchars($r["name"]); ?></b>
<span class="stars"><?php echo str_repeat("★", intval($r["rating"])); ?></span><br>
<b>Design:</b> <?php echo htmlspecialchars($r["design"]); ?><br>
<?php echo htmlspecialchars($r["text"]); ?><br>
<small><?php echo htmlspecialchars($r["date"]); ?></small>
</div>
<?php } ?>

</div>

<?php include "footer.php"; ?>

</body>
</html>