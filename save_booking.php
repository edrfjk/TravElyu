<?php
session_start();
include 'config.php'; // Ensure database connection

// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (!isset($_SESSION['user_id'])) {
    die("Error: User not logged in.");
}

// Validate required fields
if (!isset($_POST['numPersons']) || !isset($_POST['travelDate']) || !isset($_POST['numDays']) || !isset($_POST['region']) || !isset($_POST['hotel']) || !isset($_POST['destinations']) || !isset($_POST['totalCost'])) {
    die("Error: Missing data.");
}

// Get user inputs (fixed variable names)
$user_id = intval($_SESSION['user_id']); // Ensure it's an integer
$numPersons = intval($_POST['numPersons']);
$travelDate = htmlspecialchars($_POST['travelDate']);
$numDays = intval($_POST['numDays']);
$region = htmlspecialchars($_POST['region']);
$hotel = htmlspecialchars($_POST['hotel']);
$destinations = implode(", ", array_map('htmlspecialchars', $_POST['destinations'])); // Convert array to string
$totalCost = floatval($_POST['totalCost']); // Ensure it's a decimal

// Debugging: Print values before inserting
echo "User ID: $user_id <br>";
echo "Persons: $numPersons <br>";
echo "Travel Date: $travelDate <br>";
echo "Days: $numDays <br>";
echo "Region: $region <br>";
echo "Hotel: $hotel <br>";
echo "Destinations: $destinations <br>";
echo "Total Cost: $totalCost <br>";

// Insert booking into database
$query = "INSERT INTO bookings (user_id, numPersons, travelDate, numDays, region, hotel, destinations, totalCost) 
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("SQL Error: " . $conn->error);
}

// Bind parameters (corrected)
$stmt->bind_param("iisssssd", $user_id, $numPersons, $travelDate, $numDays, $region, $hotel, $destinations, $totalCost);

if ($stmt->execute()) {
    echo "Booking successful!";
} else {
    echo "Execution Error: " . $stmt->error;
}

// Close connection
$stmt->close();
$conn->close();
?>
