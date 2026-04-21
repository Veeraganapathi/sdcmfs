<?php
require_once '../includes/config.php';
if (!isLoggedIn('student')) redirect('../index.html');

$student_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM students WHERE id=$student_id"));
$success = $error = '';

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $phone = sanitize($_POST['phone']);
    $email = sanitize($_POST['email']);
    mysqli_query($conn, "UPDATE students SET phone='$phone', email='$email' WHERE id=$student_id");
    $success = "Profile updated successfully!";
    $student['phone'] = $phone;
    $student['email'] = $email;
}

// Change password
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $old_pw  = $_POST['old_password'];
    $new_pw  = $_POST['new_password'];
    $conf_pw = $_POST['confirm_password'];
    if (!password_verify($old_pw, $student['password'])) {
        $error = "Current password is incorrect!";
    } elseif ($new_pw !== $conf_pw) {
        $error = "New passwords do not match!";
    } elseif (strlen($new_pw) < 6) {
        $error = "Password must be at least 6 characters!";
    } else {
        $hashed = password_hash($new_pw, PASSWORD_DEFAULT);
        mysqli_query($conn, "UPDATE students SET password='$hashed' WHERE id=$student_id");
        $success = "Password changed successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Student</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .profile-avatar {
            width: 90px; height: 90px;
            background: linear-gradient(135deg, var(--blue), var(--accent));
            border-radius: 50%; display: flex; align-items: center;
            justify-content: center; font-size: 36px; color: white;
            font-weight: 700; margin: 0 auto 16px;
        }
        .profile-card { text-align: center; padding: 30px; }
        .profile-card h3 { font-size: 1.3rem; font-family: 'Playfair Display', serif; color: var(--navy); }
        .profile-card p { color: var(--gray); font-size: 0.9rem; margin-top: 4px; }
        .info-chip {
            display: inline-block; background: var(--light);
            border-radius: 20px; padding: 6px 16px; font-size: 0.82rem;
            color: var(--blue); font-weight: 600; margin: 4px;
        }
    </style>
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🎓</div>
        <div class="sidebar-title"><h3>Complaint System</h3><p>Student Portal</p></div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar"><?= strtoupper(substr($name,0,1)) ?></div>
        <div class="user-info"><h4><?= htmlspecialchars($name) ?></h4><p><?= htmlspecialchars($_SESSION['student_id']) ?></p></div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="complaint.php" class="nav-item"><i class="fas fa-plus-circle"></i> New Complaint</a>
        <a href="my_complaints.php" class="nav-item"><i class="fas fa-list-alt"></i> My Complaints</a>
        <a href="feedback.php" class="nav-item"><i class="fas fa-comment-dots"></i> Submit Feedback</a>
        <a href="profile.php" class="nav-item active"><i class="fas fa-user"></i> My Profile</a>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar"><h2>My Profile</h2></div>
    <div class="page-content">
        <?php if ($success): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
        <?php if ($error): ?><div class="alert alert-error"><i class="fas fa-times-circle"></i> <?= $error ?></div><?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 2fr;gap:24px">
            <!-- Profile Card -->
            <div class="card">
                <div class="profile-card">
                    <div class="profile-avatar"><?= strtoupper(substr($name,0,1)) ?></div>
                    <h3><?= htmlspecialchars($student['full_name']) ?></h3>
                    <p><?= htmlspecialchars($student['email']) ?></p>
                    <div style="margin-top:16px">
                        <div class="info-chip"><i class="fas fa-id-badge"></i> <?= htmlspecialchars($student['student_id']) ?></div>
                        <div class="info-chip"><i class="fas fa-building"></i> <?= htmlspecialchars($student['department']) ?></div>
                        <div class="info-chip"><i class="fas fa-calendar"></i> <?= htmlspecialchars($student['year_of_study']) ?></div>
                        <div class="info-chip"><i class="fas fa-phone"></i> <?= htmlspecialchars($student['phone'] ?? 'N/A') ?></div>
                    </div>
                    <div style="margin-top:16px">
                        <span class="badge <?= $student['status']==='active'?'badge-resolved':'badge-rejected' ?>">
                            <?= ucfirst($student['status']) ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Edit Forms -->
            <div>
                <div class="card" style="margin-bottom:20px">
                    <div class="card-header"><div class="card-title"><i class="fas fa-edit"></i> Update Contact Info</div></div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($student['email']) ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" class="form-control" name="phone" value="<?= htmlspecialchars($student['phone'] ?? '') ?>">
                                </div>
                            </div>
                            <button type="submit" name="update_profile" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
                        </form>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header"><div class="card-title"><i class="fas fa-lock"></i> Change Password</div></div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label class="form-label">Current Password</label>
                                <input type="password" class="form-control" name="old_password" required>
                            </div>
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">New Password</label>
                                    <input type="password" class="form-control" name="new_password" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Confirm Password</label>
                                    <input type="password" class="form-control" name="confirm_password" required>
                                </div>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-warning"><i class="fas fa-key"></i> Change Password</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
