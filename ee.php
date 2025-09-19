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

// Add Student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_student'])) {
    $name = $_POST['name'] ?? '';
    $workplace = $_POST['workplace'] ?? '';
    if (!empty($name) && !empty($workplace)) {
        $stmt = $conn->prepare("INSERT INTO electrical_students (name, workplace) VALUES (?, ?)");
        $stmt->bind_param('ss', $name, $workplace);
        $stmt->execute();
        $stmt->close();
        header("Location: ".$_SERVER['PHP_SELF']);
        exit;
    }
}

// Delete Student by Name (Also delete related attendance)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_student'])) {
    $student_name = $_POST['delete_name'] ?? '';
    if (!empty($student_name)) {
        // Fetch student ID based on name
        $stmt = $conn->prepare("SELECT id FROM electrical_students WHERE name = ?");
        $stmt->bind_param('s', $student_name);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $student_id = $row['id'];

            // Delete attendance records for the student
            $stmt = $conn->prepare("DELETE FROM electrical_attendance WHERE student_id = ?");
            $stmt->bind_param('i', $student_id);
            $stmt->execute();
            $stmt->close();

            // Delete student record
            $stmt = $conn->prepare("DELETE FROM electrical_students WHERE id = ?");
            $stmt->bind_param('i', $student_id);
            $stmt->execute();
            $stmt->close();

            header("Location: ".$_SERVER['PHP_SELF']);
            exit;
        } else {
            echo "<script>alert('Student not found!');</script>";
        }
    }
}

// Submit Attendance (Monthly)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_attendance'])) {
    $month = $_POST['month'] ?? '';
    $attendanceData = json_decode($_POST['attendance'], true);

    if (!empty($month) && !empty($attendanceData)) {
        foreach ($attendanceData as $student_id => $attendance) {
            foreach ($attendance as $date => $status) {
                $full_date = "$month-" . str_pad($date, 2, '0', STR_PAD_LEFT);

                // Insert or update attendance for each student and day
                $stmt = $conn->prepare("INSERT INTO electrical_attendance (student_id, date, status) 
                                        VALUES (?, ?, ?) 
                                        ON DUPLICATE KEY UPDATE status = ?");
                $stmt->bind_param('isss', $student_id, $full_date, $status, $status);
                $stmt->execute();
                $stmt->close();
            }
        }
        echo json_encode(["status" => "success"]);
        exit;
    }
}

// Fetch Attendance Data for the Selected Month
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_attendance'])) {
    $month = $_POST['month'] ?? '';
    if (!empty($month)) {
        $stmt = $conn->prepare("SELECT student_id, date, status FROM electrical_attendance WHERE date LIKE ?");
        $monthPattern = "$month-%";
        $stmt->bind_param('s', $monthPattern);
        $stmt->execute();
        $result = $stmt->get_result();
        $attendanceData = [];
        while ($row = $result->fetch_assoc()) {
            $attendanceData[$row['student_id']][substr($row['date'], -2)] = $row['status'];
        }
        echo json_encode($attendanceData);
        exit;
    }
}

