<?php 
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'student_management');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// User credentials with all dashboards
$users = [
    'admin' => ['password' => 'admin123', 'dashboard' => 'Admin.php'],
    'principal'=>['password'=>'pe123', 'dashboard' => 'principal.php'],
    'ce_user' => ['password' => 'cepass', 'dashboard' => 'ce.php'],
    'co_user' => ['password' => 'copass', 'dashboard' => 'co.php'], 
    'ee_user' => ['password' => 'eepass', 'dashboard' => 'ee.php'],
    'entc_user' => ['password' => 'entcpass', 'dashboard' => 'Entc.php'],
    'it_user' => ['password' => 'itpass', 'dashboard' => 'IT.php'],
    'mech_user' => ['password' => 'mechpass', 'dashboard' => 'Mech.php'],
    'ce_students' => ['password' => 'ce123', 'dashboard' => 'ce_students.php'],
    'co_students' => ['password' => 'co123', 'dashboard' => 'co_students.php'],
    'ee_students' => ['password' => 'ee123', 'dashboard' => 'ee_students.php'],
    'entc_students' => ['password' => 'entc123', 'dashboard' => 'entc_student.php'],
    'it_students' => ['password' => 'it123', 'dashboard' => 'IT_students.php'],
    'mech_students' => ['password' => 'mech123', 'dashboard' => 'mech_students.php'],
    'IThod' =>  ['password'=>'ithod@123','dashboard' => 'ITHod.php'],
    'csehod' =>  ['password'=>'csehod@123','dashboard' => 'csehod.php'],
    'Entchod' =>  ['password'=>'Entchod@123','dashboard' => 'Entchod.php'],
    'eehod' =>  ['password'=>'eehod@123','dashboard' => 'eehod.php'],
    'Mechhod' =>  ['password'=>'Mechhod@123','dashboard' => 'Mechhod.php'],
    'cehod' =>  ['password'=>'cehod@123','dashboard' => 'cehod.php']



];

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (isset($users[$username]) && $users[$username]['password'] === $password) {
        $_SESSION['username'] = $username;
        header("Location: " . $users[$username]['dashboard']);
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-image: url('https://cod.sveri.ac.in/images/slider/COLLEGE%20PHOTO%201.jpg');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        
        .login-container {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
            width: 300px;
            text-align: center;
        }

        .login-container img {
            width: 120px;
            height: 120px;
            margin-bottom: 20px;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-group input {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            margin-top: 10px;
        }

        .input-group input:focus {
            border-color: #4CAF50;
            outline: none;
        }

        .submit-btn {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 15px;
        }

        .submit-btn:hover {
            background-color: #45a049;
        }

        .error-message {
            color: red;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <img src="https://coe.sveri.ac.in/wp-content/themes/SVERICoE/images/sverilogo.png" alt="Logo">
        <form action="login.php" method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Enter your Username" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Enter your Password" required>
            </div>
            <button type="submit" class="submit-btn">Login</button>
            <?php if (!empty($error)) { echo "<p class='error-message'>$error</p>"; } ?>
        </form>
    </div>
</body>
</html>
