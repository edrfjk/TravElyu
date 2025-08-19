<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch data
$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_bookings = $conn->query("SELECT COUNT(*) FROM bookings")->fetch_row()[0];
$total_destinations = $conn->query("SELECT COUNT(*) FROM destinations")->fetch_row()[0];

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="dashboard">
    <h1>Admin Dashboard</h1>
    <div class="stats">
        <div class="stat-box">Total Users: <?= $total_users ?></div>
        <div class="stat-box">Total Bookings: <?= $total_bookings ?></div>
        <div class="stat-box">Total Destinations: <?= $total_destinations ?></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
