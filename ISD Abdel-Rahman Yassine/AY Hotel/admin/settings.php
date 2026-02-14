<?php 

require('essentials.php');
adminLogin();
session_regenerate_id(true);

$hname = 'localhost';
$uname ='root';
$pass='';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname,$uname,$pass,$db);

if(!$con){
    die("Cannot Connect to the Database".mysqli_connect_error());

}




$sql = "SELECT `sr_no`, `site_title`, `site_about`, `shutdown` FROM `settings` WHERE 1";
$res = mysqli_query($con, $sql);
$data = mysqli_fetch_assoc($res);

$srnum = $data['sr_no'];
$site_title = $data['site_title'];
$site_about = $data['site_about'];
$shutdown = $data['shutdown'];

$sql2 = "SELECT  `sr_no`, `address`, `gmap`, `pn1`, `pn2`, `fb`, `insta`, `twitter`, `email` FROM `contact_details` WHERE 1";

$res = mysqli_query($con, $sql2);
$data = mysqli_fetch_assoc($res);

$add = $data['address'];
$gmap = $data['gmap'];
$pn1 = $data['pn1'];
$pn2 = $data['pn2'];
$email = $data['email'];
$insta = $data['insta'];
$twitter = $data['twitter'];
$facebook = $data['fb'];

$sql3 = "SELECT `ceo_name` FROM `manegment_team` WHERE 1";

$res = mysqli_query($con, $sql3);
$data = mysqli_fetch_assoc($res);

$ceo_name = $data['ceo_name'];

