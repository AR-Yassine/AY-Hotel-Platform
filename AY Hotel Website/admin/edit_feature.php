<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $featureName = $_POST['feature_name'];

    $hname = 'localhost';
    $uname = 'root';
    $pass = '';
    $db = 'ay_hoteldb';
    
    $con = mysqli_connect($hname, $uname, $pass, $db);

    if (!$con) {
        die("Connection failed: " . mysqli_connect_error());
    }

    $sql = "UPDATE features SET feature_name = '$featureName' WHERE id = $id";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo 'Success';
    } else {
        echo 'Error updating feature';
    }

    mysqli_close($con);
} else {
    echo 'Invalid request method';
}
?>