// Fetch Students and Attendance Summary (Month-Wise)
$result = $conn->query("SELECT s.id, s.name, s.workplace,
           IFNULL(SUM(CASE WHEN a.status = 'Present' THEN 1 ELSE 0 END), 0) AS present_days,
           IFNULL(SUM(CASE WHEN a.status = 'Absent' THEN 1 ELSE 0 END), 0) AS absent_days
    FROM electrical_students s
    LEFT JOIN electrical_attendance a ON s.id = a.student_id
    GROUP BY s.id
");

$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electrical Engineering Department</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .btn-success {
            background-color: #28a745;
            border-color: #28a745;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-danger {
            background-color: #dc3545;
            border-color: #dc3545;
        }
        .btn-absent {
            background-color: #dc3545;
            border-color: #dc3545;
            color: white;
        }
        .table {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <h1 class="text-center">Welcome to Electrical Engineering Department</h1>
    <!-- Logout Button -->
    <a href="?logout=true" class="btn btn-danger float-end">Logout</a>

    <!-- Tabs -->
    <div class="d-flex justify-content-center mb-3">
        <button class="btn btn-success mx-2" onclick="showTab('manage')">Manage Students</button>
        <button class="btn btn-success mx-2" onclick="showTab('attendance')">Student Attendance</button>
        <button class="btn btn-success mx-2" onclick="showTab('dashboard')">Coordinator Dashboard</button>
    </div>

    <!-- Manage Student Tab -->
    <div id="manage">
        <h2>Manage Student Data</h2>
        <form method="POST">
            <input type="text" name="name" class="form-control mb-2" placeholder="Enter student name" required>
            <input type="text" name="workplace" class="form-control mb-2" placeholder="Enter workplace" required>
            <button type="submit" name="add_student" class="btn btn-primary">Add Student</button>
        </form>

        <form method="POST" class="mt-3">
            <input type="text" name="delete_name" class="form-control mb-2" placeholder="Enter student name to delete" required>
            <button type="submit" name="delete_student" class="btn btn-danger">Delete Student</button>
        </form>
    </div>

    <!-- Student Attendance Tab -->
    <div id="attendance" style="display:none;">
        <h2>Student Attendance</h2>
        <input type="month" id="attendanceMonth" class="form-control mb-2" onchange="generateAttendance()">
        <button class="btn btn-success" onclick="generateAttendance()">Generate Attendance Table</button>

        <div id="attendanceTable" class="mt-3"></div>
        <button class="btn btn-primary mt-2" onclick="submitAttendance()">Submit Attendance</button>
    </div>

    <!-- Coordinator Dashboard Tab -->
    <div id="dashboard" style="display:none;">
        <h2>Coordinator Dashboard</h2>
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
</div>

<script>
let students = <?= json_encode($students) ?>;

function showTab(tab) {
    $('#manage, #attendance, #dashboard').hide();
    $('#' + tab).show();
}

function generateAttendance() {
    const month = $('#attendanceMonth').val();
    if (!month) return alert('Please select a month');

    // Fetch attendance data for the selected month
    $.post('', { month, fetch_attendance: true }, function(response) {
        const attendanceData = JSON.parse(response);
        let daysInMonth = new Date(month.split('-')[0], month.split('-')[1], 0).getDate();
        let table = `<table class="table table-bordered"><tr><th>Student Name</th>`;
        
        for (let day = 1; day <= daysInMonth; day++) {
            table += `<th>${day}</th>`;
        }
        table += `</tr>`;

        students.forEach(student => {
            table += `<tr data-student-id="${student.id}"><td>${student.name}</td>`;
            for (let day = 1; day <= daysInMonth; day++) {
                const dayKey = String(day).padStart(2, '0');
                // Default to "Present" if no attendance record exists
                const status = attendanceData[student.id]?.[dayKey] || 'Present';
                table += `<td>
                            <button class="btn ${status === 'Present' ? 'btn-success' : 'btn-absent'}" onclick="toggleAttendance(this)">${status}</button>
                          </td>`;
            }
            table += `</tr>`;
        });

        table += `</table>`;
        $('#attendanceTable').html(table);
    });
}

function toggleAttendance(button) {
    const newStatus = $(button).text() === 'Present' ? 'Absent' : 'Present';
    $(button).text(newStatus);
    $(button).toggleClass('btn-success btn-absent', newStatus === 'Present');
}

function submitAttendance() {
    const month = $('#attendanceMonth').val();
    let data = {};

    $('#attendanceTable tr[data-student-id]').each(function() {
        let student_id = $(this).data('student-id');
        data[student_id] = {};
        $(this).find('td button').each(function(day) {
            data[student_id][day + 1] = $(this).text();
        });
    });

    $.post('', { month, attendance: JSON.stringify(data), submit_attendance: true }, function() {
        alert('Attendance submitted successfully!');
        location.reload();
    });
}
</script>
</body>
</html>