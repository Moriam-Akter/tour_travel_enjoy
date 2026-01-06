<?php
session_start();
include 'db.php';

// ✅ Only employees can access
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    echo "Access denied!";
    exit();
}

$message = "";

// Handle form submission
if (isset($_POST['add'])) {
    $country = trim($_POST['country']);
    $city = trim($_POST['city']);
    $duration = trim($_POST['duration']);
    $price = floatval($_POST['price']);

    if ($country && $city && $duration && $price > 0) {
        $stmt = $conn->prepare("INSERT INTO Destination (Country, City, Duration, BasePrice) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $country, $city, $duration, $price);
        if ($stmt->execute()) {
            $message = "<p style='color:green; font-weight:bold;'>✅ Destination added successfully</p>";
        } else {
            $message = "<p style='color:red; font-weight:bold;'>❌ Failed to add destination</p>";
        }
    } else {
        $message = "<p style='color:red; font-weight:bold;'>⚠ All fields are required</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Destination | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="style.css/decor.css">
<style>
body{ font-family:Arial,sans-serif; background:#f0f4f8; margin:0; }
.topbar{ background:#1e90ff; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.topbar a{ color:#fff; text-decoration:none; font-weight:bold; margin-left:10px; }
.page{ max-width:600px; margin:30px auto; background:#fff; padding:20px; border-radius:12px; }
form label{ font-weight:bold; display:block; margin-top:15px; }
form input{ width:100%; padding:10px; margin-top:5px; border-radius:6px; border:1px solid #ccc; font-size:16px; }
button{ margin-top:25px; width:100%; padding:12px; font-size:18px; background:#1e90ff; color:#fff; border:none; border-radius:8px; cursor:pointer; }
button:hover{ background:#0d6efd; }
</style>
</head>
<body>

<header class="topbar">
    <h2>Travel Tour & Enjoy</h2>
    <div><a href="manage_destinations.php">Back</a> | <a href="logout.php">Logout</a></div>
</header>

<div class="page">
    <h1>Add New Destination</h1>
    <?= $message ?>
    <form method="POST">
        <label>Country</label>
        <input type="text" name="country" required>

        <label>City</label>
        <input type="text" name="city" required>

        <label>Duration</label>
        <input type="text" name="duration" placeholder="e.g., 3 days 2 nights" required>

        <label>Base Price</label>
        <input type="number" name="price" step="0.01" required>

        <button type="submit" name="add">Add Destination</button>
    </form>
</div>

</body>
</html>










