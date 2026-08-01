<?php
@session_start();
$mode = $_SESSION['mode'];
$userid = $_SESSION['userid'];
include_once('../db/connectDB.php');

// echo '<pre>',print_r($_POST),'</pre>'; exit();

if ($mode == "add") {
    $sqlLastid = "SELECT ordid  
                        FROM tbordheader  
                        ORDER BY ordid*1 DESC LIMIT 1";
    $queryLastid = $conn->query($sqlLastid);
    if ($queryLastid->num_rows > 0) {
        $rsLastid = $queryLastid->fetch_assoc();
        $ordid = $rsLastid['ordid'] + 1;
    } else {
        $ordid = 1;
    }

    $supplierid = $_POST['supplierid'];
    $orddate = explode("-", $_POST['orddate']);

    // echo '<pre>',print_r($orddate),'</pre'; exit();
    $day = $orddate[0];
    $month = $orddate[1];
    $year = $orddate[2];
    
    $neworddate = date('Y-m-d', strtotime($year.'-'. $month.'-'. $day));
    // echo $neworddate; exit();

    $statusid = "20";
    $createddate = date('Y-m-d');

    for ($i = 0; $i < count($_SESSION['ordgoodsid']); $i++) {
        if ($_SESSION['ordgoodsid'][$i] != "") {
            $goodsid = $_SESSION['ordgoodsid'][$i];
            $cost = $_SESSION['ordcost'][$i];
            $goodsqty = $_SESSION['ordgoodsqty'][$i];

            $sqlD = "INSERT INTO tborddetail(ordid,goodsid,cost,goodsqty) 
                            VALUES('$ordid','$goodsid','$cost','$goodsqty')";

            $queryD = $conn->query($sqlD);
        }
    }
    $sqlH = "INSERT INTO tbordheader(ordid,orddate,supplierid,userid,createdby,statusid,createddate) 
                    VALUES('$ordid','$neworddate','$supplierid','$userid','$userid','$statusid','$createddate')";
    // echo $sqlH; exit();
    $queryH = $conn->query($sqlH);
    header("refresh:0,url=manageorders.php");
}
if ($mode == "edit") {
    $ordid = $_POST['ordid'];
    $goodsname = $_POST['goodsname'];
    $unitid = $_POST['unitid'];
    $statusid = $_POST['statusid'];

    $sql = "UPDATE tbgoods SET 
                    goodsname = '$goodsname',
                    unitid = '$unitid',
                    statusid = '$statusid' 
                    WHERE ordid = '$ordid'";

    $query = $conn->query($sql);
    header("refresh:0,url=manageorders.php");
}
if ($mode == "approve") {
    $ordid = $_POST['ordid'];
    $approveid = $_POST['approveid'];

    $sql = "UPDATE tbordheader SET 
                    statusid = '$approveid' 
                    WHERE ordid = '$ordid'";
    // echo $sql; exit();
    $query = $conn->query($sql);

    if ($approveid == "22") {
        $sql = "SELECT od.goodsid,od.cost,od.goodsqty 
            FROM tborddetail od 
            WHERE od.ordid = '$ordid'";
        // echo $sql; exit();
        $query = $conn->query($sql);
        while ($rs = $query->fetch_assoc()) {
            $goodsid = $rs['goodsid'];
            $cost = $rs['cost'];
            $goodsqty = $rs['goodsqty'];
            $sqlD = "UPDATE tbgoods SET 
                        cost = '$cost',
                        balance = balance + '$goodsqty' 
                    WHERE goodsid = '$goodsid'";
            $queryD = $conn->query($sqlD);
        }
    }
    header("refresh:0,url=manageorders.php");

    if ($approveid == "21") {
        $sql = "SELECT od.goodsid,od.cost,od.goodsqty 
            FROM tborddetail od 
            WHERE od.ordid = '$ordid'";
        // echo $sql; exit();
        $query = $conn->query($sql);
        while ($rs = $query->fetch_assoc()) {
            $goodsid = $rs['goodsid'];
            $cost = $rs['cost'];
            $goodsqty = $rs['goodsqty'];
            $sqlD = "UPDATE tbgoods SET 
                        cost = '$cost',
                        balance = balance + '$goodsqty' 
                    WHERE goodsid = '$goodsid'";
            $queryD = $conn->query($sqlD);
        }
    }
    header("refresh:0,url=manageorders.php");
}
