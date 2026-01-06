<?php
session_start();

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['Role'];       
$name = $_SESSION['Name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard | Travel Tour & Enjoy</title>
<style>
/* ====== Reset ====== */
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #eef2f7;
}

/* ====== Top Bar ====== */
.topbar {
    background: #2c3e50;
    color: #ecf0f1;
    padding: 20px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 18px;
}

.topbar a {
    color: #ecf0f1;
    text-decoration: none;
    font-weight: 600;
    margin-left: 15px;
}

.topbar a:hover { text-decoration: underline; }

/* ====== Container ====== */
.container {
    max-width: 1200px;
    margin: 50px auto;
    padding: 0 20px;
    text-align: center;
}

h1 {
    font-size: 32px;
    color: #34495e;
    margin-bottom: 10px;
}

p {
    font-size: 18px;
    color: #7f8c8d;
    margin-bottom: 40px;
}

/* ====== Panel & Cards ====== */
.panel {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 25px;
}

.card {
    background: #fff;
    color: #2c3e50;
    border-radius: 12px;
    padding: 35px 25px;
    flex: 1 1 250px;
    max-width: 280px;
    text-align: center;
    font-size: 18px;
    font-weight: 600;
    box-shadow: 0 4px 12px rgba(0,0,0,0.08);
    transition: transform 0.3s, box-shadow 0.3s, background 0.3s;
    text-decoration: none;
    position: relative;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    background: #f0f8ff;
}

.card-icon {
    font-size: 28px;
    margin-bottom: 12px;
    display: block;
}

.card span {
    display: block;
    font-size: 14px;
    color: #95a5a6;
    margin-top: 6px;
}

/* ====== Responsive ====== */
@media (max-width: 800px) {
    .panel {
        flex-direction: column;
        align-items: center;
    }
}
</style>
</head>
<body>

<header class="topbar">
    <h2>Travel Tour & Enjoy</h2>
    <div><a href="logout.php">Logout</a></div>
</header>

<div class="container">
    <?php if($role === 'customer'): ?>
        <h1>Customer Panel</h1>
        <p>Welcome, <?= htmlspecialchars($name) ?>!</p>
        <div class="panel">
            <a href="book.php" class="card">
                <span class="card-icon">📌</span>
                Book a Trip
            </a>
            <a href="my_bookings.php" class="card">
                <span class="card-icon">📄</span>
                My Bookings
            </a>
            <a href="edit_profile.php" class="card">
                <span class="card-icon">✏️</span>
                Edit Profile
            </a>
        </div>

    <?php elseif($role === 'employee'): ?>
        <h1>Employee Panel</h1>
        <p>Welcome, <?= htmlspecialchars($name) ?>!</p>
        <div class="panel">
            <a href="manage_customers.php" class="card">
                <span class="card-icon">👥</span>
                Manage Customers
            </a>
            <a href="manage_bookings.php" class="card">
                <span class="card-icon">📅</span>
                Manage Bookings
            </a>
            <a href="manage_destinations.php" class="card">
                <span class="card-icon">🗺️</span>
                Manage Destinations
            </a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>


