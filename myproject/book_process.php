<?php
session_start();
include 'db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: book.php");
    exit();
}

// Save booking info in session
$_SESSION['booking']['destination_id'] = intval($_POST['destination_id']);
$_SESSION['booking']['date'] = $_POST['date'];
$_SESSION['booking']['people'] = intval($_POST['people']);

// Redirect to transport selection
header("Location: transport.php");
exit();

