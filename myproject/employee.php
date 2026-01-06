<?php
session_start();
include 'db.php'; // DB connection

// Add new employee
if(isset($_POST['add_employee'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $number = $_POST['number'];
    $password = $_POST['password'];
    $joining_date = $_POST['joining_date'];
    $salary = $_POST['salary'];

    // Insert into USER table first
    $stmt1 = $conn->prepare("INSERT INTO USER (Name, Email, Number, Password, Role) VALUES (?, ?, ?, ?, 'employee')");
    $stmt1->bind_param("ssss", $name, $email, $number, $password);
    if($stmt1->execute()){
        $userID = $stmt1->insert_id;

        // Insert into EMPLOYEE table
        $stmt2 = $conn->prepare("INSERT INTO EMPLOYEE (EmployeeID, Joining_date, Salary) VALUES (?, ?, ?)");
        $stmt2->bind_param("isd", $userID, $joining_date, $salary);
        $stmt2->execute();

        $msg = "Employee added successfully!";
    } else {
        $msg = "Error: ".$conn->error;
    }
}

// Delete employee
if(isset($_GET['delete'])){
    $employeeID = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM EMPLOYEE WHERE Employee_ID = ?");
    $stmt->bind_param("i", $employeeID);
    $stmt->execute();

    $stmt = $conn->prepare("DELETE FROM USER WHERE User_ID = ?");
    $stmt->bind_param("i", $employeeID);
    $stmt->execute();

    header("Location: employee.php"); // Refresh page
}

// Fetch all employees with user info
$employees = $conn->query("
    SELECT e.Employee_ID, u.Name, u.Email, u.Number, e.Joining_date, e.Salary
    FROM EMPLOYEE e
    JOIN USER u ON e.Employee_ID = u.User_ID
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Employee Management</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { margin-top: 20px; }
    </style>
</head>
<body>
    <h2>Employee Management</h2>

    <?php if(isset($msg)) echo "<p>$msg</p>"; ?>

    <!-- Add Employee Form -->
    <form method="POST">
        <label>Name:</label><input type="text" name="name" required><br>
        <label>Email:</label><input type="email" name="email" required><br>
        <label>Phone:</label><input type="text" name="number" required><br>
        <label>Password:</label><input type="password" name="password" required><br>
        <label>Joining Date:</label><input type="date" name="joining_date" required><br>
        <label>Salary:</label><input type="number" name="salary" required><br>
        <button type="submit" name="add_employee">Add Employee</button>
    </form>

    <!-- Employee Table -->
    <table>
        <tr>
            <th>Employee ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Joining Date</th>
            <th>Salary</th>
            <th>Action</th>
        </tr>
        <?php while($row = $employees->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Employee_ID'] ?></td>
            <td><?= $row['Name'] ?></td>
            <td><?= $row['Email'] ?></td>
            <td><?= $row['Number'] ?></td>
            <td><?= $row['Joining_date'] ?></td>
            <td><?= $row['Salary'] ?></td>
            <td>
                <a href="employee.php?delete=<?= $row['Employee_ID'] ?>" onclick="return confirm('Are you sure?')">Remove</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
