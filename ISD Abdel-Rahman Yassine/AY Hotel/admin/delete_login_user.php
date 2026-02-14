<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

$conn = new mysqli($hname, $uname, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['user_email'];

    $sql_reg = "DELETE FROM user_reg WHERE email='$email'";
    if ($conn->query($sql_reg) === FALSE) {
        echo "Error deleting user from user_reg table: " . $conn->error;
    }

    $sql_login = "DELETE FROM user_login WHERE email='$email'";
    if ($conn->query($sql_login) === FALSE) {
        echo "Error deleting user from user_login table: " . $conn->error;
    }

    echo "User deleted successfully!";
}

$conn->close();
?>
