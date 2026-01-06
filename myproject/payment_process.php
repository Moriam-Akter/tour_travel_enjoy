<?php
session_start();
include 'db.php';

// 🔐 Protect page
if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

// 🔹 Ensure booking session exists
if (!isset($_SESSION['booking']) || empty($_SESSION['booking']['destination_id'])) {
    header("Location: book.php");
    exit();
}

$userID = $_SESSION['UserID'];
$booking = $_SESSION['booking'];

// 🔹 Get CustomerID from customer table
$res = $conn->query("SELECT CustomerID FROM customer WHERE UserID = $userID");
if ($res->num_rows == 0) {
    die("Error: Your user is not registered as a customer in the database. Please contact admin.");
}
$customer = $res->fetch_assoc();
$customerID = $customer['CustomerID'];

// 🔹 Insert booking into Booking table
$stmt = $conn->prepare("
    INSERT INTO Booking (CustomerID, DestinationID, Date, NumPeople, Status)
    VALUES (?, ?, ?, ?, ?)
");
$status = "Confirmed"; // or Pending depending on your logic
$stmt->bind_param(
    "iisds",
    $customerID,
    $booking['destination_id'],
    $booking['date'],
    $booking['people'],
    $status
);

if (!$stmt->execute()) {
    die("Booking insert failed: " . $stmt->error);
}

// 🔹 Optionally insert payment info (if you have a payment table)
if (isset($booking['payment_method'])) {
    $bookingID = $stmt->insert_id; // last inserted booking
    $stmt2 = $conn->prepare("
        INSERT INTO Payment (BookingID, Method, Status, Amount)
        VALUES (?, ?, ?, ?)
    ");
    $method = $booking['payment_method'];
    $statusPayment = "Paid"; // or Pending
    $amount = $booking['total'];
    $stmt2->bind_param("issd", $bookingID, $method, $statusPayment, $amount);
    $stmt2->execute();
    $stmt2->close();
}

// 🔹 Clear booking session
unset($_SESSION['booking']);

// 🔹 Redirect to booking confirmed page
header("Location: booking_confirm.php");
exit();
?>
