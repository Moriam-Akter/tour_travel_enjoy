<?php
session_start();
include 'db.php';

// Only allow logged-in employees
if (!isset($_SESSION['UserID']) || $_SESSION['Role'] !== 'employee') {
    header("Location: login.php");
    exit();
}

// Only allow accountants
if ($_SESSION['EmployeeType'] !== 'accountant') {
    echo "Access denied! Only accountants can update payments.";
    exit();
}

// Get PaymentID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "Invalid payment ID!";
    exit();
}

$paymentID = intval($_GET['id']);

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];

    // Update payment status and assign current accountant
    $stmt = $conn->prepare("UPDATE payment SET Status=?, AccountantID=? WHERE PaymentID=?");
    $stmt->bind_param("sii", $status, $_SESSION['UserID'], $paymentID);
    
    if ($stmt->execute()) {
        echo "Payment status updated successfully!";
        echo "<br><a href='payments.php'>Back to Payment Management</a>";
        exit();
    } else {
        echo "Error updating payment: " . $conn->error;
    }
}

// Fetch payment details
$stmt = $conn->prepare("
    SELECT p.PaymentID, p.BookingID, p.Amount, p.Method, p.Status, b.CustomerID, u.Name AS CustomerName
    FROM payment p
    JOIN booking b ON p.BookingID = b.BookingID
    JOIN user u ON b.CustomerID = u.User_ID
    WHERE p.PaymentID=?
");
$stmt->bind_param("i", $paymentID);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    echo "Payment not found!";
    exit();
}

$payment = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Payment | Travel Tour & Enjoy</title>
    <link rel="stylesheet" href="style.css/decor.css">
</head>
<body>

<header class="topbar">
    <h2>Travel Tour & Enjoy</h2>
    <a href="dashboard.php">Dashboard</a> |
    <a href="payments.php">Back to Payments</a> |
    <a href="logout.php">Logout</a>
</header>

<div class="container">
    <h1>Update Payment Status</h1>

    <p>
        <strong>Payment ID:</strong> <?= $payment['PaymentID'] ?><br>
        <strong>Booking ID:</strong> <?= $payment['BookingID'] ?><br>
        <strong>Customer:</strong> <?= htmlspecialchars($payment['CustomerName']) ?><br>
        <strong>Amount:</strong> <?= $payment['Amount'] ?><br>
        <strong>Method:</strong> <?= $payment['Method'] ?><br>
        <strong>Current Status:</strong> <?= $payment['Status'] ?><br>
    </p>

    <form method="POST">
        <label for="status">Update Status:</label>
        <select name="status" id="status" required>
            <option value="Pending" <?= $payment['Status']=='Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="Paid" <?= $payment['Status']=='Paid' ? 'selected' : '' ?>>Paid</option>
            <option value="Failed" <?= $payment['Status']=='Failed' ? 'selected' : '' ?>>Failed</option>
        </select>
        <br><br>
        <button type="submit">Update Payment</button>
    </form>
</div>

</body>
</html>
