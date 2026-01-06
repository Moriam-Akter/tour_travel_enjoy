<?php
session_start();

include 'db.php';

// Only manager can access
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee' || $_SESSION['EmployeeType'] !== 'manager') {
    echo "Access denied!";
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM destination WHERE DestinationID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Fetch all destinations
$result = $conn->query("SELECT * FROM destination");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Destinations | Travel Tour & Enjoy</title>
    <link rel="stylesheet" href="style.css/decor.css">
</head>
<body>
<header class="topbar">
    <h2>Travel Tour & Enjoy</h2>
    <a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a>
</header>

<div class="container">
    <h1>Destination Management</h1>
    <a href="add_destination.php">➕ Add New Destination</a>
    <table border="1" cellpadding="8">
        <tr>
            <th>ID</th><th>Country</th><th>City</th><th>Duration</th><th>Base Price</th><th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['DestinationID'] ?></td>
            <td><?= htmlspecialchars($row['Country']) ?></td>
            <td><?= htmlspecialchars($row['City']) ?></td>
            <td><?= htmlspecialchars($row['Duration']) ?></td>
            <td><?= htmlspecialchars($row['BasePrice']) ?></td>
            <td>
                <a href="edit_destination.php?id=<?= $row['DestinationID'] ?>">Edit</a> |
                <a href="manage_destinations.php?delete=<?= $row['DestinationID'] ?>" onclick="return confirm('Delete this destination?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>
</body>
</html>
