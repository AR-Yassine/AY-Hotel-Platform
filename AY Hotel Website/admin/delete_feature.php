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

    $sql = "DELETE FROM features WHERE id = $id";
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo 'Success';
    } else {
        echo 'Error deleting feature';
    }

    mysqli_close($con);
} else {
    echo "Feature ID not provided";
}
?>
