<?php
session_start();

if (!isset($_SESSION['Role'])) {
    header("Location: login.php");
    exit;
}

if ($_SESSION['Role'] === 'Employee') {
    header("Location: employee_dashboard.php");
} else {
    header("Location: customer_dashboard.php");
}
exit;

