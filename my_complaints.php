<?php
require_once '../includes/config.php';
if (!isLoggedIn('staff')) redirect('../index.html');

$staff_db_id = $_SESSION['user_id'];
$name = $_SESSION['name'];

$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';
$where_filter = $filter !== 'all' ? "AND c.status='$filter'" : "";

$complaints = mysqli_query($conn, "
    SELECT c.*, s.full_name as student_name, s.student_id as stu_id, s.department, s.email as stu_email, s.phone as stu_phone
    FROM complaints c
    JOIN students s ON c.student_id = s.id
    WHERE c.assigned_staff_id = $staff_db_id $where_filter
    ORDER BY c.created_at DESC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Complaints - Staff</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .filter-tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-tab {
            padding: 8px 18px; border-radius: 8px; font-size: 0.85rem;
            font-weight: 600; text-decoration: none;
            border: 2px solid #e5e9f0; color: var(--gray); background: white;
            transition: all 0.2s;
        }
        .filter-tab.active, .filter-tab:hover {
            border-color: var(--blue); background: var(--blue); color: white;
        }
    </style>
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
        <a href="my_complaints.php" class="nav-item active"><i class="fas fa-clipboard-list"></i> Assigned Complaints</a>
        <a href="resolved.php" class="nav-item"><i class="fas fa-check-double"></i> Resolved</a>
        <div class="nav-section-label">Account</div>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<div class="main-content">
    <div class="topbar">
        <h2>Assigned Complaints</h2>
    </div>
    <div class="page-content">

        <div class="filter-tabs">
            <a href="my_complaints.php?filter=all" class="filter-tab <?= $filter==='all'?'active':'' ?>">All</a>
            <a href="my_complaints.php?filter=pending" class="filter-tab <?= $filter==='pending'?'active':'' ?>">Pending</a>
            <a href="my_complaints.php?filter=in_progress" class="filter-tab <?= $filter==='in_progress'?'active':'' ?>">In Progress</a>
            <a href="my_complaints.php?filter=resolved" class="filter-tab <?= $filter==='resolved'?'active':'' ?>">Resolved</a>
        </div>

        <div class="card">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-clipboard-list"></i> My Assigned Complaints</div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Complaint No</th>
                            <th>Student</th>
                            <th>Department</th>
                            <th>Category</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($complaints) === 0): ?>
                        <tr><td colspan="9">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3>No complaints assigned to you yet</h3>
                                <p>Admin will assign complaints to you soon.</p>
                            </div>
                        </td></tr>
                        <?php else: while ($c = mysqli_fetch_assoc($complaints)): ?>
                        <tr>
                            <td><strong><?= $c['complaint_no'] ?></strong></td>
                            <td>
                                <?= htmlspecialchars($c['student_name']) ?><br>
                                <small style="color:var(--gray)"><?= htmlspecialchars($c['stu_id']) ?></small>
                            </td>
                            <td><?= htmlspecialchars($c['department']) ?></td>
                            <td><?= htmlspecialchars($c['category']) ?></td>
                            <td><?= htmlspecialchars(substr($c['subject'],0,35)) ?>...</td>
                            <td><?= getPriorityBadge($c['priority']) ?></td>
                            <td><?= getStatusBadge($c['status']) ?></td>
                            <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                            <td>
                                <a href="update_complaint.php?id=<?= $c['id'] ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-edit"></i> Update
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
