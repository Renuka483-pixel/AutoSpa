<?php
/**
 * Admin Dashboard
 * Displays all bookings and allows admin to manage them
 */

// Start session
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../admin_login.php');
    exit();
}

// Include database configuration
require_once 'config.php';

// Handle status update if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $booking_id = intval($_POST['booking_id']);
    $new_status = $_POST['status'];
    
    $conn = getDBConnection();
    $stmt = $conn->prepare("UPDATE bookings SET status = ? WHERE id = ?");
    $stmt->bind_param("si", $new_status, $booking_id);
    $stmt->execute();
    $stmt->close();
    closeDBConnection($conn);
    
    // Redirect to prevent resubmission
    header('Location: admin_dashboard.php');
    exit();
}

// Get all bookings from database
$conn = getDBConnection();
$query = "SELECT b.id, b.customer_name, b.customer_email, b.customer_phone, 
                 b.booking_date, b.booking_time, b.special_requests, b.status, b.created_at,
                 s.service_name, s.price
          FROM bookings b
          JOIN services s ON b.service_id = s.id
          ORDER BY b.booking_date DESC, b.booking_time DESC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Auto Spa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🚗 Auto Spa - Admin</div>
            <ul class="nav-links">
                <li><a href="admin_logout.php">Logout</a></li>
                <li><a href="../index.html">View Site</a></li>
            </ul>
        </nav>
    </header>

    <section class="section">
        <div class="admin-container">
            <div class="admin-header">
                <h1>Admin Dashboard</h1>
                <p>Welcome, <strong><?php echo htmlspecialchars($_SESSION['admin_username']); ?></strong>!</p>
            </div>

            <h2 style="margin-bottom: 1rem;">All Bookings</h2>
            
            <?php if ($result && $result->num_rows > 0): ?>
                <div style="overflow-x: auto;">
                    <table class="bookings-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Service</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Special Requests</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
                                    <td><?php echo htmlspecialchars($row['customer_phone']); ?></td>
                                    <td><?php echo htmlspecialchars($row['service_name'] . ' ($' . number_format($row['price'], 2) . ')'); ?></td>
                                    <td><?php echo date('M d, Y', strtotime($row['booking_date'])); ?></td>
                                    <td><?php echo date('g:i A', strtotime($row['booking_time'])); ?></td>
                                    <td>
                                        <span class="status-badge status-<?php echo htmlspecialchars($row['status']); ?>">
                                            <?php echo ucfirst(htmlspecialchars($row['status'])); ?>
                                        </span>
                                    </td>
                                    <td style="max-width: 200px; overflow: hidden; text-overflow: ellipsis;">
                                        <?php echo htmlspecialchars($row['special_requests'] ?: 'None'); ?>
                                    </td>
                                    <td>
                                        <form method="POST" style="display: inline-block;">
                                            <input type="hidden" name="booking_id" value="<?php echo $row['id']; ?>">
                                            <select name="status" style="padding: 0.25rem; margin-right: 0.5rem;">
                                                <option value="pending" <?php echo $row['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                <option value="confirmed" <?php echo $row['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                                <option value="completed" <?php echo $row['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                <option value="cancelled" <?php echo $row['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                            </select>
                                            <button type="submit" name="update_status" class="btn" style="padding: 0.25rem 0.75rem; font-size: 0.875rem;">Update</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 2rem; padding: 1rem; background-color: var(--bg-light); border-radius: 5px;">
                    <p><strong>Total Bookings:</strong> <?php echo $result->num_rows; ?></p>
                </div>
            <?php else: ?>
                <div class="alert alert-success">
                    <p>No bookings found.</p>
                </div>
            <?php endif; ?>

            <?php closeDBConnection($conn); ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Auto Spa. All rights reserved.</p>
        </div>
    </footer>

    <script src="../js/script.js"></script>
</body>
</html>
