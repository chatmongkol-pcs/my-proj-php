<?php 

    @session_start();
    $mode = $_SESSION['mode'];

    include_once('../db/connectDB.php');

    // echo '<pre>',print_r($_POST),'</pre>';  



    // mode add

    if($mode == "add"){

        $statusid = $_POST['statusid'];
        $statusname = $_POST['statusname'];
    
    
        $sql = "INSERT INTO tbstatus(statusid,statusname)
        VALUE('$statusid','$statusname')";
    
        $query = $conn->query($sql);
        header("refresh:0,url=managestatus.php");

    //  mode edit
    }
    
    if($mode == "edit"){

        $statusid = $_POST['statusid'];
        $statusname = $_POST['statusname'];
    
    
        $sql = "UPDATE tbstatus SET
                   statusname = '$statusname'
                   WHERE statusid = '$statusid'";
    
        $query = $conn->query($sql);
         header("refresh:0,url=managestatus.php");
    }


?>