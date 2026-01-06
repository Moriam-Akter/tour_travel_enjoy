<?php
session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Booking Confirmed | Travel & Enjoy</title>
    <link rel="stylesheet" href="style.css/decor.css">
</head>
<body>
<div class="container">
    <h2>🎉 Booking Confirmed!</h2>
    <p>Your trip has been successfully booked.</p>
    <a href="my_bookings.php">View My Bookings</a> |
    <a href="dashboard.php">Back to Dashboard</a>
</div>
</body>
</html>
