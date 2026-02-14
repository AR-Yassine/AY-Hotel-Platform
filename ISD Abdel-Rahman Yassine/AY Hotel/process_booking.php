<?php
// Database connection
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname, $uname, $pass, $db);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {


    $room_id = $_POST['room_id'];
    $checkin = $_POST['checkin'];
    $checkout = $_POST['checkout'];
    $adult = $_POST['adults'];
    $children = $_POST['children'];

    // Basic validation
    if (empty($checkin) || empty($checkout) || $adult < 1 || $children < 0) {
        die("Invalid input");
    }

    // Check if the room is available
    $sql = "SELECT COUNT(*) FROM bookings WHERE room_id = ? AND 
            (checkin <= ? AND checkout >= ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("iss", $room_id, $checkout, $checkin);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        die("Room is not available for the selected dates");
    }

    // Insert booking into the database
    $sql = "INSERT INTO bookings (room_id, checkin, checkout, adults, children) VALUES (?, ?, ?, ?, ?)";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("isssi", $room_id, $checkin, $checkout, $adult, $children);
    
    if ($stmt->execute()) {
        echo "Booking successful!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$con->close();
?>
