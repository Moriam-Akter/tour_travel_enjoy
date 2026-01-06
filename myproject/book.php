<?php
session_start();
include 'db.php';

// Protect page
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

// Initialize booking session
if (!isset($_SESSION['booking'])) {
    $_SESSION['booking'] = [
        'destination_id' => null,
        'date' => null,
        'people' => null,
        'transport_id' => null,
        'payment_method' => null,
        'total' => null
    ];
}

// Fetch destinations
$destinations = $conn->query("SELECT * FROM Destination");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Book a Trip</title>
<link rel="stylesheet" href="style.css/decor.css">
</head>
<body>
<div class="container">
    <h2>📍 Book a Trip</h2>

    <form method="POST" action="book_process.php">
        <label>Destination</label>
        <select name="destination_id" required>
            <option value="">-- Select Destination --</option>
            <?php while($d = $destinations->fetch_assoc()): ?>
                <option value="<?= $d['DestinationID'] ?>">
                    <?= htmlspecialchars($d['City']) ?>, <?= htmlspecialchars($d['Country']) ?>
                    (<?= htmlspecialchars($d['Duration']) ?> days)
                </option>
            <?php endwhile; ?>
        </select>

        <label>Travel Date</label>
        <input type="date" name="date" required>

        <label>Number of People</label>
        <input type="number" name="people" min="1" value="1" required>

        <button type="submit">Next → Select Transport</button>
    </form>

    <br>
    <a href="dashboard.php">⬅ Back to Dashboard</a>
</div>
</body>
</html>

