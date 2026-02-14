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

    $sql = "SELECT * FROM features WHERE id = $id";
    $result = mysqli_query($con, $sql);

    $feature = mysqli_fetch_assoc($result);

    echo json_encode($feature);

    mysqli_close($con);
} else {
    echo "Feature ID not provided";
}
?>
