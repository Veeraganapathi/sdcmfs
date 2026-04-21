<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.html');
$name = $_SESSION['name'];

$feedbacks = mysqli_query($conn, "
    SELECT f.*, s.full_name as student_name, s.student_id as stu_id
    FROM feedback f
    JOIN students s ON f.student_id = s.id
    ORDER BY f.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Feedback - Admin</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .stars { color: var(--gold); font-size: 14px; }
    </style>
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
        <a href="feedback.php" class="nav-item active"><i class="fas fa-comments"></i> Feedback</a>
        <a href="students.php" class="nav-item"><i class="fas fa-users"></i> Students</a>
        <a href="staff.php" class="nav-item"><i class="fas fa-chalkboard-teacher"></i> Staff</a>
        <a href="staff_register.php" class="nav-item"><i class="fas fa-user-plus"></i> Add Staff</a>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar"><h2>Student Feedback</h2></div>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-comments"></i> All Feedback</div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Student</th><th>Type</th><th>Subject</th><th>Message</th><th>Rating</th><th>Status</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($feedbacks) === 0): ?>
                        <tr><td colspan="7"><div class="empty-state"><i class="fas fa-comments"></i><h3>No feedback yet</h3></div></td></tr>
                        <?php else: while ($f = mysqli_fetch_assoc($feedbacks)): ?>
                        <tr>
                            <td><?= htmlspecialchars($f['student_name']) ?><br><small><?= $f['stu_id'] ?></small></td>
                            <td><span class="badge badge-progress"><?= ucfirst(str_replace('_',' ',$f['feedback_type'])) ?></span></td>
                            <td><?= htmlspecialchars(substr($f['subject'],0,35)) ?></td>
                            <td style="max-width:200px;word-break:break-word;font-size:0.82rem"><?= htmlspecialchars(substr($f['message'],0,80)) ?>...</td>
                            <td class="stars"><?= str_repeat('★',$f['rating']) ?><?= str_repeat('☆',5-$f['rating']) ?></td>
                            <td><?= getStatusBadge($f['status']) ?></td>
                            <td><?= date('d M Y', strtotime($f['created_at'])) ?></td>
                        </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</body>
</html>
