<?php
include 'config.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// CRUD operations
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $category = $_POST['category'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $image = $_POST['image'];

    $conn->query("INSERT INTO destinations (name, category, description, price, image) VALUES ('$name', '$category', '$description', '$price', '$image')");
}

// Fetch all destinations
$destinations = $conn->query("SELECT * FROM destinations");

include 'includes/header.php';
include 'includes/sidebar.php';
?>

<div class="content">
    <h1>Manage Destinations</h1>
    <form method="POST">
        <input type="text" name="name" required placeholder="Name">
        <input type="text" name="category" required placeholder="Category">
        <textarea name="description" required placeholder="Description"></textarea>
        <input type="number" name="price" required placeholder="Price">
        <input type="text" name="image" required placeholder="Image URL">
        <button type="submit">Add Destination</button>
    </form>

    <h2>Destinations List</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Description</th>
            <th>Price</th>
            <th>Image</th>
            <th>Actions</th>
        </tr>
        <?php while ($row = $destinations->fetch_assoc()): ?>
        <tr>
            <td><?= $row['name'] ?></td>
            <td><?= $row['category'] ?></td>
            <td><?= $row['description'] ?></td>
            <td><?= $row['price'] ?></td>
            <td><img src="<?= $row['image'] ?>" width="50"></td>
            <td><a href="delete_destination.php?id=<?= $row['id'] ?>">Delete</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php include 'includes/footer.php'; ?>
