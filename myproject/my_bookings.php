<?php
session_start();
include 'db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['UserID'];
$result = $conn->query("SELECT b.BookingID, d.Country, d.City, b.Date, b.NumPeople, b.Status
                        FROM Booking b
                        JOIN Destination d ON b.DestinationID = d.DestinationID
                        WHERE b.CustomerID = $userID
                        ORDER BY b.Date DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Bookings | Travel & Enjoy</title>
    <link rel="stylesheet" href="style.css/decor.css">
</head>
<body>
<div class="container">
    <h2>My Bookings</h2>

    <?php
    if (!empty($_SESSION['new_booking_notification'])) {
        echo "<p style='color:green; font-weight:bold;'>".$_SESSION['new_booking_notification']."</p>";
        unset($_SESSION['new_booking_notification']);
    }
    ?>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Destination</th>
            <th>Date</th>
            <th>People</th>
            <th>Status</th>
        </tr>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['BookingID'] ?></td>
            <td><?= htmlspecialchars($row['City'].', '.$row['Country']) ?></td>
            <td><?= htmlspecialchars($row['Date']) ?></td>
            <td><?= htmlspecialchars($row['NumPeople']) ?></td>
            <td><?= htmlspecialchars($row['Status']) ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
