<?php 
require('../db_config.php');
require('../essentials.php');
adminLogin();

if(isset($_POST['add_room'])){

    $features = filteration(json_decode($_POST['features']));
    $facilites = filteration(json_decode($_POST['facilities']));
    $frm_data = filteration($_POST);


    $frm_data = filteration($_POST);
    $flag = 0;

    $q1 ="INSERT INTO `rooms`(`id`, `name`, `area`, `price`, `quantity`, `adult`, `children`, `description`, `status`)  VALUES (?,?,?,?,?,?,?)";
    $values =[$frm_data['name'],$frm_data['area'],$frm_data['price'],$frm_data['quantity'],$frm_data['adult'],$frm_data['children'],$frm_data['description'],$frm_data['status']];

    if(insert($q1,$values,'siiiiis')){
        $flag =1;
    }

    $room_id = mysqli_insert_id($con);
    $q2 = "INSERT INTO `room_facilities`(`room_id`, `facilities_id`) VALUES (?,?)";

    if($stmt = mysqli_prepare($con,$q2)){
        foreach($facilites as $f){
            mysqli_stmt_bind_param($stmt,'ii',$room_id,$f);
            mysqli_stmt_execute($stmt); 
        }
        mysqli_stmt_close($stmt);

    }
    else{
        $flag = 0;
        die('Query cannot be prepared - insert');

    }

    $q1 ="INSERT INTO `rooms`(`id`, `name`, `area`, `price`, `quantity`, `adult`, `children`, `description`, `status`)  VALUES (?,?,?,?,?,?,?)";
    $values =[$frm_data['name'],$frm_data['area'],$frm_data['price'],$frm_data['quantity'],$frm_data['adult'],$frm_data['children'],$frm_data['description'],$frm_data['status']];

    if(insert($q1,$values,'siiiiis')){
        $flag =1;
    }

    $room_id = mysqli_insert_id($con);
    $q3 = "INSERT INTO `room_features`(`room_id`, `features_id`) VALUES (?,?)";

    if($stmt = mysqli_prepare($con,$q3)){
        foreach($features as $f){
            mysqli_stmt_bind_param($stmt,'ii',$room_id,$f);
            mysqli_stmt_execute($stmt); 
        }
        mysqli_stmt_close($stmt);

    }
    else{
        $flag = 0;
        die('Query cannot be prepared - insert');

    }
    
    if($flag){
        echo 1;

    }
    else{
        echo 0;
    }





  
}
?>