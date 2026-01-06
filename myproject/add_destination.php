<?php
session_start();
include 'db.php';

// Only employees can access (assuming all employees can add destinations)
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    echo "Access denied!";
    exit();
}

$message = "";

// Handle form submission
if (isset($_POST['add'])) {
    $country = trim($_POST['country']);
    $city    = trim($_POST['city']);
    $duration= trim($_POST['duration']);
    $price   = floatval($_POST['base_price']);

    if ($country && $city && $duration && $price > 0) {
        $stmt = $conn->prepare("INSERT INTO Destination (Country, City, Duration, BasePrice) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("sssd", $country, $city, $duration, $price);
        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Destination added successfully!</p>";
        } else {
            $message = "<p class='error'>❌ Failed to add destination.</p>";
        }
    } else {
        $message = "<p class='error'>⚠ All fields are required and price must be > 0.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Destination | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="decor.css"> <!-- Make sure decor.css is in same folder -->
<style>
/* Extra overrides to ensure white background for this page */
body {
    background: #ffffff;  /* White background */
}

.container {
    max-width: 600px;
    margin: 40px auto;
    padding: 20px 30px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

h1 { text-align:center; margin-bottom:25px; color:#333; }

form label {
    font-weight:bold;
    display:block;
    margin-top:15px;
}

form input {
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:16px;
}

button {
    margin-top:25px;
    width:100%;
    padding:12px;
    font-size:18px;
    background:#1e90ff;
    color:#fff;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

button:hover {
    background:#0d6efd;
}

.success { text-align:center; color:green; font-weight:bold; margin-bottom:15px; }
.error { text-align:center; color:red; font-weight:bold; margin-bottom:15px; }
.topbar a { margin-left:10px; }
</style>
</head>
<body>

<header class="topbar">
    <h2>Travel Tour & Enjoy</h2>
    <div>
        <a href="dashboard.php">Dashboard</a> | 
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="container">
    <h1>Add Destination</h1>

    <?= $message ?>

    <form method="POST">
        <label>Country</label>
        <input type="text" name="country" required>

        <label>City</label>
        <input type="text" name="city" required>

        <label>Duration (e.g., 3 days 2 nights)</label>
        <input type="text" name="duration" required>

        <label>Base Price (৳)</label>
        <input type="number" name="base_price" min="1" step="0.01" required>

        <button type="submit" name="add">Add Destination</button>
    </form>
</div>

</body>
</html>



