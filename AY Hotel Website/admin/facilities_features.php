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
    <title>Admin Panel - Features and Facilities</title>
    <?php 
    require('links.php');
     require('header.php');
     ?>
    
    <head>

     
    <script src="settings.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
    
    


</head>
<body class="bg-white">
<div class="container-fluid" id="main-content">
    <div class="row">
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">Feature & Facilities</h3>

            <!-- Features Section -->
             <div class="card border-0 shadow mb-4">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <h5 class="card-title m-0">Features</h5>
                        <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#feature-s">
                            <i class="bi bi-plus-square"></i> Add
                        </button>
                    </div>
                    <div class="table-responsive-md" style="height: 300px; overflow-y: scroll;">
                        <table class="table table-hover border">
                            <thead class="sticky-top">
                                <tr class="bg-dark text-light">
                                    <th scope="col">#</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody id="features-data">
                                <!-- Data will be appended here by JavaScript -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="feature-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <form id="feature_s_form">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Add Feature</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label">Name</label>
                                    <input type="text" name="feature_name" id="feature_name_inp" class="form-control">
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



            <!-- Facilities Section -->

                <div class="card border-0 shadow mb-4">
                    <div class="card-body">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <h5 class="card-title m-0">Facilities</h5>
                            <button type="button" class="btn btn-dark shadow-none btn-sm" data-bs-toggle="modal" data-bs-target="#facilities-s">
                                <i class="bi bi-plus-square"></i> Add
                            </button>
                        </div>
                        <div class="table-responsive-md" style="height: 300px; overflow-y: scroll;">
                            <table class="table table-hover border">
                                <thead class="sticky-top">
                                    <tr class="bg-dark text-light">
                                        <th scope="col">#</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Action</th>
                                    </tr>
                                </thead>
                                <tbody id="facilites-data">
                                    <!-- Data will be appended here by JavaScript -->
                                </tbody>
                            </table>
                        </div>

                        <div class="modal fade" id="facilities-s" data-bs-backdrop="static" data-bs-keyboard="true" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                            <div class="modal-dialog">
                                <form id="facilities_s_form">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Add Facilities</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Name</label>
                                                <input type="text" name="feature_name" id="facility_name_inp" class="form-control">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<script src="features_facilities.js"></script>

</body>
</html>
           
    
