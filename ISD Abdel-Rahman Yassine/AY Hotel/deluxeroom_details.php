
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Room - DETAILS</title>
    <?php 
    include "admin/db_config.php";
    require('inc/header.php');
    require('inc/links.php');
    ?>
</head>
<body>
<div class="card mb-4 border-0 shadow">
<div class="row g-0 p-3 align-items-center">
      <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
      <img src="images/rooms/1.jpg" class="img-fluid rounded">
      </div>
      <?php
       $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 26";
       $result = mysqli_query($con,$sql); 
       $row= mysqli_fetch_array($result);
      ?>

      <div class="col-md-5 px-lg-3 px-md-3 px-0">
      <h3 class="mb-3"><?php echo $row['name']?></h3>
   

      <div class="description mb-3">
            <h6 class="mb-1">Description</h6>
              <span class="badge bg-light text-dark mb-3 text-wrap lh-base">
             <?php echo $row['description']?>
             </span> 
        </div>

      <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 3 Rooms
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Balcony
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Bathroom
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Sofa
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 Kitchen
                </span> 
                </div>

        <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 1 TV
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Wi-Fi
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 AC
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                Heater
              </span> 
                </div>

         <div class="guests">
            <h6 class="mb-1">Guests</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 <?php echo $row['adult']." "."Adults"?>
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                <?php echo $row['children']." "."Child"?>
                </span> 
          </div>
          <div class="area mb-3">
            <h6 class="mb-1">Area</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
              <?php echo $row['area']." "."ft"?>
                </span> 
                </div>
          
      
      </div>

      <div class="col-md-2 text-center">
           <h6 class="mb-4"><?php echo $row['price']."$"." "."per night"?></h6>
           <a href="booking_details_deluxe.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
     </div>

   <?php require('inc/footer.php');?>
</body>
</html>
