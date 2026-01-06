<?php
session_start();
include 'db.php';

// 🔐 Only employees can access
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    echo "<p style='color:red; text-align:center; font-weight:bold; margin-top:50px;'>Access denied! Employees only.</p>";
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM Destination WHERE DestinationID=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Fetch destinations
$result = $conn->query("SELECT * FROM Destination");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Destination Management | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="style.css/decor.css">
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:0; }
.topbar { background:#1e90ff; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.topbar a { color:#fff; text-decoration:none; font-weight:bold; margin-left:10px; }
.container { max-width:1200px; margin:30px auto; padding:0 20px; }
h1 { font-size:32px; margin-bottom:20px; text-align:center; }
table { width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; margin-top:20px; }
th, td { padding:12px; text-align:center; border-bottom:1px solid #ddd; }
th { background:#1e90ff; color:#fff; }
tr:hover { background:#f1f1f1; }
a.button { padding:8px 16px; border-radius:6px; color:#fff; text-decoration:none; font-weight:bold; margin:2px; display:inline-block; }
a.edit { background-color:#28a745; }
a.edit:hover { background-color:#218838; }
a.delete { background-color:#dc3545; }
a.delete:hover { background-color:#c82333; }
</style>
</head>
<body>

<header class="topbar">
<h2>Travel Tour & Enjoy</h2>
<div><a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></div>
</header>

<div class="container">
<h1>Destination Management</h1>
<a class="button edit" href="add_destination.php">➕ Add New Destination</a>
<table>
<tr>
<th>ID</th>
<th>Country</th>
<th>City</th>
<th>Duration</th>
<th>Base Price</th>
<th>Action</th>
</tr>

<?php while($row=$result->fetch_assoc()): ?>
<tr>
<td><?= $row['DestinationID'] ?></td>
<td><?= htmlspecialchars($row['Country']) ?></td>
<td><?= htmlspecialchars($row['City']) ?></td>
<td><?= htmlspecialchars($row['Duration']) ?></td>
<td>৳<?= number_format($row['BasePrice'],2) ?></td>
<td>
<a class="button edit" href="edit_destination.php?id=<?= $row['DestinationID'] ?>">Edit</a>
<a class="button delete" href="manage_destinations.php?delete=<?= $row['DestinationID'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
