<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$bookings = $conn->query("SELECT * FROM bookings");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content">
    <h1>Manage Bookings</h1>
    <table>
    <tr>
        <th>ID</th>
        <th>User ID</th>
        <th>Persons</th>
        <th>Travel Date</th>
        <th>Total Cost</th>
        <th>Status</th>
        <th>Action</th>
    </tr>
    <?php while ($row = $bookings->fetch_assoc()): ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['user_id'] ?></td>
        <td><?= $row['numPersons'] ?></td>
        <td><?= $row['travelDate'] ?></td>
        <td>₱<?= number_format($row['totalCost']) ?></td>
        <td>
            <form method="POST" action="update_booking_status.php" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                <select name="status">
                    <option value="Pending" <?= ($row['status'] == 'Pending') ? 'selected' : '' ?>>Pending</option>
                    <option value="Confirmed" <?= ($row['status'] == 'Confirmed') ? 'selected' : '' ?>>Confirmed</option>
                    <option value="Cancelled" <?= ($row['status'] == 'Cancelled') ? 'selected' : '' ?>>Cancelled</option>
                </select>
                <button type="submit">Update</button>
            </form>

            <!-- Delete Button -->
            <form method="POST" action="delete_booking.php" style="display:inline;">
                <input type="hidden" name="booking_id" value="<?= $row['id'] ?>">
                <button type="submit" onclick="return confirm('Are you sure you want to delete this booking?');">Delete</button>
            </form>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</div>

<?php include 'includes/footer.php'; ?>
