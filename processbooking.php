<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "college_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get data from form submission
$name = $conn->real_escape_string($_POST['name']);
$email = $conn->real_escape_string($_POST['email']);
$facility = $conn->real_escape_string($_POST['facility']);
$date = $conn->real_escape_string($_POST['date']);

// Insert data into the database
$sql = "INSERT INTO facility_bookings (name, email, facility, booking_date)
        VALUES ('$name', '$email', '$facility', '$date')";

if ($conn->query($sql) === TRUE) {
    // Redirect to the admin page with a success status
    header("Location: admindashboard.php?status=success");
    exit();
} else {
    // Redirect back to booking page with error status
    header("Location: book-now.php?status=error");
    exit();
}

$conn->close();
?>
