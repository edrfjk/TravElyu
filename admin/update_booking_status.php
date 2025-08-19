<?php
include 'config.php'; // Ensure correct database connection

if (isset($_POST['booking_id'], $_POST['status'])) {
    $booking_id = $_POST['booking_id'];
    $status = $_POST['status'];
    $e_ticket = isset($_POST['e_ticket']) ? $_POST['e_ticket'] : NULL;

    $query = "UPDATE bookings SET status = ?, e_ticket = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $status, $e_ticket, $booking_id);

    if ($stmt->execute()) {
        header("Location: bookings.php?success=Status updated");
        exit();
    } else {
        echo "Error updating booking: " . $conn->error;
    }
}
?>
