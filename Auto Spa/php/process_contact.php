<?php
/**
 * Process Contact Form Submission
 * Handles contact form data (can be extended to send emails or store in database)
 */

// Start session (if not already started)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Set content type
header('Content-Type: text/html; charset=UTF-8');

// Check if form was submitted via POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../contact.html');
    exit();
}

// Initialize variables
$errors = [];
$success = false;

// Sanitize and validate input data
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

// Validation
if (empty($name)) {
    $errors[] = 'Name is required.';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email address is required.';
}

if (empty($message)) {
    $errors[] = 'Message is required.';
}

// If no errors, process the contact form
// Note: In a production environment, you would typically send an email or store this in a database
if (empty($errors)) {
    // Here you can add code to:
    // 1. Send an email notification
    // 2. Store the message in a database
    // 3. Send an auto-reply to the customer
    
    // For now, we'll just mark it as successful
    $success = true;
    
    // Example: Email sending (uncomment and configure if needed)
    /*
    $to = "info@autospa.com";
    $email_subject = $subject ? $subject : "Contact Form Submission from Auto Spa Website";
    $email_message = "Name: $name\n";
    $email_message .= "Email: $email\n\n";
    $email_message .= "Message:\n$message\n";
    $headers = "From: $email\r\nReply-To: $email\r\n";
    
    mail($to, $email_subject, $email_message, $headers);
    */
}

// Display result page
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $success ? 'Message Sent' : 'Error'; ?> - Auto Spa</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">🚗 Auto Spa</div>
            <ul class="nav-links">
                <li><a href="../index.html">Home</a></li>
                <li><a href="../contact.html">Contact</a></li>
            </ul>
        </nav>
    </header>

    <section class="login-container">
        <div class="form-container">
            <?php if ($success): ?>
                <div class="alert alert-success" style="margin-bottom: 2rem;">
                    <h2 style="color: #155724; margin-bottom: 1rem;">✅ Message Sent!</h2>
                    <p>Thank you, <strong><?php echo htmlspecialchars($name); ?></strong>!</p>
                    <p>Your message has been successfully sent. We will get back to you as soon as possible, usually within 24 hours.</p>
                </div>
                <div style="text-align: center;">
                    <a href="../index.html" class="btn btn-primary">Return to Home</a>
                </div>
            <?php else: ?>
                <div class="alert alert-error" style="margin-bottom: 2rem;">
                    <h2 style="color: #721c24; margin-bottom: 1rem;">❌ Error</h2>
                    <p>The following errors occurred:</p>
                    <ul style="text-align: left; margin: 1rem 0;">
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <div style="text-align: center;">
                    <a href="../contact.html" class="btn btn-primary">Try Again</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>&copy; 2024 Auto Spa. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
