<?php
// Database connection
$hname = 'localhost';
$uname = 'root';
$pass = '';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname, $uname, $pass, $db);

// Check connection
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Get the room ID from the request (e.g., passed as a query parameter)
$room_id = isset($_GET['room_id']) ? intval($_GET['room_id']) : 29;

// Fetch room details from the database
$sql = "SELECT name, area, price, adult, children FROM rooms WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $room_id);
$stmt->execute();
$stmt->bind_result($name, $area, $price, $adult_capacity, $child_capacity);
$stmt->fetch();
$stmt->close();
$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Details</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <?php 
    require("inc/links.php");
    require("inc/header.php");
    ?>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }
        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }
        h2 {
            margin-bottom: 20px;
            color: #333;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #333;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .form-group textarea {
            resize: vertical;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Room Details</h2>
        <div class="form-group">
            <label for="name">Room Name</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" readonly>
        </div>
        <div class="form-group">
            <label for="area">Area</label>
            <input type="text" id="area" name="area" value="<?php echo htmlspecialchars($area); ?>" readonly>
        </div>
        <div class="form-group">
            <label for="price">Price</label>
            <input type="text" id="price" name="price" value="<?php echo htmlspecialchars($price); ?>" readonly>
        </div>

    </div>

    <div class="container availability-form">
        <div class="row">
            <div class="col-lg-12 bg-white shadow p-4 rounded">
                <h3 class="mb-4">Booking Information</h3>
                <form action="booking_confirmation.php" method="post">
                <div class="form-group">
                    <label class="form-label">Check-in</label>
                    <input type="text" class="form-control"readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Check-out</label>
                    <input type="text" class="form-control"  readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Number of Adults</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($adult_capacity); ?>" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Number of Children</label>
                    <input type="text" class="form-control" value="<?php echo htmlspecialchars($child_capacity); ?>" readonly>
                </div>
                
                <button type="submit"  class="btn btn-custom-bg btn-success ">Submit Booking</button>
                </form>

            </div>
        </div>
    </div>
    <?php require("inc/footer.php");?>
</body>
</html>
