<?php 
    
    @session_start();
    include '../db/connectDB.php';
    $id = $_GET['id'];
    $sql = "UPDATE tbuser
               SET statusid = '90'
               WHERE userid = '$id' ";

    if($conn->query($sql)){
        header("refresh:0,url=manageuser.php");
    }else{
    echo 'error';
    }
?>