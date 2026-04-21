<?php
require_once '../includes/config.php';
if (!isLoggedIn('staff')) redirect('../index.html');

$staff_db_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$id = (int)$_GET['id'];

// Verify this complaint is assigned to this staff
$complaint = mysqli_fetch_assoc(mysqli_query($conn, "
    SELECT c.*, s.full_name as student_name, s.student_id as stu_id, s.department
    FROM complaints c JOIN students s ON c.student_id = s.id
    WHERE c.id = $id AND c.assigned_staff_id = $staff_db_id
"));

if (!$complaint) {
    redirect('dashboard.php');
}

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status       = sanitize($_POST['status']);
    $staff_remark = sanitize($_POST['staff_remark']);
    $resolved_at  = $status === 'resolved' ? "NOW()" : "NULL";

    $sql = "UPDATE complaints SET status='$status', staff_remark='$staff_remark', resolved_at=$resolved_at WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        $success = "Complaint updated successfully!";
        $complaint['status'] = $status;
        $complaint['staff_remark'] = $staff_remark;
    } else {
        $error = "Update failed. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Update Complaint - Staff</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .complaint-info { background: var(--light); border-radius: 14px; padding: 20px; margin-bottom: 24px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-top: 12px; }
        .info-item label { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: var(--gray); }
        .info-item p { font-size: 0.9rem; color: var(--navy); margin-top: 2px; }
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
        <div class="user-info"><h4><?= htmlspecialchars($name) ?></h4><p><?= $_SESSION['staff_id'] ?></p></div>
    </div>
    <nav class="sidebar-nav">
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="my_complaints.php" class="nav-item active"><i class="fas fa-clipboard-list"></i> Assigned Complaints</a>
        <a href="resolved.php" class="nav-item"><i class="fas fa-check-double"></i> Resolved</a>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>
<div class="main-content">
    <div class="topbar">
        <h2>Update Complaint</h2>
        <a href="my_complaints.php" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Back</a>
    </div>
    <div class="page-content">
        <?php if ($success): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
        <div class="alert alert-error"><i class="fas fa-times-circle"></i> <?= $error ?></div>
        <?php endif; ?>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-info-circle"></i> Complaint Details</div>
                    <?= getStatusBadge($complaint['status']) ?>
                </div>
                <div class="card-body">
                    <div class="complaint-info">
                        <div class="info-grid">
                            <div class="info-item"><label>Complaint No</label><p><?= $complaint['complaint_no'] ?></p></div>
                            <div class="info-item"><label>Student</label><p><?= htmlspecialchars($complaint['student_name']) ?></p></div>
                            <div class="info-item"><label>Student ID</label><p><?= $complaint['stu_id'] ?></p></div>
                            <div class="info-item"><label>Department</label><p><?= $complaint['department'] ?></p></div>
                            <div class="info-item"><label>Category</label><p><?= $complaint['category'] ?></p></div>
                            <div class="info-item"><label>Priority</label><p><?= getPriorityBadge($complaint['priority']) ?></p></div>
                        </div>
                        <div style="margin-top:12px"><label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;color:var(--gray)">Subject</label>
                        <p style="margin-top:4px;font-weight:600"><?= htmlspecialchars($complaint['subject']) ?></p></div>
                        <div style="margin-top:12px"><label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;color:var(--gray)">Description</label>
                        <p style="margin-top:4px;font-size:0.9rem;line-height:1.6"><?= nl2br(htmlspecialchars($complaint['description'])) ?></p></div>
                        <?php if ($complaint['admin_remark']): ?>
                        <div style="margin-top:12px;padding:12px;background:rgba(232,160,32,0.1);border-radius:8px">
                            <label style="font-size:0.75rem;font-weight:700;text-transform:uppercase;color:var(--accent)">Admin Remark</label>
                            <p style="margin-top:4px;font-size:0.88rem"><?= htmlspecialchars($complaint['admin_remark']) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="card-title"><i class="fas fa-edit"></i> Update Status</div>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">Status *</label>
                            <select class="form-control" name="status" required>
                                <option value="pending" <?= $complaint['status']==='pending'?'selected':'' ?>>Pending</option>
                                <option value="in_progress" <?= $complaint['status']==='in_progress'?'selected':'' ?>>In Progress</option>
                                <option value="resolved" <?= $complaint['status']==='resolved'?'selected':'' ?>>Resolved</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Staff Remark *</label>
                            <textarea class="form-control" name="staff_remark" rows="6" placeholder="Describe what action was taken or the current status..." required><?= htmlspecialchars($complaint['staff_remark'] ?? '') ?></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Complaint</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>
