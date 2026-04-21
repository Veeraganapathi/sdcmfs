<?php
// includes/config.php - Database Configuration

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'student_complaint_db');

$conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

session_start();

// Helper Functions
function isLoggedIn($role) {
    return isset($_SESSION['user_id']) && $_SESSION['role'] === $role;
}

function redirect($url) {
    header("Location: $url");
    exit();
}

function sanitize($data) {
    global $conn;
    return mysqli_real_escape_string($conn, htmlspecialchars(strip_tags(trim($data))));
}

function generateComplaintNo() {
    return 'CMP' . date('Ymd') . rand(100, 999);
}

function getStatusBadge($status) {
    $badges = [
        'pending'     => '<span class="badge badge-pending">Pending</span>',
        'in_progress' => '<span class="badge badge-progress">In Progress</span>',
        'resolved'    => '<span class="badge badge-resolved">Resolved</span>',
        'rejected'    => '<span class="badge badge-rejected">Rejected</span>',
    ];
    return $badges[$status] ?? '<span class="badge">Unknown</span>';
}

function getPriorityBadge($priority) {
    $badges = [
        'low'    => '<span class="priority low">Low</span>',
        'medium' => '<span class="priority medium">Medium</span>',
        'high'   => '<span class="priority high">High</span>',
        'urgent' => '<span class="priority urgent">Urgent</span>',
    ];
    return $badges[$priority] ?? '';
}
?>
