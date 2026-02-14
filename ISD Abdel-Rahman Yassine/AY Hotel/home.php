<?php
include "admin/db_config.php";


?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AY Hotel - HOME</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
<?php require('inc/links.php');?>

<style>
  
.availability-form{
  margin-top: -50px;
  z-index: 2;
  position: relative ;
}

@media screen and (max-width: 575px) {
  .availability-form{
  margin-top: 0px;
  padding: 0 35px;
}

}

</style>
</head>
<body class="bg-light" >

<?php require('inc/header.php');?>


<!-- Carousel -->
<div class="container-fluid px-lg-4 mt-4">
<div class="swiper swiper-container">
    <div class="swiper-wrapper">
      <div class="swiper-slide">
        <img src="images/carousel/1.png"/>
      </div>
      <div class="swiper-slide">
        <img src="images/carousel/2.png"/>
      </div>
      <div class="swiper-slide">
        <img src="images/carousel/3.png"/>
      </div>
      <div class="swiper-slide">
        <img src="images/carousel/3.png">
      </div>
      <div class="swiper-slide">
        <img src="images/carousel/4.png">
      </div>
      <div class="swiper-slide">
        <img src="images/carousel/5.png">
      </div>
      <div class="swiper-slide">
        <img src="images/carousel/6.png">
      </div>
    </div>
  </div>
</div>

<!-- Check Availability -->
<div class="container availability-form">
  <div class="row">
    <div class="col-lg-12 bg-white shadow p-4 rounded">
      <h3 class="mb-4">Check Booking Availability</h3>
      <form>
        <div class="row align-items-end">
          <div class="col-lg-3 mb-3">
            <label  class="form-label" style ="font-weight: 500; font-weight:bold">Check-in</label>
              <input type="date" class="form-control shadow-none">
            </div>

            <div class="col-lg-3 mb-3">
              <label  class="form-label" style ="font-weight: 500; font-weight:bold">Check-out</label>
              <input type="date" class="form-control shadow-none">
            </div>

            <div class="col-lg-3 mb-3">
              <label  class="form-label" style ="font-weight: 500; font-weight:bold">Adult</label>
              <select class="form-select shadow-none">
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
              </select>
            </div>

            <div class="col-lg-2 mb-3">
              <label  class="form-label" style ="font-weight: 500; font-weight:bold">Children</label>
              <select class="form-select shadow-none">
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
              </select>
            </div>

            <div class="col-lg-1 mb-3">
              <button type ="submit" class="btn text-white shadow-none custom-bg">Submit</button>
            </div>
        </div>
      </form>
    </div>
  </div>
</div>
            
<!-- Rooms -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR ROOMS</h2>
<div class="container">
  <div class="row">
    <?php
  $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 26";
$result = mysqli_query($con,$sql);
$row= mysqli_fetch_array($result)
?>

<!-- ROOM 1 -->

    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
        <img src="images/rooms/1.jpg" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title"><?php echo $row['name'];?></h5>
          <h6 class="mb-4"><?php echo $row['price']."$";?> per night</h6>
          <!-- Features -->
          <div class="features mb-4">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
               
                </span> 
          </div>

           <!-- Guests -->
           <div class="guests mb-4">
            <h6 class="mb-1">Guests</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
              <?php echo $row['adult']. " "."Adults";?>
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                <?php echo $row['children']." "."Children";?>
                </span> 
          </div>

          <!-- Facilities -->
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
               
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
              
              </span> 
          </div>

          <!-- Ratings -->
          <div class="rating mb-4">
            <h6 class="mb-1">Ratings</h6>
            <span class="badge rounded-pill bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>       
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="booking_details_deluxe.php" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="deluxeroom_details.php" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>
    

<!-- ROOM 2 -->

<?php
  $sql2= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 27";
