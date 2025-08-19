<?php
include 'config.php'; // Database connection

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $names = $_POST['names'];
    $surnames = $_POST['surnames'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Hash password

    // Check if email already exists
    $check_query = "SELECT id FROM users WHERE email = ?";
    $stmt = $conn->prepare($check_query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "email_exists";
    } else {
        // Insert user data
        $query = "INSERT INTO users (names, surnames, email, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param("ssss", $names, $surnames, $email, $password);
        
        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error";
        }
    }
}
?>
