<?php
    @session_start();
    $mode = $_SESSION['mode'];
    include_once('../db/connectDB.php');

    // echo '<pre>' ,print_r($_POST),'</pre>'; 
        
        if($mode == "add") {
            $sqlLastid = "SELECT goodsid 
                            FROM tbgoods
                            ORDER BY goodsid*1 DESC LIMIT 1";
            $queryLastid = $conn->query($sqlLastid);
            if($queryLastid->num_rows > 0) {
                $rsLastid = $queryLastid->fetch_assoc();
                $goodsid = $rsLastid['goodsid'] + 1;
            } else {
                $goodsid = 1;
            }

        $goodsname = $_POST['goodsname'];
        $unitid = $_POST['unitid'];
        $statusid = $_POST['statusid'];
    
        $sql = "INSERT INTO tbgoods(goodsid,goodsname,unitid,statusid)
        VALUES ('$goodsid','$goodsname','$unitid','$statusid')";
    
        $query = $conn->query($sql);
        header("refresh:0, url=managegoods.php");
    }
    if($mode == "edit") {
        $unitid = $_POST['unitid'];
        $unitname = $_POST['unitname'];
        $statusid = $_POST['statusid']; 
        $stmt = $conn->prepare("UPDATE tbunit 
                                SET unitname = ?, 
                                    statusid = ? 
                                WHERE unitid = ?");
        $stmt->bind_param("ssi", $unitname, $statusid, $unitid);
    
        if ($stmt->execute()) {
            header("Location: manageunit.php");
            exit();
        } else {
            echo "Error: " . $stmt->error;
        }
        $conn->close();
      }
    ?>