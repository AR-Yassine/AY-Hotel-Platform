<?php 
require('admin/essentials.php');

$hname = 'localhost';
$uname ='root';
$pass='';
$db = 'ay_hoteldb';

$con = mysqli_connect($hname,$uname,$pass,$db);

if(!$con){
    die("Cannot Connect to the Database".mysqli_connect_error());

}

if(isset($_POST['user_reg'])){

    //match password and confirm password

    if($data['password'] != $data['cpassword']){
        echo 'pass_missmatch';
        exit;
    }

    //check if user exist

    $u_exist = select("SELECT * FROM `user_login` WHERE `email` = ? AND `phonenum` = ? LIMIT 1" , 
    [$data['email'], $data['phonenum']] , "ss");

    if(mysqli_num_rows($u_exist )!= 0){

        $u_exist_fetch = mysqli_fetch_assoc($u_exist);
        echo ($u_exist_fetch['email'] == $data['email']) ? 'email_already' : 'phone_already';
        exit;
    }

    $enc_pass = password_hash($data['password'], PASSWORD_BCRYPT);

    $query = "INSERT INTO `user_login`(`name`, `email`, `address`, `phonenum`, `dob`,  `password`, `dateandtime`) VALUES (?,?,?,?,?,?,?)";

    $values = [$data['name'],$data['email'],$data['address'],$data['phonenum'],$data['dob'],$data['password'],$data['dateandtime'],$enc_pass];

    if(insert($query,$values,'sssssss')){
        echo 1;
    }
    else{
        echo 'ins_failed';
    } 

}


?>