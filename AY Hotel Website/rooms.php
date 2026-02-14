<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AY Hotel - ROOMS</title>
<?php require('inc/links.php'); ?>
</head>
<body class="bg-light" >

<?php require('inc/header.php');
include "admin/db_config.php";
?>

<div class= "my-5 px-4">
  <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>

  <div class="h-line bg-dark"></div>
  <p class = "text-center mt-3" >
  "Explore our collection of meticulously designed rooms, each crafted to cater to your comfort and preferences. <br>
   Whether you seek a cozy retreat, a spacious suite, or a room with a breathtaking view, our accommodations promise an unforgettable stay.<br>
   Discover the perfect room for your next getaway and make your reservation today."
  </p>
</div>

<div class="container-fluid">
  <div class="row">
    
    <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 ps-4">
      <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
        <div class="container-fluid flex-lg-column align-items-stretch">
        <h4 class="mt-2">FILTERS</h4>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="filterDropDown">
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse flex-column align-items-stretch mt-2" id="filterDropDown">

              <div class="border bg-light p-3 rounded mb-3">
                <h5 class="mb-3" style="font-size: 18px">CHECK AVAILABILITY</h5>
                <label  class="form-label">Check-in</label>
                <input type="date" class="form-control shadow-none mb-3">
                <label  class="form-label">Check-out</label>
                <input type="date" class="form-control shadow-none">
              </div>
    
              <div class="border bg-light p-3 rounded mb-3">
                <h5 class="mb-3" style="font-size: 18px">FACILITIES</h5>

                <div class="mb-2">
                   <input type="checkbox" id="AC"  class="form-check-input shadow-none mb-3">
                   <label  class="form-label">AC</label>
                  </div>

                  <div class="mb-2">
                   <input type="checkbox" id="TV"  class="form-check-input shadow-none mb-3">
                   <label  class="form-label">TV</label>
                  </div>

                  <div class="mb-2">
                   <input type="checkbox" id="SPA"  class="form-check-input shadow-none mb-3">
                   <label  class="form-label">SPA</label>
                  </div>

                  <div class="mb-2">
                   <input type="checkbox" id="HE"  class="form-check-input shadow-none mb-3">
                   <label  class="form-label">Heater</label>
                  </div>

                  <div class="mb-2">
                   <input type="checkbox" id="HW"  class="form-check-input shadow-none mb-3">
                   <label  class="form-label">Hot Water</label>
                  </div>
              </div>

              <div class="border bg-light p-3 rounded mb-3">
                <h5 class="mb-3" style="font-size: 18px">GUESTS</h5>
                <div class="d-flex ">
                  <div class="me-5">
                  <label class="form-label">Adults</label>
                  <input type="number" class="form-control shadow-none">
                  </div>
                  <div>
                  <label class="form-label">Children</label>
                  <input type="number" class="form-control shadow-none">
                 </div>
                </div>
              </div>
              </div>
            </div> 
        </nav>
      </div>

      <div class="col-lg-9 col-md-12 px-4">

    <!-- ROOM 1 -->

    <?php
       $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 27";
       $result = mysqli_query($con,$sql); 
       $row= mysqli_fetch_array($result);
      ?>


      <div class="card mb-4 border-0 shadow">
      <div class="row g-0 p-3 align-items-center">
      <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
      <img src="images/rooms/1.jpg" class="img-fluid rounded">
      </div>

      <div class="col-md-5 px-lg-3 px-md-3 px-0">
      <h6 class="mb-3"><?php echo $row['name']?></h6>
      <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Rooms
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 1 Balcony
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 1 Bathroom
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Sofa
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
                </div>

                <div class="guests">
            <h6 class="mb-1">Guests</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
              <?php echo $row['adult']." "."Adults" ?>
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                <?php echo $row['children']." "."Child" ?>
                </span> 
          </div>
      
      </div>

      <div class="col-md-2 text-center">
           <h6 class="mb-4"><?php echo $row['price']."$"." "."per night" ?></h6>
           <a href="booking_details_simple.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
           <a href="simpleroom_details.php" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
    
     </div>

    </div>
    </div>

    <!-- ROOM 2 -->
    <?php
       $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 26";
       $result = mysqli_query($con,$sql); 
       $row= mysqli_fetch_array($result);
      ?>

    <div class="card mb-4 border-0 shadow">
      <div class="row g-0 p-3 align-items-center">
      <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
      <img src="images/rooms/2.png" class="img-fluid rounded">
      </div>

      <div class="col-md-5 px-lg-3 px-md-3 px-0">
      <h6 class="mb-3" ><?php echo $row['name']?></h6>
      <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 4 Rooms
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Balcony
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 2 Bathroom
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 3 Sofa
                </span> 
                </div>

                <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 1 TV
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 AC
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Wi-Fi
              </span> 
                 <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Hot Water
              </span>
                </div>

                <div class="guests">
            <h6 class="mb-1">Guests</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
              <?php echo $row['adult']." "."Adult"?>
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                <?php echo $row['children']." "."Child"?>
                </span> 
          </div>
      
      </div>

      <div class="col-md-2 text-center">
           <h6 class="mb-4"><?php echo $row['price']."$"." "."per night"?></h6>
           <a href="booking_details_deluxe.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
           <a href="deluxeroom_details.php" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>



    
     </div>

    </div>
    </div>

    <!-- ROOM 3 -->

    <?php
       $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 28";
       $result = mysqli_query($con,$sql); 
       $row= mysqli_fetch_array($result);
      ?>
    <div class="card mb-4 border-0 shadow">
      <div class="row g-0 p-3 align-items-center">
      <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
      <img src="images/rooms/3.png" class="img-fluid rounded">
      </div>

      <div class="col-md-5 px-lg-3 px-md-3 px-0">
      <h6 class="mb-3" ><?php echo $row['name']?></h6>
      <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 5 Rooms
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 3 Balcony
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 3 Bathroom
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 5 Sofa
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 1 Kitchen
                </span> 
                </div>

                <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 1 TV
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 AC
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Wi-Fi
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 SPA
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Heater
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Hot Water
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
      
      </div>

      <div class="col-md-2 text-center">
           <h6 class="mb-4"><?php echo $row['price']."$"." "."per night"?></h6>
           <a href="booking_details_superdeluxe.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
           <a href="superdeluxeroom_details.php" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
     </div>

    </div>
    

    </div>
    <?php
       $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 29";
       $result = mysqli_query($con,$sql); 
       $row= mysqli_fetch_array($result);
      ?>
    <div class="card mb-4 border-0 shadow">
      <div class="row g-0 p-3 align-items-center">
      <div class="col-md-5 mb-lg-0 mb-md-0 mb-3">
      <img src="images/rooms/5.png" class="img-fluid rounded">
      </div>

      <div class="col-md-5 px-lg-3 px-md-3 px-0">
      <h6 class="mb-3" ><?php echo $row['name']?></h6>
      <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 5 Rooms
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 3 Balcony
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 3 Bathroom
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 5 Sofa
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 1 Kitchen
                </span> 
                </div>

                <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 1 TV
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 AC
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Wi-Fi
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 SPA
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Heater
              </span> 
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                 Hot Water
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
      
      </div>

      <div class="col-md-2 text-center">
           <h6 class="mb-4"><?php echo $row['price']."$"." "."per night"?></h6>
           <a href="booking_details_suite.php" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
           <a href="suite_room_details.php" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
     </div>

    </div>
  </div> 
</div>
  
<?php require('inc/footer.php');?>

</body>
</html>