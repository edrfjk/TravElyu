<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['booking_id'])) {
    $booking_id = $_POST['booking_id'];

    $stmt = $conn->prepare("DELETE FROM bookings WHERE id = ?");
    $stmt->bind_param("i", $booking_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_msg'] = "Booking deleted successfully!";
    } else {
        $_SESSION['error_msg'] = "Failed to delete booking.";
    }

    $stmt->close();
}

$conn->close();
header("Location: bookings.php");
exit();
?>
