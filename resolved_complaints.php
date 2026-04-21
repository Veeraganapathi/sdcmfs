<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.html');
$name = $_SESSION['name'];

$complaints = mysqli_query($conn, "
    SELECT c.*, s.full_name as student_name, s.department,
           st.full_name as staff_name
    FROM complaints c 
    JOIN students s ON c.student_id = s.id
    LEFT JOIN staff st ON c.assigned_staff_id = st.id
    WHERE c.status = 'resolved'
    ORDER BY c.resolved_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Resolved Complaints - Admin</title>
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
        <a href="resolved_complaints.php" class="nav-item active"><i class="fas fa-check-double"></i> Resolved</a>
        <a href="feedback.php" class="nav-item"><i class="fas fa-comments"></i> Feedback</a>
        <a href="students.php" class="nav-item"><i class="fas fa-users"></i> Students</a>
        <a href="staff.php" class="nav-item"><i class="fas fa-chalkboard-teacher"></i> Staff</a>
        <a href="staff_register.php" class="nav-item"><i class="fas fa-user-plus"></i> Add Staff</a>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar"><h2>✅ Resolved Complaints</h2></div>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-check-double"></i> Resolved Complaints</div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Comp No</th><th>Student</th><th>Category</th><th>Subject</th><th>Resolved By</th><th>Admin Remark</th><th>Resolved Date</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($complaints) === 0): ?>
                        <tr><td colspan="7"><div class="empty-state"><i class="fas fa-check-circle"></i><h3>No resolved complaints yet</h3></div></td></tr>
                        <?php else: while ($c = mysqli_fetch_assoc($complaints)): ?>
                        <tr>
                            <td><strong><?= $c['complaint_no'] ?></strong></td>
                            <td><?= htmlspecialchars($c['student_name']) ?><br><small><?= $c['department'] ?></small></td>
                            <td><?= $c['category'] ?></td>
                            <td><?= htmlspecialchars(substr($c['subject'],0,40)) ?>...</td>
                            <td><?= $c['staff_name'] ?? 'Admin' ?></td>
                            <td><?= htmlspecialchars(substr($c['admin_remark'] ?? 'N/A', 0, 60)) ?></td>
                            <td><?= $c['resolved_at'] ? date('d M Y', strtotime($c['resolved_at'])) : '-' ?></td>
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
