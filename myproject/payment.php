<?php
session_start();
include 'db.php';

if (!isset($_SESSION['UserID']) || !isset($_SESSION['booking'])) {
    header("Location: book.php");
    exit();
}

// For example, fetch transport and destination info for summary
$destID = $_SESSION['booking']['destination_id'];
$transportID = $_SESSION['booking']['transport_id'];

$destination = $conn->query("SELECT * FROM Destination WHERE DestinationID = $destID")->fetch_assoc();
$transport = $conn->query("SELECT * FROM Transport WHERE TransportID = $transportID")->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Payment | Travel & Enjoy</title>
    <link rel="stylesheet" href="style.css/decor.css">
</head>
<body>
<div class="container">
    <h2>💳 Payment</h2>

    <p>Destination: <?= htmlspecialchars($destination['City'] . ', ' . $destination['Country']) ?></p>
    <p>Transport: <?= htmlspecialchars($transport['Type']) ?> — ৳<?= number_format($transport['Cost'],2) ?></p>
    <p>Travel Date: <?= htmlspecialchars($_SESSION['booking']['date']) ?></p>
    <p>People: <?= htmlspecialchars($_SESSION['booking']['people']) ?></p>
    <p>Total: ৳<?= number_format($transport['Cost'] * $_SESSION['booking']['people'], 2) ?></p>

    <form method="POST" action="payment_process.php">
        <label>Select Payment Method:</label>
        <select name="payment_method" required>
            <option value="">-- Select --</option>
            <option value="Card">Card</option>
            <option value="Bkash">Bkash</option>
            <option value="Cash">Cash</option>
        </select>
        <br><br>
        <button type="submit">Confirm Booking ✅</button>
    </form>
</div>
</body>
</html>