require('update_general_settings.php');
require('update_management_team.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Settings</title>
    <?php 
    require('links.php');
    require('header.php');
    require('scripts.php');
    require('update_general_settings.php');
    require('update_management_team.php');

    ?>
  
    
    <link rel="stylesheet" href="style.css">
    <script src="settings.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
   

</head>
<body class="bg-white">
    <div class="container-fluid" id="main-content">
        <div class="row">
            <div class="col-lg-10 ms-auto p-4 overflow-hidden">
                <h3 class="mb-4">Settings</h3>
               <!-- General settings section -->
                <div class="card border-0 shadow mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">General Settings</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#general-s">
                                <i class="bi bi-pencil-square"></i> Edit
                            </button>
                        </div>
                        <h6 class="card-title mb-1 fw-bold">Site Title</h6>
                        <p class="card-text" id="site_title"><?php echo "$site_title ";?></p>
                        <h6 class="card-title mb-1 fw-bold">About us</h6>
                        <p class="card-text" id="site_about"><?php echo "$site_about"?></p>  
                    </div>
            </div>

                <!-- General settings modal -->
                <div class="modal fade" id="general-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                    <div class="modal-dialog">
                        <form id="general_s_form">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">General Settings</h5>
                                </div>
                                <div class="modal-body">
                                    <div class="mb-3">
                                        <label class="form-label">Site Title</label>
                                        <input type="text" id="site-title" name="site-title" class="form-control shadow-none" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">About</label>
                                        <textarea id="site-about" name="site_about" class="form-control shadow-none" rows="6" required></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn text-secondary shadow-none" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn custom-bg text-white shadow-none">Submit</button>
                                </div>
                            </div>
                        </form>  
                    </div>
            </div>

                <!-- Shutdown section -->
                <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                    <h5 class="card-title m-0">Shutdown Website</h5>
                    <div class="form-check form-switch">
                        <form>
                        <input class="form-check-input" type="checkbox" id="shutdown-toggle">
                        </form>
                    </div>
                    </div>
                    <p class="card-text">
                    No customer will be allowed to book a hotel room when the shutdown mode is turned on.
                    </p>
                </div>
            </div>
                <!-- Contact details section -->

                <div class="card border-0 shadow mb-4 shadow">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">Contact Settings</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#contact-s">
                             <i class="bi bi-pencil-square"></i> Edit
                            </button>
                           
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-4">
                                <h6 class="card-subtitle mb-1 fw-bold">Address</h6>
                                <p class="card-text" id="address"> <?php echo "$add" ?></p>
                                </div>

                                <div class="mb-4">
                                <h6 class="card-subtitle mb-1 fw-bold">Google map</h6>
                                <p class="card-text" id="gmap"> <?php echo "$gmap"?></p>
                                </div>

                                <div class="mb-4">
                                <h6 class="card-subtitle mb-1 fw-bold">Email</h6>
                                <p class="card-text" id="email"> <?php echo "$email"?></p>
                                </div>

                                <div class="col-lg-6">
                                <div class="mb-4">
                                <h6 class="card-subtitle mb-1 fw-bold">Phone number</h6>
                                <p class="card-text mb-1">
                                <i class="bi bi-telephone-fill"> <?php echo "$pn1"?></i>
                                <span id="pn1"></span>
                                </p>
                                <p class="card-text">
                                <i class="bi bi-telephone-fill"> <?php echo "$pn2"?></i>
                                <span id="pn2"></span>
                                </p>
                                </div>
                                </div>

                                <div class="col-lg-6">
                                <div class="mb-4">
                                <h6 class="card-subtitle mb-1 fw-bold">Social Links</h6>
                                <p class="card-text mb-1">
                                <i class="bi bi-facebook"> <?php echo "$facebook"?></i>
                                <span id="fb"></span>
                                </p>
                                <p class="card-text mb-1">
                                <i class="bi bi-instagram"> <?php echo "$insta"?></i></i>
                                <span id="insta"></span>
                                </p>
                                <p class="card-text mb-1">
                                <i class="bi bi-twitter-x"> <?php echo "$twitter"?></i>
                                <span id="twitter"></span>
                                </p>
                                </div>
                                </div>
                            </div>
                        </div>

                        <!-- Contact details modal -->

                <div class="modal fade" id="contact-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="contacts_s_form">
                    <div class="modal-content">
                        <div class="modal-header">
                        <h5 class="modal-title">Contact Settings</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                        <div class="mb-3">
                            <label for="address-input" class="form-label">Address</label>
                            <input type="text" id="address-input" class="form-control" name="address" value="<?php echo $add; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="gmap-input" class="form-label">Google map</label>
                            <input type="text" id="gmap-input" class="form-control" name="gmap" value="<?php echo $gmap; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="pn1-input" class="form-label">Phone number 1</label>
                            <input type="text" id="pn1-input" class="form-control" name="pn1" value="<?php echo $pn1; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="pn2-input" class="form-label">Phone number 2</label>
                            <input type="text" id="pn2-input" class="form-control" name="pn2" value="<?php echo $pn2; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="email-input" class="form-label">Email</label>
                            <input type="text" id="email-input" class="form-control" name="email" value="<?php echo $email; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="facebook-input" class="form-label">Facebook</label>
                            <input type="text" id="facebook-input" class="form-control" name="facebook" value="<?php echo $facebook; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="insta-input" class="form-label">Instagram</label>
                            <input type="text" id="insta-input" class="form-control" name="insta" value="<?php echo $insta; ?>">
                        </div>
                        <div class="mb-3">
                            <label for="twitter-input" class="form-label">Twitter</label>
                            <input type="text" id="twitter-input" class="form-control" name="twitter" value="<?php echo $twitter; ?>">
                        </div>
                        </div>
                        <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                        </div>
                     </div>
                    </form>
                </div>
            </div>

         </div>
            </div>

                    <!-- Management Team section -->
                 <div class="card border-0 shadow mb-4 shadow">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <h5 class="card-title m-0">Management Team Settings</h5>
                                <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#management-s">
                                    <i class="bi bi-pencil-square"></i> Add/Edit
                                </button>
                            </div>
                            <div class="mb-4">
                                <h6 class="card-subtitle mb-1 fw-bold">CEO name</h6>
                                <p class="card-text" id="ceo-name"><?php echo "$ceo_name";?></p>
                            </div>
                            
        
                        <!-- Management team modal -->
                        <div class="modal fade" id="management-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                            <form id="management_s_form">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Management Team Settings</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label for="ceo-name-input" class="form-label">CEO Name</label>
                                                <input type="text" id="ceo-name-input" class="form-control shadow-none" name = "ceo_name">
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" class="btn custom-bg text-white shadow-none">Submit</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
            </div>


        </div>
    </div>

    
    
</body>
</html>

