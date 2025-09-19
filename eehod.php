<?php
session_start();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy(); // Destroy the session
    header("Location: login.php"); // Redirect to the login page
    exit();
}

// Database connection
$conn = new mysqli('localhost', 'root', '', 'student_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch Electrical Engineering (EE) Students and Attendance Summary (Month-Wise)
$result = $conn->query("SELECT s.id, s.name, s.workplace,
           IFNULL(SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END), 0) AS present_days,
           IFNULL(SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END), 0) AS absent_days
    FROM electrical_students s
    LEFT JOIN electrical_attendance a ON s.id = a.student_id
    GROUP BY s.id");

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>EE HOD - Student View</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h1 class="text-center">Welcome to Electrical Hod Dashboard</h1>
    <!-- Logout Button -->
    <a href="?logout=true" class="btn btn-danger float-end">Logout</a>

    <!-- Student Details Table -->
    <h2 class="mt-4">Student List</h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Sr. No</th>
                <th>Name</th>
                <th>Workplace</th>
                <th>Attendance</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($students as $row) { ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><?= $row["name"] ?></td>
                <td><?= $row["workplace"] ?></td>
                <td>Present: <?= $row["present_days"] ?>, Absent: <?= $row["absent_days"] ?></td>
            </tr>
            <?php } ?>
        </tbody>
    </table>
</div>
</body>
</html>
