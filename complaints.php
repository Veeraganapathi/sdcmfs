<?php
require_once '../includes/config.php';
if (!isLoggedIn('admin')) redirect('../index.html');

$name = $_SESSION['name'];

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $complaint_id   = (int)$_POST['complaint_id'];
    $status         = sanitize($_POST['status']);
    $admin_remark   = sanitize($_POST['admin_remark']);
    $assigned_staff = (isset($_POST['assigned_staff']) && $_POST['assigned_staff'] !== '') ? (int)$_POST['assigned_staff'] : null;
    $resolved_at    = $status === 'resolved' ? "NOW()" : "NULL";

    // Build staff part of query
    $staff_sql = ($assigned_staff !== null) ? "assigned_staff_id=$assigned_staff" : "assigned_staff_id=NULL";

    // Auto set status to in_progress when staff assigned and currently pending
    $sql = "UPDATE complaints SET 
            status='$status', 
            admin_remark='$admin_remark', 
            $staff_sql,
            resolved_at=$resolved_at,
            updated_at=NOW()
            WHERE id=$complaint_id";
    
    if (!mysqli_query($conn, $sql)) {
        // If query fails, redirect with error
        header("Location: complaints.php?error=1");
        exit();
    }
    header("Location: complaints.php?updated=1&filter=" . ($_GET['filter'] ?? 'all'));
    exit();
}

// Filter
$filter = isset($_GET['filter']) ? sanitize($_GET['filter']) : 'all';
$where = $filter !== 'all' ? "WHERE c.status='$filter'" : "WHERE 1";

