<?php
session_start();
if (!isset($_SESSION['UserID']) || !isset($_SESSION['booking'])) {
    header("Location: book.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: transport.php");
    exit();
}

// Save transport selection
$_SESSION['booking']['transport_id'] = intval($_POST['transport_id']);

// Redirect to payment page
header("Location: payment.php");
exit();
