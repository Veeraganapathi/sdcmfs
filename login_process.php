<?php
// php/login_process.php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role     = sanitize($_POST['role']);
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];

    if ($role === 'admin') {
        $sql = "SELECT * FROM admin WHERE username = '$username' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']   = $row['id'];
                $_SESSION['role']      = 'admin';
                $_SESSION['username']  = $row['username'];
                $_SESSION['name']      = $row['full_name'];
                redirect('../admin/dashboard.php');
            }
        }

    } elseif ($role === 'staff') {
        $sql = "SELECT * FROM staff WHERE staff_id = '$username' AND status='active' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']  = $row['id'];
                $_SESSION['role']     = 'staff';
                $_SESSION['staff_id'] = $row['staff_id'];
                $_SESSION['name']     = $row['full_name'];
                redirect('../staff/dashboard.php');
            }
        }

    } elseif ($role === 'student') {
        $sql = "SELECT * FROM students WHERE student_id = '$username' AND status='active' LIMIT 1";
        $result = mysqli_query($conn, $sql);
        if ($row = mysqli_fetch_assoc($result)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['user_id']    = $row['id'];
                $_SESSION['role']       = 'student';
                $_SESSION['student_id'] = $row['student_id'];
                $_SESSION['name']       = $row['full_name'];
                redirect('../student/dashboard.php');
            }
        }
    }

    redirect('../index.html?error=' . urlencode('Invalid credentials. Please try again.'));
}
?>