$complaints = mysqli_query($conn, "
    SELECT c.*, s.full_name as student_name, s.department, s.student_id as stu_id,
           st.full_name as staff_name
    FROM complaints c 
    JOIN students s ON c.student_id = s.id
    LEFT JOIN staff st ON c.assigned_staff_id = st.id
    $where
    ORDER BY c.created_at DESC
");

$staff_list = mysqli_query($conn, "SELECT id, full_name, department FROM staff WHERE status='active'");
$staff_arr = [];
while ($st = mysqli_fetch_assoc($staff_list)) $staff_arr[] = $st;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Complaints - Admin</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .filter-tabs { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
        .filter-tab {
            padding: 8px 18px; border-radius: 8px; font-size: 0.85rem;
            font-weight: 600; text-decoration: none; cursor: pointer;
            border: 2px solid #e5e9f0; color: var(--gray); background: white;
            transition: all 0.2s;
        }
        .filter-tab.active, .filter-tab:hover {
            border-color: var(--blue); background: var(--blue); color: white;
        }
        .modal-overlay {
            display: none; position: fixed; top: 0; left: 0;
            width: 100%; height: 100%; background: rgba(0,0,0,0.5);
            z-index: 200; align-items: center; justify-content: center;
        }
        .modal-overlay.show { display: flex; }
        .modal {
            background: white; border-radius: 20px; padding: 36px;
            width: 90%; max-width: 600px; max-height: 90vh; overflow-y: auto;
        }
        .modal h3 { font-family: 'Playfair Display', serif; margin-bottom: 20px; color: var(--navy); }
        .close-btn { float: right; background: none; border: none; font-size: 22px; cursor: pointer; color: var(--gray); }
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
        <div class="nav-section-label">Overview</div>
        <a href="dashboard.php" class="nav-item"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <div class="nav-section-label">Manage</div>
        <a href="complaints.php" class="nav-item active"><i class="fas fa-clipboard-list"></i> All Complaints</a>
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
        <h2>Manage Complaints</h2>
    </div>
    <div class="page-content">
        <?php if (isset($_GET['updated'])): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> Complaint updated successfully!</div>
        <?php endif; ?>

        <div class="filter-tabs">
            <a href="complaints.php?filter=all" class="filter-tab <?= $filter==='all'?'active':'' ?>">All</a>
            <a href="complaints.php?filter=pending" class="filter-tab <?= $filter==='pending'?'active':'' ?>">Pending</a>
            <a href="complaints.php?filter=in_progress" class="filter-tab <?= $filter==='in_progress'?'active':'' ?>">In Progress</a>
            <a href="complaints.php?filter=resolved" class="filter-tab <?= $filter==='resolved'?'active':'' ?>">Resolved</a>
            <a href="complaints.php?filter=rejected" class="filter-tab <?= $filter==='rejected'?'active':'' ?>">Rejected</a>
        </div>

        <div class="card">
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Comp No</th>
                            <th>Student</th>
                            <th>Category</th>
                            <th>Subject</th>
                            <th>Priority</th>
                            <th>Assigned Staff</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($complaints) === 0): ?>
                        <tr><td colspan="9"><div class="empty-state"><i class="fas fa-inbox"></i><h3>No complaints found</h3></div></td></tr>
                        <?php else: while ($c = mysqli_fetch_assoc($complaints)): ?>
                        <tr>
                            <td><strong><?= $c['complaint_no'] ?></strong></td>
                            <td><?= htmlspecialchars($c['student_name']) ?><br><small style="color:var(--gray)"><?= $c['stu_id'] ?></small></td>
                            <td><?= $c['category'] ?></td>
                            <td><?= htmlspecialchars(substr($c['subject'],0,35)) ?>...</td>
                            <td><?= getPriorityBadge($c['priority']) ?></td>
                            <td><?= $c['staff_name'] ?? '<span style="color:var(--gray)">Unassigned</span>' ?></td>
                            <td><?= getStatusBadge($c['status']) ?></td>
                            <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
                            <td>
                                <button class="btn btn-primary btn-sm" onclick='openModal(<?= json_encode($c, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>
                                    <i class="fas fa-edit"></i> Manage
                                </button>
                            </td>
                        </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal-overlay" id="modalOverlay" onclick="closeModal(event)">
    <div class="modal">
        <button class="close-btn" onclick="document.getElementById('modalOverlay').classList.remove('show')">✕</button>
        <h3 id="modalTitle">Manage Complaint</h3>

        <div id="complaintDetails" style="background:var(--light);border-radius:12px;padding:16px;margin-bottom:20px;font-size:0.88rem;"></div>

        <form method="POST">
            <input type="hidden" name="update_status" value="1">
            <input type="hidden" name="complaint_id" id="modalComplaintId">

            <div class="form-group">
                <label class="form-label">Assign Staff</label>
                <select class="form-control" name="assigned_staff" id="modalStaff">
                    <option value="">-- Unassigned --</option>
                    <?php foreach ($staff_arr as $st): ?>
                    <option value="<?= $st['id'] ?>"><?= htmlspecialchars($st['full_name']) ?> (<?= $st['department'] ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Update Status</label>
                <select class="form-control" name="status" id="modalStatus">
                    <option value="pending">Pending</option>
                    <option value="in_progress">In Progress</option>
                    <option value="resolved">Resolved</option>
                    <option value="rejected">Rejected</option>
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Admin Remark</label>
                <textarea class="form-control" name="admin_remark" id="modalRemark" rows="4" placeholder="Add your remark..."></textarea>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Complaint</button>
        </form>
    </div>
</div>

<script>
function openModal(c) {
    document.getElementById('modalOverlay').classList.add('show');
    document.getElementById('modalTitle').textContent = 'Manage: ' + c.complaint_no;
    document.getElementById('modalComplaintId').value = c.id;
    document.getElementById('modalStatus').value = c.status;
    document.getElementById('modalRemark').value = c.admin_remark || '';

    // Reset staff dropdown first
    const staffSelect = document.getElementById('modalStaff');
    staffSelect.value = '';
    // Set the assigned staff if exists
    if (c.assigned_staff_id) {
        staffSelect.value = c.assigned_staff_id;
    }

    const priorityColors = { low:'#22c55e', medium:'#f59e0b', high:'#f97316', urgent:'#ef4444' };
    const pColor = priorityColors[c.priority] || '#666';

    document.getElementById('complaintDetails').innerHTML = `
        <div style="margin-bottom:8px"><strong>Student:</strong> ${c.student_name || ''} &nbsp;|&nbsp; <strong>Dept:</strong> ${c.department || ''}</div>
        <div style="margin-bottom:8px"><strong>Category:</strong> ${c.category} &nbsp;|&nbsp; 
            <strong>Priority:</strong> <span style="color:${pColor};font-weight:700">${c.priority.toUpperCase()}</span></div>
        <div style="margin-bottom:6px"><strong>Subject:</strong> ${c.subject}</div>
        <div style="background:#f0f4ff;border-radius:8px;padding:10px;margin-top:8px;font-size:0.85rem;line-height:1.6">
            ${c.description.substring(0, 300)}${c.description.length > 300 ? '...' : ''}
        </div>
    `;
}

function closeModal(e) {
    if (e.target === document.getElementById('modalOverlay')) {
        document.getElementById('modalOverlay').classList.remove('show');
    }
}
</script>
</body>
</html>
