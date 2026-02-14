<?php 
require('essentials.php');
require('db_config.php');
adminLogin();
?>
<link rel="stylesheet" href="style.css">

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - Logged in Users</title>
  <?php require('links.php');?>
  <?php require('header.php');?>
  <script src="script.js"></script>
  <?php require('scripts.php');?>

</head>

<body class="bg-white">
<div class="container-fluid" id="main-content">
  <div class="row">
    <div class="col-lg-10 ms-auto p-4 overflow-hidden">
      <h3 class="mb-4">Logged in Users</h3>

      <div class="card border-0 shadow mb-4">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="card-title m-0"></h5>
          </div>

            <div class="table-responsive-md" style="height: 550px; overflow-y: scroll;">
              <table class="table table-hover border">
                  <thead class="sticky-top">
                      <tr class="bg-dark text-light">
                          
                          <th scope="col">Email</th>
                          
                         
                      </tr>
                  </thead>
                  <tbody>
                      <?php
                      // Include database connection
                      $hname = 'localhost';
                      $uname = 'root';
                      $pass = '';
                      $db = 'ay_hoteldb';
                      
                      $conn = new mysqli($hname, $uname, $pass, $db);

                      $sql = "SELECT email, password FROM user_reg";
                      $result = $conn->query($sql);

                      if ($result->num_rows > 0) {
                          while($row = $result->fetch_assoc()) {
                              echo "<tr>
          
                                      <td>{$row['email']}</td>
                                    
              
                                  </tr>";
                          }
                      } else {
                          echo "<tr><td colspan='4'>No records found</td></tr>";
                      }

                      $conn->close();
                      ?>
                  </tbody>
              </table>
          </div>




          
        </div>
      </div>
    </div>
  </div>
</div>
  <?php require('scripts.php'); ?>

</body>
</html>
           
    
