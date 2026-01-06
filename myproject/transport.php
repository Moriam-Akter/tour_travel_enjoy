<?php
session_start();
include 'db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

// Booking must exist
if (!isset($_SESSION['booking']['destination_id'])) {
    header("Location: book.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Save transport selection
    $_SESSION['booking']['transport_id'] = intval($_POST['transport_id']);
    
    // Redirect to payment page
    header("Location: payment.php");
    exit();
}

// Fetch transport options
$transports = $conn->query("SELECT * FROM Transport");
?>
<!DOCTYPE html>
<html>
<head>
<title>Select Transport</title>
<link rel="stylesheet" href="style.css/decor.css">
</head>
<body>
<div class="container">
<h2>Select Transport</h2>

<?php if($transports->num_rows > 0): ?>
<form method="POST" action="">
    <?php while($t = $transports->fetch_assoc()): ?>
        <?php
            $type = htmlspecialchars($t['Type'] ?: 'Unknown');
            $cost = number_format($t['Cost'], 2);
            $schedule = ($t['Schedule'] && $t['Schedule'] != '0000-00-00') ? date("d M Y H:i", strtotime($t['Schedule'])) : 'Not scheduled';
            $seats = $t['SeatAvailability'] ?? '-';
        ?>
        <label>
            <input type="radio" name="transport_id" value="<?= $t['TransportID'] ?>" required>
            <?= $type ?> — ৳<?= $cost ?><br>
            Schedule: <?= $schedule ?> | Seats: <?= $seats ?>
        </label><br><br>
    <?php endwhile; ?>
    <button type="submit">Next → Payment</button>
</form>
<?php else: ?>
    <p>No transport options available.</p>
<?php endif; ?>

<br>
<a href="book.php">⬅ Back to Booking</a>
</div>
</body>
</html>
