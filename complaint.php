<?php
require_once '../includes/config.php';
if (!isLoggedIn('student')) redirect('../index.html');

$student_id = $_SESSION['user_id'];
$name = $_SESSION['name'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category    = sanitize($_POST['category']);
    $subject     = sanitize($_POST['subject']);
    $description = sanitize($_POST['description']);
    $priority    = sanitize($_POST['priority']);
    $comp_no     = generateComplaintNo();

    $sql = "INSERT INTO complaints (complaint_no, student_id, category, subject, description, priority)
            VALUES ('$comp_no', $student_id, '$category', '$subject', '$description', '$priority')";

    if (mysqli_query($conn, $sql)) {
        $success = "Complaint submitted successfully! Your complaint number is: <strong>$comp_no</strong>";
    } else {
        $error = "Failed to submit complaint. Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Complaint</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<aside class="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">🎓</div>
        <div class="sidebar-title"><h3>Complaint System</h3><p>Student Portal</p></div>
    </div>
    <div class="sidebar-user">
        <div class="user-avatar"><?= strtoupper(substr($name,0,1)) ?></div>
        <div class="user-info"><h4><?= htmlspecialchars($name) ?></h4><p><?= $_SESSION['student_id'] ?></p></div>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-section-label">Main Menu</div>
        <a href="dashboard.php" class="nav-item"><i class="fas fa-home"></i> Dashboard</a>
        <a href="complaint.php" class="nav-item active"><i class="fas fa-plus-circle"></i> New Complaint</a>
        <a href="my_complaints.php" class="nav-item"><i class="fas fa-list-alt"></i> My Complaints</a>
        <a href="feedback.php" class="nav-item"><i class="fas fa-comment-dots"></i> Submit Feedback</a>
        <div class="nav-section-label">Account</div>
        <a href="profile.php" class="nav-item"><i class="fas fa-user"></i> My Profile</a>
        <a href="../php/logout.php" class="nav-item"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </nav>
</aside>

<div class="main-content">
    <div class="topbar">
        <h2>Submit New Complaint</h2>
    </div>
    <div class="page-content">
        <div class="card" style="max-width:700px">
            <div class="card-header">
                <div class="card-title"><i class="fas fa-plus-circle"></i> Complaint Form</div>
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
                            <label class="form-label">Category *</label>
                            <select class="form-control" name="category" required>
                                <option value="">Select Category</option>
                                <option>Academic</option>
                                <option>Examination</option>
                                <option>Hostel</option>
                                <option>Transport</option>
                                <option>Library</option>
                                <option>Laboratory</option>
                                <option>Canteen</option>
                                <option>Fee Related</option>
                                <option>Ragging</option>
                                <option>Staff Behavior</option>
                                <option>Infrastructure</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Priority Level *</label>
                            <select class="form-control" name="priority" required>
                                <option value="low">Low</option>
                                <option value="medium" selected>Medium</option>
                                <option value="high">High</option>
                                <option value="urgent">Urgent</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Subject *</label>
                        <input type="text" class="form-control" name="subject" placeholder="Brief subject of your complaint" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="6" placeholder="Describe your complaint in detail. Include date, time, location, and any relevant information..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Submit Complaint
                    </button>
                    <a href="my_complaints.php" class="btn btn-outline" style="margin-left:10px">
                        <i class="fas fa-list"></i> View My Complaints
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
