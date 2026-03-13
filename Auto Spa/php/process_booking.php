<?php
require_once "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['name'] ?? '';
    $email   = $_POST['email'] ?? '';
    $phone   = $_POST['phone'] ?? '';
    $service = $_POST['service'] ?? '';
    $date    = $_POST['date'] ?? '';
    $time    = $_POST['time'] ?? '';
    $notes   = $_POST['notes'] ?? '';

    $conn = getDBConnection();

    $sql = "INSERT INTO bookings
            (name, email, phone, service, booking_date, booking_time, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssss",
        $name,
        $email,
        $phone,
        $service,
        $date,
        $time,
        $notes
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "Booking successful";
    } else {
        echo "Booking failed: " . mysqli_stmt_error($stmt);
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);
}
?>