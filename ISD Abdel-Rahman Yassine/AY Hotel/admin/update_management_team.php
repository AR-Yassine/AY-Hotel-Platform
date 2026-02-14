<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ceoName = $_POST['ceo-name'];

   
    require('db_config.php');

    $sql = "UPDATE `manegment_team` SET `ceo_name` = '$ceoName' WHERE 1";
    echo $sql;
    $result = mysqli_query($con, $sql);

    if ($result) {
        echo 'Success';
    } else {
        echo 'Error updating CEO name';
    }
}
?>