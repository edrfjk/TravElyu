<?php

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.html");
    exit();
}
?>
<nav class="admin-nav">
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="users.php">Users</a></li>
        <li><a href="destinations.php">Destinations</a></li>
        <li><a href="bookings.php">Bookings</a></li>
        <li><a href="tickets.php">E-Tickets</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</nav>

<style>
    .admin-nav {
        background: #333;
        padding: 10px;
    }
    .admin-nav ul {
        list-style: none;
        display: flex;
        gap: 20px;
    }
    .admin-nav a {
        color: white;
        text-decoration: none;
    }
</style>
