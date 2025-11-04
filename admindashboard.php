<?php
// Database configuration
$servername = "localhost";
$username = "root";
$password = "password";
$dbname = "college_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch all bookings
$sql = "SELECT * FROM facility_bookings";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <h1>Facility Booking Requests</h1>

    <?php
    if (isset($_GET['status']) && $_GET['status'] == 'success') {
        echo "<p class='success'>Booking submitted successfully!</p>";
    }
    ?>

    <table border="1">
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Facility</th>
            <th>Booking Date</th>
        </tr>
        <?php
        if ($result->num_rows > 0) {
            // Output each booking record
            while($row = $result->fetch_assoc()) {
                echo "<tr>
                        <td>" . htmlspecialchars($row['name']) . "</td>
                        <td>" . htmlspecialchars($row['email']) . "</td>
                        <td>" . htmlspecialchars($row['facility']) . "</td>
                        <td>" . htmlspecialchars($row['booking_date']) . "</td>
                      </tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No bookings found.</td></tr>";
        }
        ?>
    </table>
</body>
</html>

<?php
$conn->close();
?>
