<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.html');

$name = $_SESSION['name'];

// Stats
$total_students   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM students"))['c'];
$total_staff      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM staff"))['c'];
$total_complaints = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints"))['c'];
$pending          = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE status='pending'"))['c'];
$in_progress      = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE status='in_progress'"))['c'];
$resolved         = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM complaints WHERE status='resolved'"))['c'];
$total_feedback   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as c FROM feedback"))['c'];

// Recent complaints
$complaints = mysqli_query($conn, "
    SELECT c.*, s.full_name as student_name, s.department
    FROM complaints c 
    JOIN students s ON c.student_id = s.id
    ORDER BY c.created_at DESC LIMIT 10
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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
        <a href="dashboard.php" class="nav-item active"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="nav-section-label">Manage</div>
        <a href="complaints.php" class="nav-item"><i class="fas fa-clipboard-list"></i> All Complaints <span class="badge-count"><?= $pending ?></span></a>
        <a href="resolved_complaints.php" class="nav-item"><i class="fas fa-check-double"></i> Resolved</a>
        <a href="feedback.php" class="nav-item"><i class="fas fa-comments"></i> Feedback</a>
        <a href="students.php" class="nav-item"><i class="fas fa-users"></i> Students</a>
        <a href="staff.php" class="nav-item"><i class="fas fa-chalkboard-teacher"></i> Staff</a>
        <a href="staff_register.php" class="nav-item"><i class="fas fa-user-plus"></i> Add Staff</a>
        <div class="nav-section-label">Account</div>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<div class="main-content">
    <div class="topbar">
        <h2>Admin Dashboard</h2>
        <div class="topbar-actions">
            <span style="font-size:0.85rem;color:var(--gray)">Welcome, <?= htmlspecialchars($name) ?></span>
        </div>
    </div>

    <div class="page-content">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-users"></i></div>
                <div class="stat-info"><h3><?= $total_students ?></h3><p>Total Students</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-chalkboard-teacher"></i></div>
                <div class="stat-info"><h3><?= $total_staff ?></h3><p>Total Staff</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon gold"><i class="fas fa-clock"></i></div>
                <div class="stat-info"><h3><?= $pending ?></h3><p>Pending</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon blue"><i class="fas fa-spinner"></i></div>
                <div class="stat-info"><h3><?= $in_progress ?></h3><p>In Progress</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-info"><h3><?= $resolved ?></h3><p>Resolved</p></div>
            </div>
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-comment-dots"></i></div>
                <div class="stat-info"><h3><?= $total_feedback ?></h3><p>Feedbacks</p></div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-list"></i> Recent Complaints</div>
                <a href="complaints.php" class="btn btn-outline btn-sm">View All</a>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Complaint No</th>
                            <th>Student</th>
                            <th>Department</th>
                            <th>Category</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($complaints) === 0): ?>
                        <tr><td colspan="8">
                            <div class="empty-state"><i class="fas fa-inbox"></i><h3>No complaints yet</h3></div>
                        </td></tr>
                        <?php else: while ($c = mysqli_fetch_assoc($complaints)): ?>
                        <tr>
                            <td><strong><?= $c['complaint_no'] ?></strong></td>
                            <td><?= htmlspecialchars($c['student_name']) ?></td>
                            <td><?= $c['department'] ?></td>
                            <td><?= $c['category'] ?></td>
                            <td><?= getPriorityBadge($c['priority']) ?></td>
                            <td><?= getStatusBadge($c['status']) ?></td>
                            <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                            <td><a href="view_complaint.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> View</a></td>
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
