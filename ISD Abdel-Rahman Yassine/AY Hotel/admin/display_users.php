<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

$conn = new mysqli($hname, $uname, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM user_reg";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
              
                <td>{$row['phone_number']}</td>
                <td>{$row['dob']}</td>
                <td>{$row['address']}</td>
                <td><button class = \"btn btn-danger btn-sm \" onclick=\"deleteUser({$row['id']})\">Delete</button></td>
              </tr>";
    }
} else {
    echo "<tr><td colspan='8'>No records found</td></tr>";
}

$conn->close();
?>
