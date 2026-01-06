<?php
session_start();
include 'db.php';

// ✅ Only employees can access
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    echo "<p style='color:red; font-weight:bold; text-align:center; margin-top:50px;'>Access denied!</p>";
    exit();
}

// ❌ Check if customer ID is provided
if (!isset($_GET['id'])) {
    echo "<p style='color:red; text-align:center;'>Invalid customer ID!</p>";
    exit();
}

$id = intval($_GET['id']);

// 🔄 Fetch customer data
$stmt = $conn->prepare("SELECT * FROM `user` WHERE UserID=? AND Role='customer'");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows !== 1) {
    echo "<p style='color:red; text-align:center;'>Customer not found!</p>";
    exit();
}
$customer = $result->fetch_assoc();

// ✏️ Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $email   = trim($_POST['email']);
    $number  = trim($_POST['number']);
    $address = trim($_POST['address']);

    if ($name && $email && $number && $address) {
        $updateStmt = $conn->prepare("UPDATE `user` SET Name=?, Email=?, Number=?, Address=? WHERE UserID=?");
        $updateStmt->bind_param("ssssi", $name, $email, $number, $address, $id);
        if ($updateStmt->execute()) {
            $message = "<p class='success'>✅ Customer updated successfully!</p>";
            // Refresh data
            $stmt->execute();
            $customer = $stmt->get_result()->fetch_assoc();
        } else {
            $message = "<p class='error'>❌ Update failed: " . $conn->error . "</p>";
        }
    } else {
        $message = "<p class='error'>⚠ All fields are required.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Customer | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="style.css/decor.css">
<style>
body {
    font-family: Arial, sans-serif;
    background: #f0f4f8;
    margin: 0;
}
.topbar {
    background: #1e90ff;
    color: #fff;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.topbar a {
    color: #fff;
    text-decoration: none;
    font-weight: bold;
    margin-left: 10px;
}
.page {
    max-width: 600px;
    margin: 40px auto;
    padding: 30px;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}
h1 {
    text-align: center;
    margin-bottom: 25px;
    color: #333;
}
form label {
    font-weight: bold;
    display: block;
    margin-top: 15px;
}
form input {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 16px;
}
button {
    margin-top: 25px;
    width: 100%;
    padding: 12px;
    font-size: 18px;
    background: #1e90ff;
    color: #fff;
    border: none;
    border-radius: 8px;
    cursor: pointer;
}
button:hover {
    background: #0d6efd;
}
.success {
    text-align: center;
    color: green;
    font-weight: bold;
    margin-bottom: 15px;
}
.error {
    text-align: center;
    color: red;
    font-weight: bold;
    margin-bottom: 15px;
}
a.back {
    display: inline-block;
    margin-top: 20px;
    color: #1e90ff;
    font-weight: bold;
    text-decoration: none;
}
a.back:hover {
    text-decoration: underline;
}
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

<div class="page">
    <h1>Edit Customer</h1>

    <?= $message ?? '' ?>

    <form method="POST">
        <label>Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($customer['Name']) ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?= htmlspecialchars($customer['Email']) ?>" required>

        <label>Phone Number</label>
        <input type="text" name="number" value="<?= htmlspecialchars($customer['Number']) ?>" required>

        <label>Address</label>
        <input type="text" name="address" value="<?= htmlspecialchars($customer['Address']) ?>" required>

        <button type="submit">Update Customer</button>
    </form>

    <a class="back" href="manage_customers.php">← Back to Customer Management</a>
</div>

</body>
</html>
