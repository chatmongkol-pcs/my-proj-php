<?php 
    
    @session_start();
    include '../db/connectDB.php';
    $id = $_GET['id'];
    $sql = "UPDATE tbgoods
               SET statusid = '90'
               WHERE goodsid = '$id' ";

    if($conn->query($sql)){
        header("refresh:0,url=managegoods.php");
    }else{
    echo 'error';
    }
?>