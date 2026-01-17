<?php
    include_once('include/config.php');
    $sql="SELECT * FROM `master_admin` WHERE 1";
    $query=mysqli_query($conn,$sql);
    // if($query){
    //     echo "Deleted";
    // }else{
    //     echo "Not Deleted";
    // }
    while($row=mysqli_fetch_assoc($query)){
        print_r($row);
    }
?>