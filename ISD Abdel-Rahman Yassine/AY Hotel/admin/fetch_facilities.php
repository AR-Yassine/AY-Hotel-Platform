<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname, $uname, $pass, $db);

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
$sql = "SELECT * FROM facilities";
$result = mysqli_query($con, $sql);

$facilities = [];
while ($row = mysqli_fetch_assoc($result)) {
    $facilities[] = $row;
}

echo json_encode($facilities);

mysqli_close($con);
?>
