<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $facilityName = $_POST['facility_name'];

    $hname = 'localhost';
    $uname = 'root';
    $pass = '';
    $db = 'ay_hoteldb';
    
    $con = mysqli_connect($hname, $uname, $pass, $db);
    
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "INSERT INTO facilities (facility_name) VALUES ('$facilityName')";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo 'Success';
    } else {
        echo 'Error adding facility';
    }

    mysqli_close($con);
} else {
    echo 'Invalid request method';
}
?>
