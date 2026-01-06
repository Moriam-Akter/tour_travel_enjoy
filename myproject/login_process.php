<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // ✅ Prepare statement
    $stmt = $conn->prepare("SELECT UserID, Name, Role FROM user WHERE Email=? AND Password=?");
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Set session variables
        $_SESSION['UserID'] = $user['UserID'];
        $_SESSION['Name'] = $user['Name'];
        $_SESSION['Role'] = $user['Role'];

        

        // Redirect based on role
        if ($user['Role'] === 'customer') {
            header("Location: dashboard.php");
            exit();
        } elseif ($user['Role'] === 'employee') {
            header("Location: dashboard.php");
            exit();
        } else {
            echo "Unknown role!";
        }
    } else {
        // Invalid credentials
        echo "<p style='color:red; text-align:center; margin-top:50px;'>Invalid email or password!</p>";
    }
} else {
    header("Location: login.php");
    exit();
}
?>

