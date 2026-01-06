<?php
session_start();
include 'db.php';

// 🔐 Only employees can access
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    echo "<p style='color:red; text-align:center; font-weight:bold; margin-top:50px;'>Access denied! Employees only.</p>";
    exit();
}

// Fetch all customers
$result = $conn->query("SELECT * FROM user WHERE Role='customer'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Customer Management | Travel Tour & Enjoy</title>
<link rel="stylesheet" href="style.css/decor.css">
<style>
body { font-family: Arial, sans-serif; background:#f8f9fa; margin:0; padding:0; }
.topbar { background:#1e90ff; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; }
.topbar a { color:#fff; text-decoration:none; font-weight:bold; margin-left:10px; }
.container { max-width:1200px; margin:30px auto; padding:0 20px; }
h1 { text-align:center; margin-bottom:20px; }
table { width:100%; border-collapse: collapse; background:#fff; border-radius:10px; overflow:hidden; }
th, td { border:1px solid #ccc; padding:12px; text-align:center; }
th { background:#1e90ff; color:#fff; }
tr:hover { background:#f1f1f1; }
a.button-edit { padding:6px 12px; background:green; color:#fff; border-radius:5px; text-decoration:none; font-weight:bold; margin:2px; display:inline-block; }
a.button-edit:hover { background:#006400; }
</style>
</head>
<body>

<header class="topbar">
<h2>Travel Tour & Enjoy</h2>
<div><a href="dashboard.php">Dashboard</a> | <a href="logout.php">Logout</a></div>
</header>

<div class="container">
<h1>Customer Management</h1>
<table>
<tr>
<th>ID</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Address</th>
<th>Action</th>
</tr>

<?php while($row = $result->fetch_assoc()): ?>
<tr>
<td><?= $row['UserID'] ?></td>
<td><?= htmlspecialchars($row['Name']) ?></td>
<td><?= htmlspecialchars($row['Email']) ?></td>
<td><?= htmlspecialchars($row['Number']) ?></td>
<td><?= htmlspecialchars($row['Address']) ?></td>
<td><a class="button-edit" href="edit_customer.php?id=<?= $row['UserID'] ?>">Edit</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
