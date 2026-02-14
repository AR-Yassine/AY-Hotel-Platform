<?php 
require('essentials.php');
require('db_config.php');
adminLogin();
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Panel - User Registration</title>
  <?php require('links.php');?>
  <?php require('header.php');?>
  <script src="script.js"></script>
  <?php require('scripts.php');?>
  <link rel="stylesheet" href="style.css">

</head>

<body class="bg-white">
<div class="container-fluid" id="main-content">
  <div class="row">
    <div class="col-lg-10 ms-auto p-4 overflow-hidden">
      <h3 class="mb-4">Registred in Users</h3>

      <div class="card border-0 shadow mb-4">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h5 class="card-title m-0"></h5>
          </div>
          
          <div class="table-responsive-md" style="height: 550px; overflow-y: scroll;">
        <table class="table table-hover border">
            <thead class="sticky-top">
                <tr class="bg-dark text-light">
                    <th scope="col">#</th>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                   
                    <th scope="col">Phone Number</th>
                    <th scope="col">Date of Birth</th>
                    <th scope="col">Address</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php include 'display_users.php'; ?>
            </tbody>
        </table>
    </div>
        </div>
      </div>
    </div>
  </div>
</div>
  <?php require('scripts.php'); ?>
  <script>
        function deleteUser(id) {
            if (confirm("Are you sure you want to delete this user?")) {
                fetch(`delete_users.php?id=${id}`, {
                    method: 'GET'
                }).then(response => response.text())
                .then(data => {
                    alert(data);
                    location.reload();
                });
            }
        }
    </script>
</body>
</html>
           
    
