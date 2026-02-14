<?php
 require('links.php');
$hname = 'localhost';
$uname ='root';
$pass='';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname, $uname, $pass, $db);

$sql = "SELECT id, email, password FROM user_login";
$result = $con->query($sql);

echo '<div class="table-responsive-md" style="height: 550px; overflow-y: scroll;">
        <table class="table table-hover border">
          <thead class="sticky-top">
            <tr class="bg-dark text-light">
              <th scope="col">#</th>
              <th scope="col">Email</th>
              <th scope="col">Password</th>
              <th scope="col">Action</th>
            </tr>
          </thead>
          <tbody id="room-data">';

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo '<tr>
                <td>' . $row["id"] . '</td>
                <td>' . $row["username"] . '</td>
                <td>' . $row["password"] . '</td>
                <td><form method="POST" action="delete_user.php" style="display:inline;">
                        <input type="hidden" name="id" value="' . $row["id"] . '">
                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                    </form></td>
              </tr>';
    }
} else {
    echo '<tr><td colspan="4">No users found</td></tr>';
}

echo '  </tbody>
        </table>
      </div>';

$con->close();
?>
