<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Admin Login - Auto Spa Management System">
    <title>Admin Login - Auto Spa</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- Header & Navigation -->
    <header>
        <nav>
            <div class="logo">🚗 Auto Spa</div>
            <button class="menu-toggle">☰</button>
            <ul class="nav-links">
                <li><a href="index.html">Home</a></li>
                <li><a href="about.html">About Us</a></li>
                <li><a href="services.html">Services</a></li>
                <li><a href="booking.html">Book Now</a></li>
                <li><a href="contact.html">Contact</a></li>
            </ul>
        </nav>
    </header>

    <!-- Login Section -->
    <section class="login-container">
        <div class="form-container login-form">
            <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary-color);">Admin Login</h2>
            
            <?php
            // Display error message if login failed
            if (isset($_GET['error'])) {
                echo '<div class="alert alert-error">Invalid username or password. Please try again.</div>';
            }
            
            // Display success message if logged out
            if (isset($_GET['logout'])) {
                echo '<div class="alert alert-success">You have been successfully logged out.</div>';
            }
            ?>
            
            <form action="php/admin_login.php" method="POST">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" required 
                           placeholder="Enter your username" autocomplete="username">
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Enter your password" autocomplete="current-password">
                </div>

                <div class="form-group" style="margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        Login
                    </button>
                </div>
            </form>

            <div style="margin-top: 2rem; text-align: center; color: var(--text-light);">
                <p><a href="index.html">← Back to Home</a></p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2024 Auto Spa. All rights reserved.</p>
        </div>
    </footer>

    <script src="js/script.js"></script>
</body>
</html>
