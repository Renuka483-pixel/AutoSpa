<?php
/**
 * Admin Login Handler
 * Authenticates admin users and creates session
 */

// Start session
session_start();

// Include database configuration
require_once 'config.php';

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin_login.php');
    exit();
}

// Get form data
$username = isset($_POST['username']) ? trim($_POST['username']) : '';
$password = isset($_POST['password']) ? trim($_POST['password']) : '';

// Validate input
if (empty($username) || empty($password)) {
    header('Location: ../admin_login.php?error=empty');
    exit();
}

// Connect to database
$conn = getDBConnection();

// Prepare SQL statement using prepared statements
$stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();
    
    // Verify password
    if (password_verify($password, $user['password'])) {
        // Password is correct, create session
        $_SESSION['admin_id'] = $user['id'];
        $_SESSION['admin_username'] = $user['username'];
        $_SESSION['admin_logged_in'] = true;
        
        // Redirect to admin dashboard
        header('Location: admin_dashboard.php');
        exit();
    } else {
        // Invalid password
        header('Location: ../admin_login.php?error=invalid');
        exit();
    }
} else {
    // User not found
    header('Location: ../admin_login.php?error=invalid');
    exit();
}

$stmt->close();
closeDBConnection($conn);
?>
