<?php
    $hname = 'localhost';
    $uname = 'root';
    $pass = '';
    $db = 'ay_hoteldb';
    
    $con = mysqli_connect($hname, $uname, $pass, $db);

if (isset($_POST['id'])) {
    $roomId = intval($_POST['id']);
    
    $con = new mysqli($hname, $uname, $pass, $db);

    if ($con->connect_error) {
        die("Connection failed: " . $con->connect_error);
    }

    $stmt = $con->prepare("DELETE FROM `rooms` WHERE `id` = ?");
    $stmt->bind_param('i', $roomId);

    if ($stmt->execute()) {
        echo 'success';
    } else {
        echo 'Error: ' . $con->error;
    }

    $stmt->close();
    $con->close();
}
?>
