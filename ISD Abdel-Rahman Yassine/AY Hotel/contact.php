<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AY Hotel - CONTACT US</title>
<?php require('inc/links.php'); ?>
</head>
<body class="bg-light" >
<?php

?>
<?php require('inc/header.php');?>

<div class= "my-5 px-4">
  <h2 class="fw-bold h-font text-center">Contact us</h2>

  <div class="h-line bg-dark"></div>
  <p class = "text-center mt-3" >
  "Questions, concerns, or simply eager to chat? We're here for you! Reach out to our dedicated team via phone, email, <br>
  or the contact form below. Let us assist you in making your stay exceptional. Your satisfaction is our priority!"
  </p>
</div>

<div class="container-fluid">
  <div class="row">
    <div class="col-lg-6 col-md-6 px-4">
      <div class="bg-white rounded shadow p-4">
        <iframe class="w-100 rounded" height="320"  src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3312.1923596306256!2d35.49273147633061!3d33.884699426557674!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x151f1721587e1d6d%3A0xaa7f5769dc576d98!2sLebanese%20International%20University!5e0!3m2!1sen!2slb!4v1713214291996!5m2!1sen!2slb"  loading="lazy"></iframe>
        <h5 class = "mt-2">Address</h5>
        <a href="https://maps.app.goo.gl/gG7nAHYxgbGJ8ZmbA" target="_blank" class="d-inline block text-decoration-none text-dark mb-2">
        <i class="bi bi-geo-alt-fill"></i> AY Hotel, Mousaitbeh, Beirut
        </a>

        <h5 class="mt-4">Call us</h5>
        <a href="tel +961 3 111 222" class="d-inline-block-mb-2 text-decoration-none text-dark">
        <i class="bi bi-telephone-fill"></i>+961 3 111 222
      </a>
      <br>
        <a href="tel +961 3 444 555" class="d-inline-block-mb-2 text-decoration-none text-dark">
          <i class="bi bi-telephone-fill"></i>+961 3 444 555
       </a>

       <h5 class="mt-4">Email: </h5>
       <i class="bi bi-envelope-fill"></i>
       <a href="mail: abdelrahmanyassine@gmail.com" class="d-inline-block text-decoration-none text-dark">
        abdelrahmanyassine@gmail.com
      </a>

      </div>
    </div>

    <div class="col-lg-6 col-md-6 px-4">
      <div class="bg-white rounded shadow p-4">
        <form method="POST" action="">
          <h5>Send a message</h5>

          <div class="mb-3">
           <label  class="form-label" style="font-weight: 500">Name</label>
          <input name = "name" required type ="text" class="form-control shadow-none">
        </div>

        <div class="mb-3">
           <label  class="form-label" style="font-weight: 500">Email</label>
          <input name="email" required type="email" class="form-control shadow-none">
        </div>

        <div class="mb-3">
           <label   class="form-label" style="font-weight: 500">Subject</label>
          <input name ="subject" type="text" class="form-control shadow-none">
        </div>

        <div class="mb-3">
           <label  class="form-label" style="font-weight: 500">Message</label>
          <textarea  name ="message" class="form-control shadow-none" rows="3" style= "resize: none" ></textarea>
        </div>

        <button type="submit" name ="send" class="btn text-white custom-bg mt-3">Send</button>
        </form>

      </div>
    </div>
  </div>
</div>




<?php require('inc/footer.php');?>



</body>
</html>
<?php
$hname = 'localhost';
$uname ='root';
$pass='';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname,$uname,$pass,$db);

if(!$con){
    die("Cannot Connect to the Database".mysqli_connect_error());

}

// Handle form submission
if(isset($_POST['send'])){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    // SQL query with placeholders
    $q = "INSERT INTO `user_queries`(`name`, `email`, `subject`, `message`) VALUES (?,?,?,?)";

    // Prepare the statement
    $stmt = $con->prepare($q);

    // Bind parameters
    $stmt->bind_param("ssss", $name, $email, $subject, $message);

    // Execute the statement
    if($stmt->execute()) {
        // Query executed successfully
        echo "Query submitted successfully!";
    } else {
        // Error handling if the query fails
        echo "Error: " . $con->error;
    }

    // Close the statement
    $stmt->close();
}
?>