<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname, $uname, $pass, $db);


if(!$con){
    die("Cannot Connect to the Database".mysqli_connect_error());
}

$sql = "SELECT * FROM features";
$result = mysqli_query($con, $sql);

$features = [];
while ($row = mysqli_fetch_assoc($result)) {
    $features[] = $row;
}

echo json_encode($features);

mysqli_close($con);
?>
