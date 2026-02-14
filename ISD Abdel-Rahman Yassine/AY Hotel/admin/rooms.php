<?php 
require('essentials.php');
require('db_config.php');
adminLogin();
?>
<link rel="stylesheet" href="style.css">
<?php if(isset($_SESSION['message'])): ?>
    <div class="alert success">
        <?php echo $_SESSION['message']; ?>
    </div>
    <?php unset($_SESSION['message']); ?>
<?php endif; ?>


<?php
if(isset($_GET['seen'])){
    $frm_data = filteration($_GET);
    
    if($frm_data['seen'] == 'all'){
        $q = "UPDATE `user_queries` SET `seen`=?";
        $values = [1];
        
        if(update($q, $values, 'i')){
            $_SESSION['message'] = "Success: Marked all as read";
        }
        else{
            $_SESSION['message'] = "Error: Operation Failed";
        }
    }
    else{
        $q = "UPDATE `user_queries` SET `seen`=? WHERE `sr_no`=?";
        $values = [1, $frm_data['seen']];
        
        if(update($q, $values, 'ii')){
            $_SESSION['message'] = "Success: Marked as read";
        }
        else{
            $_SESSION['message'] = "Error: Operation Failed";
        }
    }
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}

if(isset($_GET['del'])){
    $frm_data = filteration($_GET);
    
    if($frm_data['del'] == 'all'){
        $q = "DELETE FROM `user_queries`";
        if(mysqli_query($con,$q)){
            $_SESSION['message'] = "Success: All data deleted";
        }
        else{
            $_SESSION['message'] = "Error: Operation Failed";
        } 
    }
    else{
        $q = "DELETE FROM `user_queries` WHERE `sr_no`=?";
        $values = [$frm_data['del']];
        
        if(updateD($q, $values, 'i')){
            $_SESSION['message'] = "Success: Data deleted";
        }
        else{
            $_SESSION['message'] = "Error: Operation Failed";
        }
    }
    header("Location: {$_SERVER['PHP_SELF']}");
    exit();
}


