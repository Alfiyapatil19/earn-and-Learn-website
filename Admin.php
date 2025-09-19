<?php
// Start session for authentication
session_start();

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit();
}

// Display success/error messages
if (isset($_GET['success'])) {
    echo "<script>alert('New student added successfully!');</script>";
}
if (isset($_GET['error'])) {
    echo "<script>alert('Error: ".htmlspecialchars($_GET['error'])."');</script>";
}
if (isset($_GET['deleted'])) {
    echo "<script>alert('Student deleted successfully!');</script>";
}
if (isset($_GET['updated'])) {
    echo "<script>alert('Student details updated successfully!');</script>";
}

// Database connection
$host = "localhost";
$username = "root";
$password = "";
$dbname = "student_management";

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to get department name based on table
function getDepartmentFromTable($table_name) {
    $table_map = [
        'students' => 'IT Dept',
        'cse_students' => 'CO Dept',
        'entc_students' => 'ENTC Dept',
        'electrical_students' => 'EE Dept',
        'mechanical_students' => 'MECH Dept',
        'civil_students' => 'CE Dept'
    ];
    return $table_map[$table_name] ?? 'Unknown Dept';
}

// Handle student addition
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $name = $_POST['name'];
    $workplace = $_POST['work-location'];
    $department = $_POST['department'];
    
    // Map department to table name
    $table_map = [
        'IT Dept' => 'students',
        'CO Dept' => 'cse_students',
        'ENTC Dept' => 'entc_students',
        'EE Dept' => 'electrical_students',
        'MECH Dept' => 'mechanical_students',
        'CE Dept' => 'civil_students'
    ];
    
    $table_name = $table_map[$department] ?? 'students';
    
    $stmt = $conn->prepare("INSERT INTO $table_name (name, workplace) VALUES (?, ?)");
    $stmt->bind_param("ss", $name, $workplace);

    if ($stmt->execute()) {
        header("Location: ".$_SERVER['PHP_SELF']."?success=1");
        exit();
    } else {
        header("Location: ".$_SERVER['PHP_SELF']."?error=".urlencode($stmt->error));
        exit();
    }
    $stmt->close();
}

// Handle student deletion
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    $table_name = $_GET['table'] ?? 'students';
    
    $stmt = $conn->prepare("DELETE FROM $table_name WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: ".$_SERVER['PHP_SELF']."?deleted=1");
        exit();
    } else {
        header("Location: ".$_SERVER['PHP_SELF']."?error=".urlencode($stmt->error));
        exit();
    }
    $stmt->close();
}

// Handle student edit
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['edit_student'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $workplace = $_POST['work-location'];
    $department = $_POST['department'];
    $table_name = $_POST['table_name'];
    $original_table = $_POST['original_table'] ?? $table_name;

    if ($original_table != $table_name) {
        $stmt = $conn->prepare("INSERT INTO $table_name (name, workplace) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $workplace);
        if ($stmt->execute()) {
            $del_stmt = $conn->prepare("DELETE FROM $original_table WHERE id = ?");
            $del_stmt->bind_param("i", $id);
            $del_stmt->execute();
            $del_stmt->close();
            header("Location: ".$_SERVER['PHP_SELF']."?updated=1");
            exit();
        } else {
            header("Location: ".$_SERVER['PHP_SELF']."?error=".urlencode($stmt->error));
            exit();
        }
        $stmt->close();
    } else {
        $stmt = $conn->prepare("UPDATE $table_name SET name = ?, workplace = ? WHERE id = ?");
        $stmt->bind_param("ssi", $name, $workplace, $id);
        if ($stmt->execute()) {
            header("Location: ".$_SERVER['PHP_SELF']."?updated=1");
            exit();
        } else {
            header("Location: ".$_SERVER['PHP_SELF']."?error=".urlencode($stmt->error));
            exit();
        }
        $stmt->close();
    }
}

// Fetch students
$selected_department = $_GET['department'] ?? null;
$students = [];

if ($selected_department) {
    $table_name = array_search($selected_department, [
        'CO Dept' => 'cse_students',
        'IT Dept' => 'students',
        'ENTC Dept' => 'entc_students',
        'EE Dept' => 'electrical_students',
        'MECH Dept' => 'mechanical_students',
        'CE Dept' => 'civil_students'
    ]);
    $sql = "SELECT *, '$table_name' as table_name FROM $table_name";
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $students[] = $row;
        }
    }
} else {
    $tables = ['students', 'cse_students', 'entc_students', 'electrical_students', 'mechanical_students', 'civil_students'];
    foreach ($tables as $table) {
        $sql = "SELECT *, '$table' as table_name FROM $table";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $students[] = $row;
            }
        }
    }
}

