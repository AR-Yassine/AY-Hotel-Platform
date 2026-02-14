<?php
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

// Create connection
$conn = new mysqli($hname, $uname, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['username'];
    $password = $_POST['password'];

    // Check if the user exists with the provided credentials
    $sql = "SELECT * FROM user_login WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            echo "<script>alert('success', 'Login successful!');</script>";
        } else {
            echo "<script>alert('error', 'Wrong Password!');</script>";
        }
    } else {
        echo "<script>alert('error', 'User not found!');</script>";
    }
}

?>
<script>
function alert(type, msg) {
  let bsClass = (type === "success") ? "alert-success" : "alert-danger";

  let alertDiv = document.createElement("div");
  alertDiv.className = `alert ${bsClass} alert-dismissible fade show custom-alert`;
  alertDiv.setAttribute("role", "alert");

  let strongElement = document.createElement("strong");
  strongElement.className = "me-3";
  strongElement.textContent = msg;

  let closeButton = document.createElement("button");
  closeButton.type = "button";
  closeButton.className = "btn-close";
  closeButton.setAttribute("data-bs-dismiss", "alert");
  closeButton.setAttribute("aria-label", "Close");

  alertDiv.appendChild(strongElement);
  alertDiv.appendChild(closeButton);

  let alertContainer = document.getElementById("alert-container");
  alertContainer.appendChild(alertDiv);
}
</script>

<div id="alert-container"></div>