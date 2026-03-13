<?php
/**
 * Setup Admin Password Script
 * Run this script once to set or reset the admin password
 * 
 * Usage: php setup_admin_password.php
 * Or access via browser: http://localhost/setup_admin_password.php
 * 
 * IMPORTANT: Delete this file after use for security!
 */

require_once 'config.php';

// Default credentials
$username = 'admin';
$default_password = 'admin123'; // Change this to your desired password

// Hash the password
$hashed_password = password_hash($default_password, PASSWORD_DEFAULT);

// Connect to database
$conn = getDBConnection();

// Check if admin user exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Update existing admin password
    $stmt->close();
    $stmt = $conn->prepare("UPDATE users SET password = ? WHERE username = ?");
    $stmt->bind_param("ss", $hashed_password, $username);
    
    if ($stmt->execute()) {
        echo "<h2>✅ Admin password updated successfully!</h2>";
        echo "<p><strong>Username:</strong> $username</p>";
        echo "<p><strong>Password:</strong> $default_password</p>";
        echo "<p style='color: red;'><strong>⚠️ IMPORTANT: Delete this file (setup_admin_password.php) for security!</strong></p>";
    } else {
        echo "<h2>❌ Error updating password</h2>";
        echo "<p>" . $conn->error . "</p>";
    }
} else {
    // Insert new admin user
    $stmt->close();
    $email = 'admin@autospa.com';
    $stmt = $conn->prepare("INSERT INTO users (username, password, email) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $hashed_password, $email);
    
    if ($stmt->execute()) {
        echo "<h2>✅ Admin user created successfully!</h2>";
        echo "<p><strong>Username:</strong> $username</p>";
        echo "<p><strong>Password:</strong> $default_password</p>";
        echo "<p style='color: red;'><strong>⚠️ IMPORTANT: Delete this file (setup_admin_password.php) for security!</strong></p>";
    } else {
        echo "<h2>❌ Error creating admin user</h2>";
        echo "<p>" . $conn->error . "</p>";
    }
}

$stmt->close();
closeDBConnection($conn);
?>