$result2 = mysqli_query($con,$sql2);
$row= mysqli_fetch_array($result2)
?>

    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
        <img src="images/rooms/2.png" class="card-img-top">
          <div class="card-body">
          <h5 class="card-title"><?php echo $row['name']?></h5>
          <h6 class="mb-4"><?php echo $row['price']."$"." "."per night"?></h6>

          <!-- Features -->
          <div class="features mb-4">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
               
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
               
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                 
                </span> 
          </div>

         <!-- Guests -->
          <div class="guests mb-4">
            <h6 class="mb-1">Guests</h6>
              <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
              <?php echo $row['adult']. " "."Adults";?>
                </span> 
                <span class="badge rounded-pill bg-light text-dark text-wrap lh-base" >
                <?php echo $row['children']. " "."Adults";?>
                </span> 
          </div>

          <!-- Facilities -->
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
          </div>

          <!-- Ratings -->
          <div class="rating mb-4">
            <h6 class="mb-1">Ratings</h6>
            <span class="badge rounded-pill bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>       
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="booking_details_simple.php" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="simpleroom_details.php" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

      <!-- ROOM 3 -->
      <?php
       $sql= "SELECT `id`, `name`, `area`, `price`, `adult`, `children`, `description`, `status` FROM `rooms` WHERE id = 28";
       $result = mysqli_query($con,$sql); 
       $row= mysqli_fetch_array($result);
      ?>
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin: auto;">
        <img src="images/rooms/3.png" class="card-img-top">
        <div class="card-body">
          <h5 class="card-title"><?php echo $row['name']?></h5>
          <h6 class="mb-4"><?php echo $row['price']."$"." "."per night"?></h6>

          <!-- Features -->
          <div class="features mb-4">
            <h6 class="mb-1">Features</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
                </span> 
          </div>

         <!-- Guests -->
          <div class="guests mb-4">
            <h6 class="mb-1">Guests</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
              <?php echo $row['adult']." "."Adult"?>
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                <?php echo $row['children']." "."Child"?>
                </span> 
          </div>

          <!-- Facilities -->
          <div class="facilities mb-4">
            <h6 class="mb-1">Facilities</h6>
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
            
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
               
                </span> 
                <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
                
              </span> 
              <span class="badge rounded-pill bg-light text-dark mb-3 text-wrap lh-base" >
              
              </span> 
          </div>

          <!-- Ratings -->
          <div class="rating mb-4">
            <h6 class="mb-1">Ratings</h6>
            <span class="badge rounded-pill bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>       
          </div>

                <div class="d-flex justify-content-evenly mb-2">
                <a href="booking_details_superdeluxe.php" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
                <a href="superdeluxeroom_details.php" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
              </div>
          </div>
        </div>
    </div>

    <div class="col-lg-12 text-center mt-5">
          <a href="rooms.php"class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Rooms >>></a>
        </div>
  </div>
</div>

  <!-- Facilities -->
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">OUR FACILITIES</h2>
<div class = "container">
  <div class="row justify-content-evenly px-lg-0 px-md-0 px-5">

    <div class ="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
      <img src="images/facilities/Wi-Fi.svg" width= "80px">
      <h5 class ="mt-3">Wi-Fi</h5>
    </div>

    <div class ="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
      <img src="images/facilities/TV.svg" width= "80px">
      <h5 class ="mt-3">TV</h5>
    </div>

    <div class ="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
      <img src="images/facilities/Spa.svg" width= "80px">
      <h5 class ="mt-3">Spa</h5>
    </div>

    <div class ="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
      <img src="images/facilities/AC.svg" width= "80px">
      <h5 class ="mt-3">AC</h5>
    </div>

    <div class ="col-lg-2 col-md-2 text-center bg-white rounded shadow py-4 my-3">
      <img src="images/facilities/Heater.svg" width= "80px">
      <h5 class ="mt-3">Heater</h5>
      </div>

    </div>
 </div>

    <div class="col-lg-12 text-center mt-5">
      <a href="facilities.php"class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Facilities >>></a>
    </div>
  

