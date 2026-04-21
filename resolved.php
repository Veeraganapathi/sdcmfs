<?php
require_once '../includes/config.php';
if (!isLoggedIn('staff')) redirect('../index.html');

$staff_db_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

$complaints = mysqli_query($conn, "
    SELECT c.*, s.full_name as student_name, s.student_id as stu_id, s.department
    FROM complaints c
    JOIN students s ON c.student_id = s.id
    WHERE c.assigned_staff_id = $staff_db_id AND c.status = 'resolved'
    ORDER BY c.resolved_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resolved Complaints - Staff</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">👨‍🏫</div>
        <div class="sidebar-title"><h3>Staff Portal</h3><p>Complaint System</p></div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar"><?= strtoupper(substr($name,0,1)) ?></div>
        <div class="user-info"><h4><?= htmlspecialchars($name) ?></h4><p><?= htmlspecialchars($_SESSION['staff_id']) ?></p></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main Menu</div>
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="my_complaints.php" class="nav-item"><i class="fas fa-clipboard-list"></i> Assigned Complaints</a>
        <a href="resolved.php" class="nav-item active"><i class="fas fa-check-double"></i> Resolved</a>
        <div class="nav-section-label">Account</div>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar"><h2>✅ Resolved Complaints</h2></div>
    <div class="page-content">
        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-check-double"></i> Complaints I Resolved</div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr><th>Complaint No</th><th>Student</th><th>Department</th><th>Category</th><th>Subject</th><th>My Remark</th><th>Resolved On</th></tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($complaints) === 0): ?>
                        <tr><td colspan="7">
                            <div class="empty-state"><i class="fas fa-check-circle"></i><h3>No resolved complaints yet</h3></div>
                        </td></tr>
                        <?php else: while ($c = mysqli_fetch_assoc($complaints)): ?>
                        <tr>
                            <td><strong><?= $c['complaint_no'] ?></strong></td>
                            <td><?= htmlspecialchars($c['student_name']) ?><br><small><?= $c['stu_id'] ?></small></td>
                            <td><?= htmlspecialchars($c['department']) ?></td>
                            <td><?= htmlspecialchars($c['category']) ?></td>
                            <td><?= htmlspecialchars(substr($c['subject'],0,40)) ?>...</td>
                            <td style="font-size:0.85rem"><?= htmlspecialchars(substr($c['staff_remark'] ?? 'N/A', 0, 60)) ?></td>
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
