<?php
session_start();
$boutiqueName = "ELORA";
$tagline = "Elegance in Every Thread";
$message = "";

/* Read trials */
function readTrials() {
    $trials = [];
    if (file_exists("trials.txt")) {
        foreach (file("trials.txt") as $line) {
            $t = json_decode($line, true);
            if ($t) $trials[] = $t;
        }
    }
    return $trials;
}
function saveTrials($trials) {
    $fp = fopen("trials.txt", "w");
    foreach ($trials as $t) fwrite($fp, json_encode($t) . "\n");
    fclose($fp);
}

$trials = readTrials();

/* Book trial */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["book_trial"])) {
    $trial = [
        "id" => "TRIAL" . time(),
        "name" => trim($_POST["name"]),
        "mobile" => trim($_POST["mobile"]),
        "order_id" => trim($_POST["order_id"]),
        "date" => $_POST["date"],
        "time" => $_POST["time"],
        "note" => trim($_POST["note"]),
        "fitting_note" => "",
        "status" => "Booked"
    ];
    $trials[] = $trial;
    saveTrials($trials);
    $message = "Your trial is booked for " . date("d-m-Y", strtotime($trial["date"])) . " at " . $trial["time"] . ". Trial ID: " . $trial["id"];
}

/* Cancel trial */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["cancel_trial"])) {
    foreach ($trials as $i => $t) {
        if ($t["id"] == $_POST["trial_id"]) $trials[$i]["status"] = "Cancelled";
    }
    saveTrials($trials);
    $message = "Trial cancelled.";
}

/* Reschedule trial */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["reschedule_trial"])) {
    foreach ($trials as $i => $t) {
        if ($t["id"] == $_POST["trial_id"]) {
            $trials[$i]["date"] = $_POST["new_date"];
            $trials[$i]["time"] = $_POST["new_time"];
            $trials[$i]["status"] = "Booked";
        }
    }
    saveTrials($trials);
    $message = "Trial rescheduled.";
}

/* Admin: status + fitting note */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["admin_save"])) {
    foreach ($trials as $i => $t) {
        if ($t["id"] == $_POST["trial_id"]) {
            $trials[$i]["status"] = $_POST["status"];
            $trials[$i]["fitting_note"] = trim($_POST["fitting_note"]);
        }
    }
    saveTrials($trials);
    $message = "Trial updated.";
}

$searchMobile = "";
if (isset($_POST["search_mobile"])) $searchMobile = trim($_POST["search_mobile"]);
elseif (isset($_SESSION["mobile"])) $searchMobile = trim($_SESSION["mobile"]);

