<?php
session_start();
include 'db.php';

// 🔐 Only employees can access
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    echo "<p style='color:red; text-align:center; font-weight:bold; margin-top:50px;'>Access denied! Employees only.</p>";
    exit();
}

/* ===============================
   UPDATE BOOKING STATUS
================================ */
if (isset($_POST['update_status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("UPDATE Booking SET Status=? WHERE BookingID=?");
    $stmt->bind_param("si", $status, $booking_id);
    $stmt->execute();
    $stmt->close();
}

/* ===============================
   FETCH BOOKINGS
================================ */
$result = $conn->query("
SELECT b.BookingID, u.Name AS CustomerName, d.Country, d.City, b.Date, b.NumPeople, b.Status
FROM Booking b
JOIN user u ON b.CustomerID = u.UserID
JOIN Destination d ON b.DestinationID = d.DestinationID
ORDER BY b.Date DESC
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Booking Management | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="style.css/decor.css">
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:0; }
.topbar { background:#1e90ff; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.topbar a { color:#fff; text-decoration:none; font-weight:bold; }
.container { max-width:1200px; margin:30px auto; padding:0 20px; }
h1 { text-align:center; margin-bottom:20px; }
table { width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; }
th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
th { background:#1e90ff; color:#fff; }
tr:hover { background:#f1f1f1; }
select, button {
    padding:5px 8px;
    border-radius:5px;
    border:1px solid #ccc;
}
button {
    background:#1e90ff;
    color:white;
    cursor:pointer;
}
button:hover { background:#0b5ed7; }
</style>
</head>
<body>

<header class="topbar">
<h2>Travel Tour & Enjoy</h2>
<div><a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></div>
</header>

<div class="container">
<h1>Booking Management</h1>

<table>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Destination</th>
<th>Date</th>
<th>People</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['BookingID'] ?></td>
<td><?= htmlspecialchars($row['CustomerName']) ?></td>
<td><?= htmlspecialchars($row['Country'].', '.$row['City']) ?></td>
<td><?= htmlspecialchars($row['Date']) ?></td>
<td><?= htmlspecialchars($row['NumPeople']) ?></td>

<td>
<form method="POST">
<input type="hidden" name="booking_id" value="<?= $row['BookingID'] ?>">
<select name="status">
    <option value="Pending"   <?= $row['Status']=='Pending'?'selected':'' ?>>Pending</option>
    <option value="Approved"  <?= $row['Status']=='Approved'?'selected':'' ?>>Approved</option>
    <option value="Cancelled" <?= $row['Status']=='Cancelled'?'selected':'' ?>>Cancelled</option>
    <option value="Completed" <?= $row['Status']=='Completed'?'selected':'' ?>>Completed</option>
</select>
</td>

<td>
<button type="submit" name="update_status">Update</button>
</td>
</form>
</tr>
<?php endwhile; ?>

</table>
</div>
</body>
</html>

