
<?php
function adminLogin(){
   session_start();
    if(!(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin']==true)){
        echo "<script>
       window.location.href='index.php';
       </script>";
       exit;
    }
  
}

function redirect($url){
    echo "<script>
   window.location.href='$url';
   </script>";

}

$hname = 'localhost';
$uname ='root';
$pass='';
$db = 'ay_hoteldb';

function update($query, $values, $types) {
    global $hname, $uname, $pass, $db;

    $mysqli = new mysqli($hname, $uname, $pass, $db);

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $stmt = $mysqli->prepare($query);

    if ($stmt === false) {
        die("Error preparing statement: " . $mysqli->error);
    }

    $stmt->bind_param($types, ...$values);

    if ($stmt->execute() === false) {
        die("Error executing statement: " . $stmt->error);
    }

    $stmt->close();
    $mysqli->close();

    return true;
}

function updateD($query, $values, $types) {
    global $hname, $uname, $pass, $db;

    $mysqli = new mysqli($hname, $uname, $pass, $db);

    if ($mysqli->connect_error) {
        die("Connection failed: " . $mysqli->connect_error);
    }

    $stmt = $mysqli->prepare($query);

    if ($stmt === false) {
        die("Error preparing statement: " . $mysqli->error);
    }

    $stmt->bind_param($types, ...$values);

    if ($stmt->execute() === false) {
        die("Error executing statement: " . $stmt->error);
    }

    $stmt->close();
    $mysqli->close();

    return true;
}

function insert($query, $values, $types) {
    $hname = 'localhost';
    $uname ='root';
    $pass='';
    $db = 'ay_hoteldb';

    $mysqli = new mysqli($hname, $uname, $pass, $db);

    if ($mysqli->connect_errno) {
        return "Failed to connect to MySQL: " . $mysqli->connect_error;
    }

    if ($stmt = $mysqli->prepare($query)) {
        $stmt->bind_param($types, ...$values);

        if ($stmt->execute()) {
            $stmt->close();
            $mysqli->close();
            return "Feature added successfully!";
        } else {
            $stmt->close();
            $mysqli->close();
            return "Error executing query: " . $stmt->error;
        }
    } else {
        $mysqli->close();
        return "Error preparing query: " . $mysqli->error;
    }
}

function selectAll($table) {
    $hname = 'localhost';
    $uname ='root';
    $pass='';
    $db = 'ay_hoteldb';

    $mysqli = new mysqli($hname, $uname, $pass, $db);

    $mysqli = new mysqli($hname, $uname, $pass, $db);

    if ($mysqli->connect_errno) {
        die("Failed to connect to MySQL: " . $mysqli->connect_error);
    }

    $query = "SELECT * FROM `$table`";
    $result = $mysqli->query($query);

    if (!$result) {
        echo "Error executing query: " . $mysqli->error;
        return false;
    }

    $data = array();
    while ($row = $result->fetch_assoc()) {
        $data[] = $row;
    }

    $result->free();
    $mysqli->close();

    return $data;
}

if (isset($_POST['get_features'])) {
    $res = selectAll('features');
    $i = 1;

    foreach ($res as $row) {
        echo <<<data
        <tr>
            <td>{$i}</td>
            <td>{$row['name']}</td>
        </tr>
data;
        $i++;
    }
}

function alert($type,$msg)
{
   $bs_class = ($type == "success") ? "alert-success" : "alert-danger";


    echo <<<alert
           <div class="alert $bs_class alert-dismissible fade show custom-alert" role="alert">
            <strong class="me-3">$msg</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
         </div>
      alert;

}


?>
