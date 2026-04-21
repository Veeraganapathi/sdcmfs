<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.html');

$name = $_SESSION['name'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $staff_id   = sanitize($_POST['staff_id']);
    $full_name  = sanitize($_POST['full_name']);
    $email      = sanitize($_POST['email']);
    $department = sanitize($_POST['department']);
    $phone      = sanitize($_POST['phone']);
    $password   = $_POST['password'];

    $check = mysqli_query($conn, "SELECT id FROM staff WHERE staff_id='$staff_id' OR email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $error = "Staff ID or Email already exists!";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO staff (staff_id, full_name, email, password, department, phone)
                VALUES ('$staff_id', '$full_name', '$email', '$hashed', '$department', '$phone')";
        if (mysqli_query($conn, $sql)) {
            $success = "Staff member registered successfully!";
        } else {
            $error = "Registration failed. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Staff - Admin</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🛡️</div>
        <div class="sidebar-title"><h3>Admin Panel</h3><p>Complaint System</p></div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar">A</div>
        <div class="user-info"><h4><?= htmlspecialchars($name) ?></h4><p>Administrator</p></div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="complaints.php" class="nav-item"><i class="fas fa-clipboard-list"></i> All Complaints</a>
        <a href="resolved_complaints.php" class="nav-item"><i class="fas fa-check-double"></i> Resolved</a>
        <a href="feedback.php" class="nav-item"><i class="fas fa-comments"></i> Feedback</a>
        <a href="students.php" class="nav-item"><i class="fas fa-users"></i> Students</a>
        <a href="staff.php" class="nav-item"><i class="fas fa-chalkboard-teacher"></i> Staff</a>
        <a href="staff_register.php" class="nav-item active"><i class="fas fa-user-plus"></i> Add Staff</a>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar"><h2>Add New Staff Member</h2></div>
    <div class="page-content">
        <div class="card" style="max-width:700px">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-user-plus"></i> Staff Registration</div>
            </div>
            <div class="card-body">
                <?php if ($success): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
                <?php endif; ?>
                <?php if ($error): ?>
                <div class="alert alert-error"><i class="fas fa-times-circle"></i> <?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Full Name *</label>
                            <input type="text" class="form-control" name="full_name" placeholder="Staff full name" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Staff ID *</label>
                            <input type="text" class="form-control" name="staff_id" placeholder="e.g. STF003" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" placeholder="staff@college.edu" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Phone</label>
                            <input type="tel" class="form-control" name="phone" placeholder="10-digit number">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Department *</label>
                            <select class="form-control" name="department" required>
                                <option value="">Select Department</option>
                                <option>Computer Science</option>
                                <option>Information Technology</option>
                                <option>Electronics & Communication</option>
                                <option>Mechanical Engineering</option>
                                <option>Civil Engineering</option>
                                <option>Examination Cell</option>
                                <option>Administration</option>
                                <option>Hostel Office</option>
                                <option>Library</option>
                                <option>Transport</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Password *</label>
                            <input type="password" class="form-control" name="password" placeholder="Set staff password" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-user-plus"></i> Register Staff</button>
                    <a href="staff.php" class="btn btn-outline" style="margin-left:10px"><i class="fas fa-list"></i> View All Staff</a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
