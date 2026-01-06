<?php
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name     = $_POST['name'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $number   = $_POST['number'];
    $address  = $_POST['address'];
    $age      = $_POST['age'];
    $nid      = $_POST['nid'];

    // Hash password
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    // Insert into USER
    $stmt = $conn->prepare("
        INSERT INTO USER (Name, Email, Password, Number, Address)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("sssss", $name, $email, $hashed, $number, $address);
    $stmt->execute();

    $UserID = $stmt->insert_id;

    // Insert into CUSTOMER
    $stmt2 = $conn->prepare("
        INSERT INTO CUSTOMER (CustomerID, Age, NID)
        VALUES (?, ?, ?)
    ");
    $stmt2->bind_param("iis", $UserID, $age, $nid);
    $stmt2->execute();

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="style.css/decor.css">
</head>
<body>

<div class="container">
    <h2>Create Account</h2>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <input type="text" name="number" placeholder="Phone Number">
        <input type="text" name="address" placeholder="Address">
        <input type="number" name="age" placeholder="Age">
        <input type="text" name="nid" placeholder="NID">
        <button type="submit">Register</button>
    </form>

    <p style="margin-top:10px;">
        Already have an account? <a href="login.php">Login</a>
    </p>
</div>

</body>
</html>
