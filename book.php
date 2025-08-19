<?php
session_start();
include 'config.php'; // Ensure database connection

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    die(json_encode(["error" => "User not logged in."]));
}

// Validate required fields
$required_fields = ['numPersons', 'travelDate', 'numDays', 'region', 'hotel', 'destinations', 'totalCost'];
foreach ($required_fields as $field) {
    if (!isset($_POST[$field]) || empty($_POST[$field])) {
        die(json_encode(["error" => "Missing field: $field"]));
    }
}

// Retrieve and sanitize user inputs
$user_id = intval($_SESSION['user_id']);
$numPersons = intval($_POST['numPersons']);
$travelDate = htmlspecialchars($_POST['travelDate']);
$numDays = intval($_POST['numDays']);
$region = htmlspecialchars($_POST['region']);
$hotel = htmlspecialchars($_POST['hotel']);
$destinations = implode(", ", array_map('htmlspecialchars', $_POST['destinations'])); // Convert array to string
$totalCost = floatval($_POST['totalCost']); // Ensure numeric value
$status = "Pending"; // Default status

// Debugging: Output the received values
$response = [
    "user_id" => $user_id,
    "numPersons" => $numPersons,
    "travelDate" => $travelDate,
    "numDays" => $numDays,
    "region" => $region,
    "hotel" => $hotel,
    "destinations" => $destinations,
    "totalCost" => $totalCost,
    "status" => $status
];

// Insert booking into database
$query = "INSERT INTO bookings (user_id, numPersons, travelDate, numDays, region, hotel, destinations, totalCost, status) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die(json_encode(["error" => "SQL Error", "details" => $conn->error]));
}

// Bind parameters correctly
$stmt->bind_param("iisssssss", $user_id, $numPersons, $travelDate, $numDays, $region, $hotel, $destinations, $totalCost, $status);

if ($stmt->execute()) {
    echo json_encode(["success" => "Booking successful!"]);
} else {
    echo json_encode(["error" => "Execution Error", "details" => $stmt->error]);
}

// Close connection
$stmt->close();
$conn->close();
?>
