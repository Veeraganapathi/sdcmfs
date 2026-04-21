<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.html');

$name = $_SESSION['name'];

// Toggle status
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $sid = (int)$_GET['toggle'];
    mysqli_query($conn, "UPDATE students SET status = IF(status='active','inactive','active') WHERE id=$sid");
    header("Location: students.php?msg=updated"); exit();
}

$students = mysqli_query($conn, "
    SELECT s.*, 
           COUNT(c.id) as total_complaints,
           SUM(c.status='resolved') as resolved_count
    FROM students s
    LEFT JOIN complaints c ON s.id = c.student_id
    GROUP BY s.id
    ORDER BY s.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Students - Admin</title>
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
        <div class="nav-section-label">Overview</div>
        <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="nav-section-label">Manage</div>
        <a href="complaints.php" class="nav-item"><i class="fas fa-clipboard-list"></i> All Complaints</a>
        <a href="resolved_complaints.php" class="nav-item"><i class="fas fa-check-double"></i> Resolved</a>
        <a href="feedback.php" class="nav-item"><i class="fas fa-comments"></i> Feedback</a>
        <a href="students.php" class="nav-item active"><i class="fas fa-users"></i> Students</a>
        <a href="staff.php" class="nav-item"><i class="fas fa-chalkboard-teacher"></i> Staff</a>
        <a href="staff_register.php" class="nav-item"><i class="fas fa-user-plus"></i> Add Staff</a>
        <div class="nav-section-label">Account</div>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar"><h2>Manage Students</h2></div>
    <div class="page-content">
        <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Student status updated!</div>
        <?php endif; ?>
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-users"></i> All Registered Students</div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Student ID</th><th>Name</th><th>Department</th><th>Year</th><th>Email</th><th>Phone</th><th>Complaints</th><th>Status</th><th>Action</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($students) === 0): ?>
                        <tr><td colspan="9"><div class="empty-state"><i class="fas fa-users"></i><h3>No students registered yet</h3></div></td></tr>
                        <?php else: while ($s = mysqli_fetch_assoc($students)): ?>
                        <tr>
                            <td><strong><?= htmlspecialchars($s['student_id']) ?></strong></td>
                            <td><?= htmlspecialchars($s['full_name']) ?></td>
                            <td><?= htmlspecialchars($s['department']) ?></td>
                            <td><?= htmlspecialchars($s['year_of_study']) ?></td>
                            <td><?= htmlspecialchars($s['email']) ?></td>
                            <td><?= htmlspecialchars($s['phone'] ?? '-') ?></td>
                            <td>
                                <span style="color:var(--blue);font-weight:600"><?= $s['total_complaints'] ?></span>
                                <?php if ($s['total_complaints'] > 0): ?>
                                <small style="color:var(--gray)"> (<?= $s['resolved_count'] ?> resolved)</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($s['status'] === 'active'): ?>
                                    <span class="badge badge-resolved">Active</span>
                                <?php else: ?>
                                    <span class="badge badge-rejected">Inactive</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="students.php?toggle=<?= $s['id'] ?>" class="btn btn-sm <?= $s['status']==='active'?'btn-danger':'btn-success' ?>"
                                   onclick="return confirm('Toggle student status?')">
                                    <?= $s['status']==='active' ? '<i class="fas fa-ban"></i> Deactivate' : '<i class="fas fa-check"></i> Activate' ?>
                                </a>
                            </td>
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