$conn->close();

$department_files = [
    'IT Dept' => 'IT.php',
    'CO Dept' => 'CO.php',
    'EE Dept' => 'EE.php',
    'ENTC Dept' => 'ENTC.php',
    'CE Dept' => 'CE.php',
    'MECH Dept' => 'MECH.php'
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }
        .admin-dashboard {
            width: 80%;
            margin: 0 auto;
        }
        header {
            text-align: center;
            padding: 20px;
            background-color: #333;
            color: white;
            position: relative;
        }
        nav {
            display: flex;
            justify-content: center;
            background-color: #4CAF50;
            padding: 10px 0;
        }
        nav a {
            margin: 0 15px;
            color: white;
            text-decoration: none;
        }
        nav a:hover {
            text-decoration: underline;
        }
        .section {
            display: none;
        }
        .section.active {
            display: block;
        }
        h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        input[type="text"], select {
            padding: 8px;
            margin-top: 5px;
            width: 100%;
            box-sizing: border-box;
        }
        .add-student-form, .edit-student-form {
            background-color: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            margin-top: 30px;
        }
        .button-group {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        .button-group button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        .button-group button:hover {
            background-color: #45a049;
        }
        .selected {
            background-color: #e0f7fa;
        }
        .dropdown {
            position: relative;
            display: inline-block;
        }
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
        }
        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }
        .dropdown:hover .dropdown-content {
            display: block;
        }
        .action-links a {
            color: #4CAF50;
            text-decoration: none;
            margin-right: 10px;
        }
        .action-links a:hover {
            text-decoration: underline;
        }
        .action-links a.delete {
            color: #e74c3c;
        }
        .work-location {
            min-width: 150px;
        }
        .logout-btn {
            position: absolute;
            top: 20px;
            right: 20px;
            padding: 5px 15px;
            background-color: #f44336;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
        }
        .logout-btn:hover {
            background-color: #d32f2f;
        }
    </style>
