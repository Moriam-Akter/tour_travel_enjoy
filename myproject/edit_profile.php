<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ✅ Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Include database connection
include 'db.php';

// 🔐 Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['user_id'];
$message = "";

/* 🔄 Fetch current user data */
$stmt = $conn->prepare("SELECT Name, Email, Number, Address FROM user WHERE UserID=?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    die("User not found");
}

/* ✏️ Handle update */
if (isset($_POST['update'])) {

    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $number  = trim($_POST['number']);
    $address = trim($_POST['address']);

    if ($name && $email && $number && $address) {

        $stmt = $conn->prepare("
            UPDATE user 
            SET Name=?, Email=?, Number=?, Address=? 
            WHERE UserID=?
        ");
        $stmt->bind_param("ssssi", $name, $email, $number, $address, $userID);

        if ($stmt->execute()) {
            $message = "<p class='success'>✅ Profile updated successfully</p>";

            // Refresh data after update
            $stmt = $conn->prepare("SELECT Name, Email, Number, Address FROM user WHERE UserID=?");
            $stmt->bind_param("i", $userID);
            $stmt->execute();
            $user = $stmt->get_result()->fetch_assoc();
        } else {
            $message = "<p class='error'>❌ Update failed</p>";
        }

    } else {
        $message = "<p class='error'>⚠ All fields are required</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Profile | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="style.css/decor.css">

<style>
body{
    font-family: Arial, sans-serif;
    background:#f0f4f8;
    margin:0;
}
.topbar{
    background:#1e90ff;
    color:#fff;
    padding:15px 30px;
    display:flex;
    justify-content:space-between;
    align-items:center;
}
.topbar a{
    color:#fff;
    text-decoration:none;
    font-weight:bold;
    margin-left:10px;
}
.page{
    max-width:600px;
    margin:30px auto;
}
h1{
    text-align:center;
    margin-bottom:20px;
}
form label{
    font-weight:bold;
    display:block;
    margin-top:15px;
}
form input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border-radius:6px;
    border:1px solid #ccc;
    font-size:16px;
}
button{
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
button:hover{
    background:#0d6efd;
}
.success{
    text-align:center;
    color:green;
    font-weight:bold;
    margin-bottom:15px;
}
.error{
    text-align:center;
    color:red;
    font-weight:bold;
    margin-bottom:15px;
}
</style>
</head>

<body>

<header class="topbar">
    <h2>Travel Tour & Enjoy</h2>
    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="logout.php">Logout</a>
    </div>
</header>

<div class="page">
    <h1>Edit Profile</h1>

    <?= $message ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($user['Name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($user['Email']) ?>" required>

        <label>Phone Number</label>
        <input type="text" name="number" value="<?= htmlspecialchars($user['Number']) ?>" required>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($user['Address']) ?>" required>

        <button type="submit" name="update">Update Profile</button>
    </form>
</div>

</body>
</html>