if (isset($_POST['rem_feature'])) {
    $frm_data = filteration($_POST);
    $featureId = $frm_data['rem_feature'];

    $q = "DELETE FROM `features` WHERE `id` = ?";
    $stmt = $con->prepare($q);
    $stmt->bind_param('i', $featureId);

    if ($stmt->execute()) {
        echo "Record deleted successfully.";
    } else {
        echo "Error deleting record: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Rooms</title>
  <?php require('links.php');?>
  <?php require('header.php');?>
  <script src="script.js"></script>
  <?php require('scripts.php');?>

</head>

<body class="bg-white">
<div class="container-fluid" id="main-content">
  <div class="row">
    <div class="col-lg-10 ms-auto p-4 overflow-hidden">
      <h3 class="mb-4">Rooms</h3>

      <div class="card border-0 shadow mb-4">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="card-title m-0"></h5>
            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#add-room">
              <i class="bi bi-plus-square"></i> Add
            </button>
          </div>

          <div class="table-responsive-md" style="height: 550px; overflow-y: scroll;">
            <table class="table table-hover border">
              <thead class="sticky-top">
                <tr class="bg-dark text-light">
                 <th scope="col">#</th>
                  <th scope="col">Name</th>
                  <th scope="col">Area</th>
                  <th scope="col">Price</th>
                  <th scope="col">Adults</th>
                  <th scope="col">Childrens</th>
                  <th scope="col">Status</th>
                  <th scope="col">Action</th>

                  
                </tr>
              </thead>
              <tbody id="room-data">
                <?php 
                 $hname = 'localhost';
                 $uname = 'root';
                 $pass = '';
                 $db = 'ay_hoteldb';
                 
                 $con = new mysqli($hname, $uname, $pass, $db);
                 $sql = "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE 1";
                 $result = $con->query($sql);

                 if ($result->num_rows > 0) {
                  while($row = $result->fetch_assoc()) {
                      echo "<tr>
                              
                              <td>{$row['id']}</td>
                              <td>{$row['name']}</td>
                              <td>{$row['area']}</td>
                              <td>{$row['price']}</td>
                              <td>{$row['adult']}</td>
                              <td>{$row['children']}</td> 
                              <td>{$row['status']}</td>
                              <td>
                    <button class='btn btn-danger btn-sm' onclick='deleteRoom({$row['id']})'>Delete</button>
                </td>
                          </tr>";
                  }
              } else {
                  echo "<tr><td colspan='4'>No records found</td></tr>";
              }

              $con->close();
                ?>
              </tbody>
            </table>
          </div>

          <div class="modal fade" id="add-room" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
              <form id="add_room_form" autocomplete="off" method="POST" action="">
                <div class="modal-content">
                  <div class="modal-header">
                    <h5 class="modal-title">Add Room</h5>
                  </div>
                  <div class="modal-body">
                    <div class="row">
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control shadow-none">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Area</label>
                        <input type="number" min="1" name="area" class="form-control shadow-none">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Price</label>
                        <input type="number" name="price" class="form-control shadow-none">
                        </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Quantity</label>
                        <input type="number" name="quantity" class="form-control shadow-none">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Adult(Max.)</label>
                        <input type="number" name="adult" class="form-control shadow-none">
                      </div>
                      <div class="col-md-6 mb-3">
                        <label class="form-label">Children(Max.)</label>
                        <input type="number" name="children" class="form-control shadow-none">
                      </div>
                      <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Features</label>
                        <div class="row">
                          <?php
                          $con = mysqli_connect($hname, $uname, $pass, $db);
                          $query = "SELECT * FROM features";
                          $result = mysqli_query($con, $query);

                          while ($row = mysqli_fetch_assoc($result)) {
                            $name = $row['feature_name'];
                            $id = $row['id'];

                            echo "
                            <div class='col-md-3 mb-1'>
                              <label>
                                <input type='checkbox' name='features[]' value='$id' class='form-check-input shadow-none'>
                                $name
                              </label>
                            </div>
                            ";
                          }

                          // Close the database connection
                          mysqli_close($con);
                          ?>
                        </div>
                      </div>
                      <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Facilities</label>
                        <div class="row">
                          <?php
                          $con = mysqli_connect($hname, $uname, $pass, $db);
                          $query = "SELECT * FROM facilities";
                          $result = mysqli_query($con, $query);

                          while ($row = mysqli_fetch_assoc($result)) {
                            $name = $row['facility_name'];
                            $id = $row['id'];

                            echo "
                            <div class='col-md-3 mb-1'>
                              <label>
                                <input type='checkbox' name='facilities[]' value='$id' class='form-check-input shadow-none'>
                                $name
                              </label>
                            </div>
                            ";
                          }

                          // Close the database connection
                          mysqli_close($con);
                          ?>
                        </div>
                      </div>
                      <div class="col-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="desc" rows="4" class="form-control shadow-none" required></textarea>
                      </div>
                    </div>
                  </div>
                  <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary shadow-none" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary text-white shadow-none custom-bg">Submit</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <?php require('scripts.php'); ?>

  <script>
    let add_room_form = document.getElementById('add_room_form');
    add_room_form.addEventListener('submit',function(e){
        e.preventDefault();
        add_room();
    });

    function add_room()
    {
        let data = new FormData();
        data.append('add_room','');
        data.append('name',add_room_form.element['name'].value);
        data.append('area',add_room_form.element['area'].value);
        data.append('price',add_room_form.element['price'].value);
        data.append('quantity',add_room_form.element['quantity'].value);
        data.append('adult',add_room_form.element['adult'].value);
        data.append('children',add_room_form.element['children'].value);
        data.append('desc',add_room_form.element['desc'].value);

        let featrues = [];
        add_room_form.element['featrues'].forEach(el =>{
            if(el.checked){
                featrues.push(el.value);
                
            }
        });

        let facilities = [];
        add_room_form.element['facilities'].forEach(el =>{
            if(el.checked){
                facilities.push(el.value);
                
            }
        });

        data.append('features',JSON.stringify(featrues));
        data.append('facilities',JSON.stringify(featrues));

        let xhr = new XMLHttpRequest();
        xhr.open("POST","ajax/rooms.php",true);

        xhr.onload =function(){
            var myModal =document.getElementById('add-room');
            var modal = bootstrap.Modal.getInstance(myModal);
            modal.hide();

            if(this.responseText == 1){
                alert('success','New room added!');
                add_room_form.reset(); 
            }
            else{
                alert('error', 'Server down!');
            }
        }
        xhr.send(data);

    }
        
  </script>

  <script>
function deleteRoom(roomId) {
    if (confirm('Are you sure you want to delete this room?')) {
        let xhr = new XMLHttpRequest();
        xhr.open("POST", "ajax/delete_room.php", true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.onload = function() {
            if (this.responseText == 'success') {
                document.getElementById('row_' + roomId).remove();
                alert('Room deleted successfully.');
            } else {
                alert('Error deleting room: ' + this.responseText);
            }
        };
        xhr.send('id=' + roomId);
    }
}
</script>


</body>
</html>
           
    
