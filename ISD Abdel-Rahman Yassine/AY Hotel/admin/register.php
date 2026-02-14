<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

// Create connection
$conn = new mysqli($hname, $uname, $pass, $db);
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone_number = $_POST['phone_number'];
    $dob = $_POST['dob'];
    $address = $_POST['address'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); // Hash the password for security
    $date_and_time = date('Y-m-d H:i:s');

    $sql = "INSERT INTO user_reg (name, email, address, phone_number, dob, profile, password, date_and_time)
            VALUES ('$name', '$email', '$address', '$phone_number', '$dob', '', '$password', '$date_and_time')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('User Logged in Successfully!');</script>";
    } else {
       echo "<script>alert('Register Failed');</script>";
    }
}
$conn->close();
?>