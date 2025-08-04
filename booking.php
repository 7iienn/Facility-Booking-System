<?php
// Database configuration
$servername = "localhost";
$username = "root";  // 
$password = "";      // 
$dbname = "facility_booking";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Process form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO bookings (name, phone, email, date, time_from, time_to, place, comments) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssss", $name, $phone, $email, $date, $timeFrom, $timeTo, $place, $comments);
    
    // Sanitize and validate input
    $name = htmlspecialchars($_POST['name']);
    $phone = htmlspecialchars($_POST['phone']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $date = $_POST['date'];
    $timeFrom = $_POST['timeFrom'];
    $timeTo = $_POST['timeTo'];
    $place = $_POST['place'];
    $comments = htmlspecialchars($_POST['comments']);
    
    // Execute the statement
    if ($stmt->execute()) {
        // Success - redirect to thank you page or show success message
        header("Location: booking_success.html");
        exit();
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
}

$conn->close();
?>