</head>
<body>
    <div class="admin-dashboard">
        <header>
            <h1>Admin Dashboard</h1>
            <a href="?logout=1" class="logout-btn">Logout</a>
        </header>

        <nav>
            <a href="#" onclick="showSection('add-student')">Add Student</a>
            <a href="#" onclick="showSection('view-students')">View Students</a>
            <div class="dropdown">
                <a href="#">Departments ▼</a>
                <div class="dropdown-content">
                    <a href="?">All Departments</a>
                    <?php foreach ($department_files as $dept => $file): ?>
                        <a href="<?= $file ?>"><?= htmlspecialchars($dept) ?></a>
                    <?php endforeach; ?>
                </div>
            </div>
        </nav>

        <!-- Add Student Section -->
        <section id="add-student" class="section">
            <h2>Add New Student</h2>
            <div class="add-student-form">
                <form method="POST" action="">
                    <label for="name">Name:</label><br>
                    <input type="text" id="name" name="name" placeholder="Enter Name" required><br><br>

                    <label for="work-location">Work Location:</label><br>
                    <input type="text" id="work-location" name="work-location" placeholder="Enter Work Location" required><br><br>

                    <label for="department">Department:</label><br>
                    <select id="department" name="department" required>
                        <option value="">Select Department</option>
                        <?php foreach (array_keys($department_files) as $dept): ?>
                            <option value="<?= htmlspecialchars($dept) ?>"><?= htmlspecialchars($dept) ?></option>
                        <?php endforeach; ?>
                    </select><br><br>

                    <button type="submit" name="add_student">Add Student</button>
                </form>
            </div>
        </section>

        <!-- View Students Section -->
        <section id="view-students" class="section active">
            <h2>Students List</h2>
            
            <?php if (!empty($selected_department)): ?>
                <p>Showing students from: <strong><?= htmlspecialchars($selected_department) ?></strong></p>
                <a href="?">Show all departments</a>
            <?php else: ?>
                <p>Showing students from all departments</p>
            <?php endif; ?>
            
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th class="work-location">Work Location</th>
                        <th>Department</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center;">No students found</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($students as $index => $student): ?>
                            <tr id="student-row-<?= $index ?>">
                                <td>
                                    <span id="name-display-<?= $index ?>"><?= htmlspecialchars($student['name'] ?? '') ?></span>
                                    <input type="text" id="name-edit-<?= $index ?>" value="<?= htmlspecialchars($student['name'] ?? '') ?>" style="display:none;">
                                </td>
                                <td class="work-location">
                                    <span id="location-display-<?= $index ?>"><?= htmlspecialchars($student['workplace'] ?? 'Not specified') ?></span>
                                    <input type="text" id="location-edit-<?= $index ?>" value="<?= htmlspecialchars($student['workplace'] ?? '') ?>" style="display:none;">
                                </td>
                                <td>
                                    <span id="dept-display-<?= $index ?>"><?= htmlspecialchars(getDepartmentFromTable($student['table_name'] ?? 'students')) ?></span>
                                    <select id="dept-edit-<?= $index ?>" style="display:none;">
                                        <?php foreach (array_keys($department_files) as $dept): ?>
                                            <option value="<?= htmlspecialchars($dept) ?>" <?= ($dept == getDepartmentFromTable($student['table_name'] ?? 'students')) ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($dept) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                                <td class="action-links">
                                    <a href="?delete_id=<?= $student['id'] ?>&table=<?= $student['table_name'] ?? 'students' ?>" 
                                       class="delete" 
                                       onclick="return confirm('Are you sure you want to delete this student?')">Delete</a>
                                    <a href="#" id="edit-btn-<?= $index ?>" onclick="enableEdit(<?= $index ?>)">Edit</a>
                                    <a href="#" id="save-btn-<?= $index ?>" style="display:none;" 
                                       onclick="saveChanges(<?= $index ?>, <?= $student['id'] ?>, '<?= $student['table_name'] ?? 'students' ?>')">Save</a>
                                    <a href="#" id="cancel-btn-<?= $index ?>" style="display:none;" 
                                       onclick="cancelEdit(<?= $index ?>)">Cancel</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>
    </div>

    <script>
        // Show the selected section
        function showSection(sectionId) {
            document.querySelectorAll('.section').forEach(section => {
                section.classList.remove('active');
            });
            document.getElementById(sectionId).classList.add('active');
        }

        // Enable editing for a student
        function enableEdit(index) {
            document.getElementById(`name-display-${index}`).style.display = 'none';
            document.getElementById(`name-edit-${index}`).style.display = 'inline';
            
            document.getElementById(`location-display-${index}`).style.display = 'none';
            document.getElementById(`location-edit-${index}`).style.display = 'inline';
            
            document.getElementById(`dept-display-${index}`).style.display = 'none';
            document.getElementById(`dept-edit-${index}`).style.display = 'inline';

            document.getElementById(`edit-btn-${index}`).style.display = 'none';
            document.getElementById(`save-btn-${index}`).style.display = 'inline';
            document.getElementById(`cancel-btn-${index}`).style.display = 'inline';

            document.getElementById(`student-row-${index}`).classList.add('selected');
        }

        // Cancel editing
        function cancelEdit(index) {
            document.getElementById(`name-display-${index}`).style.display = 'inline';
            document.getElementById(`name-edit-${index}`).style.display = 'none';
            
            document.getElementById(`location-display-${index}`).style.display = 'inline';
            document.getElementById(`location-edit-${index}`).style.display = 'none';
            
            document.getElementById(`dept-display-${index}`).style.display = 'inline';
            document.getElementById(`dept-edit-${index}`).style.display = 'none';

            document.getElementById(`edit-btn-${index}`).style.display = 'inline';
            document.getElementById(`save-btn-${index}`).style.display = 'none';
            document.getElementById(`cancel-btn-${index}`).style.display = 'none';

            document.getElementById(`student-row-${index}`).classList.remove('selected');
        }

        // Save changes for a student
        function saveChanges(index, id, table_name) {
            const name = document.getElementById(`name-edit-${index}`).value;
            const location = document.getElementById(`location-edit-${index}`).value;
            const deptSelect = document.getElementById(`dept-edit-${index}`);
            const department = deptSelect.options[deptSelect.selectedIndex].value;

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '';

            const table_map = {
                'IT Dept': 'students',
                'CO Dept': 'cse_students',
                'ENTC Dept': 'entc_students',
                'EE Dept': 'electrical_students',
                'MECH Dept': 'mechanical_students',
                'CE Dept': 'civil_students'
            };
            
            const new_table_name = table_map[department] || 'students';

            const fields = [
                { name: 'id', value: id },
                { name: 'name', value: name },
                { name: 'work-location', value: location },
                { name: 'department', value: department },
                { name: 'table_name', value: new_table_name },
                { name: 'original_table', value: table_name },
                { name: 'edit_student', value: '1' }
            ];

            fields.forEach(field => {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = field.name;
                input.value = field.value;
                form.appendChild(input);
            });

            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>