<?php
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $hname = 'localhost';
    $uname = 'root';
    $pass = '';
    $db = 'ay_hoteldb';
    
    $con = mysqli_connect($hname, $uname, $pass, $db);
    
    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $sql = "SELECT * FROM facilities WHERE id = $id";
    $result = mysqli_query($con, $sql);

    $facility = mysqli_fetch_assoc($result);

    echo json_encode($facility);

    mysqli_close($con);
} else {
    echo "Facility ID not provided";
}
?>
