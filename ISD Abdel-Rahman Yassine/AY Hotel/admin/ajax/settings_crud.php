<?php 
require('../db_config.php');
require('../essentials.php');
adminLogin();

function update($sql,$values,$datatypes){
    $con =$GLOBALS['con'];
    if($stmt = mysqli_prepare($con,$sql)){
        mysqli_stmt_bind_param($stmt,$datatypes, ...$values);
        if(mysqli_stmt_execute($stmt));
        $res = mysqli_stmt_get_result($stmt);
        mysqli_stmt_close($stmt);
        return $res;
    
    }
    else{
        mysqli_stmt_close($stmt);
        die("Query cannot be excuted");
    }
}




if(isset($_POST['get_general'])){
    $q = "SELECT * FROM 'settings' WHERE 'sr_no' =?";
    $value = [1];
    $res = select($q,$values,"i");
    $data = mysqli_fetch_assoc($res);
    $json_data = json_encode($data);

    echo $json_data;
}

if (isset($_POST['upd_shutdown'])){
    $frm_data = ($_POST['upd_shutdown'] ==0) ? 1 : 0;

    $q = "UPDATE 'settings' SET 'shutdown' =? WHERE 'sr_no' =?";
    $values =[$frm_data,1];
    $res = update($q,$values,'ii');
    echo $res;

}

if(isset($_POST['get_contacts'])){
    $q = "SELECT * FROM 'contact_details' WHERE 'sr_no' =?";
    $value = [1];
    $res = select($q,$values,"i");
    $data = mysqli_fetch_assoc($res);
    $json_data = json_encode($data);

    echo $json_data;
}
?>