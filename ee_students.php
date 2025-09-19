<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$conn = new mysqli('localhost', 'root', '', 'student_management');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$department = 'electrical'; // Changed to Electrical Engineering department

// Fetch Attendance Data for the Selected Month (AJAX request)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fetch_attendance'])) {
    header('Content-Type: application/json'); // Set JSON response type

    $month = $_POST['month'] ?? '';
    if (!empty($month)) {
        $stmt = $conn->prepare("SELECT student_id, date, status FROM electrical_attendance WHERE date LIKE ?");
        $monthPattern = "$month-%";
        $stmt->bind_param('s', $monthPattern);
        $stmt->execute();
        $result = $stmt->get_result();

        $attendanceData = [];
        while ($row = $result->fetch_assoc()) {
            $day = substr($row['date'], -2); // Extract day from date
            $attendanceData[$row['student_id']]['days'][$day] = $row['status'];

            // Count present and absent days
            if ($row['status'] === 'Present') {
                $attendanceData[$row['student_id']]['present_days'] = ($attendanceData[$row['student_id']]['present_days'] ?? 0) + 1;
            } else {
                $attendanceData[$row['student_id']]['absent_days'] = ($attendanceData[$row['student_id']]['absent_days'] ?? 0) + 1;
            }
        }

        echo json_encode($attendanceData);
        exit;
    } else {
        echo json_encode(["error" => "No month provided"]);
        exit;
    }
}

// Fetch Students List with workplace from 'electrical_students' table
$result = $conn->query("SELECT id, name, workplace FROM electrical_students");
$students = [];
while ($row = $result->fetch_assoc()) {
    $students[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Attendance - Electrical Engineering Department</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.1.3/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .container { max-width: 1200px; margin: 0 auto; }
        .btn-success { background-color: #28a745; border-color: #28a745; }
        .btn-outline-secondary { background-color: #e0e0e0; border-color: #e0e0e0; }
        .table { margin-top: 20px; }
        th { white-space: nowrap; }
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
        }
    </style>
</head>
<body>
<div class="container mt-4">
    <!-- Logout Button -->
    <a href="login.php" class="btn btn-danger logout-btn">Logout</a>

    <h1 class="text-center">Student Attendance - Electrical Engineering Department</h1>

    <!-- Attendance Tab -->
    <h2>Student Attendance</h2>
    <input type="month" id="attendanceMonth" class="form-control mb-2" onchange="generateAttendance()">
    <button class="btn btn-success" onclick="generateAttendance()">Generate Attendance Table</button>

    <div id="attendanceTable" class="mt-3"></div>
</div>

<script>
let students = <?= json_encode($students) ?>;

function generateAttendance() {
    const month = $('#attendanceMonth').val();
    if (!month) {
        alert('Please select a month');
        return;
    }

    $.post('', { month, fetch_attendance: true }, function(response) {
        try {
            if (typeof response === "string") {
                response = JSON.parse(response);
            }

            if (response.error) {
                alert(response.error);
                return;
            }

            let daysInMonth = new Date(month.split('-')[0], month.split('-')[1], 0).getDate();
            let table = `<table class="table table-bordered"><tr>
                            <th>Student Name</th>
                            <th>Workplace</th>`;

            for (let day = 1; day <= daysInMonth; day++) {
                table += `<th>${day}</th>`;
            }
            table += `<th>Total Present</th><th>Total Absent</th></tr>`;

            students.forEach(student => {
                let presentCount = 0;
                let absentCount = 0;
                table += `<tr data-student-id="${student.id}">
                            <td>${student.name}</td>
                            <td>${student.workplace || 'N/A'}</td>`;

                for (let day = 1; day <= daysInMonth; day++) {
                    const dayKey = String(day).padStart(2, '0');
                    const status = response[student.id]?.days?.[dayKey] || 'Absent';
                    if (status === 'Present') presentCount++;
                    else absentCount++;

                    table += `<td>
                                <button class="btn ${status === 'Present' ? 'btn-success' : 'btn-outline-secondary'}">${status}</button>
                              </td>`;
                }

                table += `<td><strong>${presentCount}</strong></td>`;
                table += `<td><strong>${absentCount}</strong></td>`;
                table += `</tr>`;
            });

            table += `</table>`;
            $('#attendanceTable').html(table);
        } catch (e) {
            console.error('Error parsing JSON:', e, response);
            alert('Error fetching attendance data. Please try again.');
        }
    }).fail(function(jqXHR, textStatus, errorThrown) {
        console.error('AJAX Request Failed:', textStatus, errorThrown);
        alert('Error connecting to the server.');
    });
}
</script>
</body>
</html>