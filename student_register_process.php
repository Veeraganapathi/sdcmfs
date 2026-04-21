<?php
// php/student_register_process.php
require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name       = sanitize($_POST['full_name']);
    $student_id      = sanitize($_POST['student_id']);
    $email           = sanitize($_POST['email']);
    $phone           = sanitize($_POST['phone']);
    $department      = sanitize($_POST['department']);
    $year_of_study   = sanitize($_POST['year_of_study']);
    $password        = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if ($password !== $confirm_password) {
        redirect('../student/register.php?error=Passwords do not match!');
    }

    if (strlen($password) < 6) {
        redirect('../student/register.php?error=Password must be at least 6 characters!');
    }

    // Check duplicate
    $check = mysqli_query($conn, "SELECT id FROM students WHERE student_id='$student_id' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        redirect('../student/register.php?error=Student ID or Email already exists!');
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO students (student_id, full_name, email, password, department, year_of_study, phone)
            VALUES ('$student_id', '$full_name', '$email', '$hashed_password', '$department', '$year_of_study', '$phone')";

    if (mysqli_query($conn, $sql)) {
        redirect('../student/register.php?success=1');
    } else {
        redirect('../student/register.php?error=Registration failed. Please try again.');
    }
}
?>
