<?php 
    
    @session_start();
    include '../db/connectDB.php';
    $id = $_GET['id'];
    $sql = "UPDATE tbunit
               SET statusid = '90'
               WHERE unitid = '$id' ";

    if($conn->query($sql)){
        header("refresh:0,url=manageunit.php");
    }else{
    echo 'error';
    }
?>