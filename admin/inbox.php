<?php
include 'config.php';
session_start();

$user_id = $_SESSION['user_id']; // Ensure user is logged in

$sql = "SELECT id, status, e_ticket FROM bookings WHERE user_id = ? ORDER BY id DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inbox | TravELYU</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .inbox-container {
            width: 400px;
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1000;
        }
        .inbox-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 15px;
        }
        .close-btn {
            cursor: pointer;
            background: none;
            border: none;
            font-size: 20px;
            font-weight: bold;
            color: #333;
        }
        .close-btn:hover {
            color: red;
        }
        .message {
            padding: 10px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        .message p {
            margin: 5px 0;
        }
        .download-link {
            display: block;
            background: green;
            color: white;
            text-align: center;
            padding: 8px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="inbox-container">
    <div class="inbox-header">
        <span>📩 Inbox</span>
        <button class="close-btn" onclick="document.querySelector('.inbox-container').style.display='none'">✖</button>
    </div>

    <?php
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='message'>";
            echo "<p><strong>Status:</strong> " . htmlspecialchars($row['status']) . "</p>";
            
            if ($row['status'] === 'Confirmed') {
                echo "<a><p>📥 Download Your Ticket</p></a>";
            } elseif ($row['status'] === 'Pending') {
                echo "<p>⏳ Wait for Confirmation</p>";
            } elseif ($row['status'] === 'Cancelled') {
                echo "<p>❌ Your booking has been Cancelled</p>";
            }
            echo "</div>";
        }
    } else {
        echo "<p>No new messages.</p>";
    }

    $stmt->close();
    $conn->close();
    ?>
</div>

</body>
</html>
