<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
$message = "";

/* Upload customer photo */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["upload_photo"])) {
    if (!is_dir("gallery_photos")) mkdir("gallery_photos");

    $fileName = time() . "_" . basename($_FILES["photo"]["name"]);
    $target = "gallery_photos/" . $fileName;

    if (move_uploaded_file($_FILES["photo"]["tmp_name"], $target)) {
        $item = [
            "name" => trim($_POST["name"]),
            "design" => trim($_POST["design"]),
            "photo" => $target,
            "date" => date("d-m-Y")
        ];
        file_put_contents("gallery.txt", json_encode($item) . "\n", FILE_APPEND);
        $message = "Your photo has been added to the gallery.";
    } else {
        $message = "Photo upload failed. Please try again.";
    }
}

/* Read gallery */
$items = [];
if (file_exists("gallery.txt")) {
    foreach (file("gallery.txt") as $line) {
        $g = json_decode($line, true);
        if ($g) $items[] = $g;
    }
}
$items = array_reverse($items);
?>
<!DOCTYPE html>
<html>
<head>
<title>Customer Gallery - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:900px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px}
.box h1,.box h2{color:maroon;text-align:center}
.box label{display:block;margin-top:15px;font-weight:bold}
.box input{width:100%;padding:10px;margin-top:5px;border:1px solid burlywood;box-sizing:border-box}
.box button{background:maroon;color:white;border:0;padding:12px 25px;margin-top:20px;cursor:pointer}
.msg{background:honeydew;color:darkgreen;padding:10px;text-align:center}
.grid{text-align:center}
.card{display:inline-block;width:250px;margin:12px;border:1px solid burlywood;background:ivory;padding:10px;vertical-align:top}
.card img{width:100%;height:300px;object-fit:cover}
.card b{color:maroon}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Customer Gallery</h1>
<p align="center">Our happy customers in ELORA designs.</p>

<?php if ($message != "") { ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<form method="post" enctype="multipart/form-data">
<label>Your Name</label>
<input type="text" name="name" required>
<label>Design Name</label>
<input type="text" name="design" required>
<label>Your Photo</label>
<input type="file" name="photo" accept="image/*" required>
<button type="submit" name="upload_photo">Add My Photo</button>
</form>

<h2>Gallery (<?php echo count($items); ?>)</h2>

<?php if (count($items) == 0) { ?>
<p align="center">No photos yet. Be the first to add yours.</p>
<?php } ?>

<div class="grid">
<?php foreach ($items as $g) { ?>
<div class="card">
<img src="<?php echo htmlspecialchars($g["photo"]); ?>">
<br><b><?php echo htmlspecialchars($g["name"]); ?></b><br>
<?php echo htmlspecialchars($g["design"]); ?><br>
<small><?php echo htmlspecialchars($g["date"]); ?></small>
</div>
<?php } ?>
</div>

</div>

<?php include "footer.php"; ?>

</body>
</html>