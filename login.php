<?php
include 'config.php'; // Database connection
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Check Admin Login
    $query = "SELECT id, password FROM admin WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    // Bind results
    $stmt->bind_result($admin_id, $admin_hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        if (password_verify($password, $admin_hashed_password)) {
            $_SESSION['admin_id'] = $admin_id;
            echo "admin_success"; // Unique response for admin login
            exit(); // Stop further execution
        } else {
            echo "wrong password";
            exit();
        }
    }
    $stmt->close(); // Close the statement

    // Check User Login
    $query = "SELECT id, password FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    // Bind results
    $stmt->bind_result($user_id, $user_hashed_password);
    $stmt->fetch();

    if ($stmt->num_rows > 0) {
        if (password_verify($password, $user_hashed_password)) {
            $_SESSION['user_id'] = $user_id;
            echo "user_success"; // Unique response for user login
            exit();
        } else {
            echo "wrong password";
            exit();
        }
    } else {
        echo "email not found";
        exit();
    }
}
?>
