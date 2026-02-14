<?php

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $siteTitle = $_POST['site-title'];
  $siteAbout = $_POST['site-about'];

  require('db_config.php');

  $sql = "UPDATE `settings` SET `site_title` = '$siteTitle', `site_about` = '$siteAbout' WHERE 1";
  $result = mysqli_query($con, $sql);

  if ($result) {
    echo 'Success';
  } else {
    echo 'Error updating settings'; 
  }
}


?>