<!--
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">TESTIMONIALS</h2>
<div class="container">
  <div class="swiper swiper-testimonials">
    <div class="swiper-wrapper">

      <div class="swiper-slide bg-white p-4">
        <div class= "profile d-flex align-items-center p-4">
          <img src= "images/facilities/TV.svg" width ="30px">
          <h6 class="p-2">User 1</h6>
        </div>
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. 
          Magni eos asperiores distinctio totam dolore excepturi 
          vitae porro sed iure odit.
        </p>
        <div class="rating">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
        </div>
      </div> 

      <div class="swiper-slide bg-white p-4">
        <div class= "profile d-flex align-items-center p-4">
          <img src= "images/facilities/TV.svg" width ="30px">
          <h6 class="p-2">User 2</h6>
        </div>
        <p>
          Lorem ipsum dolor sit amet consectetur adipisicing elit. 
          Magni eos asperiores distinctio totam dolore excepturi 
          vitae porro sed iure odit.
        </p>
        <div class="rating">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
        </div>
      </div> 

      <div class="swiper-slide bg-white p-4">
  <div class="profile text-center mb-3">
    <img src="images/facilities/TV.svg" width="30px">
    <h6 class="p-2 mb-0">User 3</h6><br>
  </div>
  <p>
    Lorem ipsum dolor sit amet consectetur adipisicing elit. 
    Magni eos asperiores distinctio totam dolore excepturi 
    vitae porro sed iure odit.
  </p>
  <div class="rating text-center">
    <i class="bi bi-star-fill text-warning"></i>
    <i class="bi bi-star-fill text-warning"></i>
    <i class="bi bi-star-fill text-warning"></i>
    <i class="bi bi-star-fill text-warning"></i>
  </div>
</div>



    </div>
    <div class="swiper-pagination"></div>
  </div>
</div>
-->

<!-- Reach US -->
<div class="container">
<h2 class="mt-5 pt-4 mb-4 text-center fw-bold h-font">Reach Us</h2>

<div class="container">
  <div class= "row">
    <div class = "col-lg-8 col col-md-8 p-4 mb-lg-0 mb-3 bg-white rounded ">
    <iframe class="w-100 rounded" height="320"  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3312.1923596306256!2d35.49273147633061!3d33.884699426557674!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x151f1721587e1d6d%3A0xaa7f5769dc576d98!2sLebanese%20International%20University!5e0!3m2!1sen!2slb!4v1713214291996!5m2!1sen!2slb"  loading="lazy"></iframe>
    </div>
    <div class="col-lg-4 col-md-4">
      <div class="bg-white p-4 rounded mb-4">
        <h5>Call us</h5>
        <a href="tel +961 3 111 222" class="d-inline-block-mb-2 text-decoration-none text-dark">
        <i class="bi bi-telephone-fill"></i> +961 3 111 222
      </a>
<br>
      <a href="tel +961 3 444 555" class="d-inline-block-mb-2 text-decoration-none text-dark">
        <i class="bi bi-telephone-fill"></i> +961 3 444 555</a>
      </div>

      <div class="bg-white p-4 rounded mb-4">
        <h5>Contact Us</h5>
        <a href="#" class="d-inline-block-mb-3">
        <span class= "badge bg-light text-dark fs-6 p-2"> <i class="bi bi-envelope-fill"></i>
          abdelrahmanyassine@gmail.com
        </span>
      </a>
      <br><br>
      <a href="#" class="d-inline-block-mb-4">
        <span class= "badge bg-light text-dark fs-6 p-2"><i class="bi bi-envelope-fill"></i>
          ayhotel@gmail.com
        </span>
      </a>
      </div>
    </div>
  </div>
</div>
</div>


<?php require('inc/footer.php');?>

<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<script>
    var swiper = new Swiper(".swiper-container", {
      spaceBetween: 30,
      effect: "fade",
      autoplay: {
        delay: 1000,
        disableOnInteraction: false,

      }
    });

      var swiper = new Swiper(".swiper-testimonials", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      slidesPerView: "3",
      loop: true,
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false,
      },
      pagination: {
        el: ".swiper-pagination",
      },
      breakpoints : {
        320:{
          slidesPerView: 1,
        },
        640: {
          slidesPerView: 1,
        },
        768: {
          slidesPerView: 2,
        },
        1024: {
          slidesPerView: 3,
        },
      }
    });
  </script>

</body>
</html>