$today = date("Y-m-d");
$tomorrow = date("Y-m-d", strtotime("+1 day"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Trial Appointment - ELORA</title>
<style>
body{font-family:Verdana,sans-serif;background:floralwhite;color:darkslategray;margin:0}
.box{width:800px;margin:30px auto;background:white;border:1px solid burlywood;padding:25px}
.box h1,.box h2{color:maroon;text-align:center}
.box label{display:block;margin-top:15px;font-weight:bold}
.box input,.box select,.box textarea{width:100%;padding:10px;margin-top:5px;border:1px solid burlywood;box-sizing:border-box}
.box button{background:maroon;color:white;border:0;padding:10px 20px;margin-top:15px;cursor:pointer}
.msg{background:honeydew;color:darkgreen;padding:10px;text-align:center}
.trial{border:1px solid burlywood;background:ivory;padding:15px;margin-top:15px}
.reminder{background:mistyrose;border:1px solid burlywood;padding:10px;margin-top:10px;color:maroon;font-weight:bold}
.wa{display:inline-block;background:seagreen;color:white;text-decoration:none;padding:10px 18px;margin-top:10px}
.small input,.small select{width:auto;display:inline-block}
</style>
</head>
<body>

<?php include "header.php"; ?>

<div class="box">
<h1>Trial Appointment</h1>

<?php if ($message != "") { ?>
<p class="msg"><?php echo $message; ?></p>
<?php } ?>

<form method="post">
<label>Full Name</label>
<input type="text" name="name" required>
<label>Mobile Number</label>
<input type="text" name="mobile" required>
<label>Order ID (if any)</label>
<input type="text" name="order_id">
<label>Trial Date</label>
<input type="date" name="date" min="<?php echo $today; ?>" required>
<label>Trial Time</label>
<select name="time">
<option>11:00 AM</option><option>12:00 PM</option><option>1:00 PM</option>
<option>3:00 PM</option><option>4:00 PM</option><option>5:00 PM</option>
<option>6:00 PM</option><option>7:00 PM</option>
</select>
<label>Note</label>
<textarea name="note" rows="3"></textarea>
<button type="submit" name="book_trial">Book Trial</button>
</form>

<h2>My Trial</h2>
<form method="post">
<label>Enter Mobile Number</label>
<input type="text" name="search_mobile" value="<?php echo htmlspecialchars($searchMobile); ?>">
<button type="submit">Show My Trial</button>
</form>

<?php
$found = 0;
foreach (array_reverse($trials) as $t) {
    if ($searchMobile == "" || $t["mobile"] != $searchMobile) continue;
    $found++;
?>
<div class="trial">
<b>Trial ID:</b> <?php echo htmlspecialchars($t["id"]); ?><br>
<b>Name:</b> <?php echo htmlspecialchars($t["name"]); ?><br>
<b>Date:</b> <?php echo date("d-m-Y", strtotime($t["date"])); ?> | <b>Time:</b> <?php echo htmlspecialchars($t["time"]); ?><br>
<b>Status:</b> <?php echo htmlspecialchars($t["status"]); ?><br>
<?php if (!empty($t["fitting_note"])) { ?>
<b>Fitting Note:</b> <?php echo htmlspecialchars($t["fitting_note"]); ?><br>
<?php } ?>

<?php if ($t["status"] == "Booked" && $t["date"] == $today) { ?>
<p class="reminder">Reminder: Your trial is TODAY at <?php echo htmlspecialchars($t["time"]); ?>.</p>
<?php } elseif ($t["status"] == "Booked" && $t["date"] == $tomorrow) { ?>
<p class="reminder">Reminder: Your trial is TOMORROW at <?php echo htmlspecialchars($t["time"]); ?>.</p>
<?php } ?>

<?php if ($t["status"] == "Booked") { ?>
<form method="post" class="small">
<input type="hidden" name="trial_id" value="<?php echo htmlspecialchars($t["id"]); ?>">
<input type="date" name="new_date" min="<?php echo $today; ?>" required>
<select name="new_time">
<option>11:00 AM</option><option>12:00 PM</option><option>1:00 PM</option>
<option>3:00 PM</option><option>4:00 PM</option><option>5:00 PM</option>
<option>6:00 PM</option><option>7:00 PM</option>
</select>
<button type="submit" name="reschedule_trial">Reschedule</button>
<button type="submit" name="cancel_trial">Cancel Trial</button>
</form>
<a class="wa" target="_blank" href="https://wa.me/91<?php echo htmlspecialchars($t["mobile"]); ?>?text=<?php echo urlencode("Hello " . $t["name"] . ", your ELORA trial is booked on " . date("d-m-Y", strtotime($t["date"])) . " at " . $t["time"] . ". Trial ID: " . $t["id"]); ?>">Send WhatsApp Confirmation</a>
<?php } ?>
</div>
<?php } ?>
<?php if ($searchMobile != "" && $found == 0) { ?>
<p align="center">No trial found for this mobile number.</p>
<?php } ?>

<h2>All Trials (Admin)</h2>
<?php if (count($trials) == 0) { ?>
<p align="center">No trials booked yet.</p>
<?php } ?>
<?php foreach (array_reverse($trials) as $t) { ?>
<div class="trial">
<b><?php echo htmlspecialchars($t["name"]); ?></b> | <?php echo htmlspecialchars($t["mobile"]); ?><br>
<b>Date:</b> <?php echo date("d-m-Y", strtotime($t["date"])); ?> | <b>Time:</b> <?php echo htmlspecialchars($t["time"]); ?> | <b>Status:</b> <?php echo htmlspecialchars($t["status"]); ?>
<form method="post">
<input type="hidden" name="trial_id" value="<?php echo htmlspecialchars($t["id"]); ?>">
<label>Status</label>
<select name="status">
<option <?php if($t["status"]=="Booked") echo "selected"; ?>>Booked</option>
<option <?php if($t["status"]=="Done") echo "selected"; ?>>Done</option>
<option <?php if($t["status"]=="Cancelled") echo "selected"; ?>>Cancelled</option>
</select>
<label>Fitting Note</label>
<textarea name="fitting_note" rows="2"><?php echo htmlspecialchars($t["fitting_note"] ?? ""); ?></textarea>
<button type="submit" name="admin_save">Save</button>
</form>
</div>
<?php } ?>

</div>

<?php include "footer.php"; ?>

</body>
</html>