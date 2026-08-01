<?php
@session_start();
include '../db/connectDB.php';

// echo '<pre>',print_r($_POST),'<pre>'; exit();

if(isset($_POST['selecteditem'])){
    $found = -1;
    $selecteditem = $_POST['selecteditem'];
    for($i=0; $i < count($selecteditem); $i++){
        $goodsid = $selecteditem[$i];
        if(isset($_SESSION['ordgoodsid'])) {
         for($j=0; $j < count($_SESSION['ordgoodsid']); $j++){
            if($goodsid == $_SESSION['ordgoodsid'][$j]) {
                $_SESSION['ordgoodsqty'][$j]++;
                $found = $j;
                break;
            }
        }
        if($found < 0){
            $sql = "SELECT g.goodsname,un.unitname,g.cost
                        FROM tbgoods g 
                        LEFT JOIN tbunit un ON g.unitid = un.unitid
                        WHERE g.goodsid = '$goodsid'";
            $query = $conn->query($sql);
            $rs = $query->fetch_assoc();
            if(isset($_SESSION['ordgoodsid'])) {
                $last = count($_SESSION['ordgoodsid']);
            }else{
                $last = 0;
            }
            $_SESSION['ordgoodsid'][$last] = $goodsid;
            $_SESSION['ordgoodsname'][$last] = $rs['goodsname'];
            $_SESSION['ordunitname'][$last] = $rs['unitname'];
            $_SESSION['ordcost'][$last] = $rs['cost'];
            $_SESSION['ordgoodsqty'][$last] = 1;
        }
        }else{
            $sql = "SELECT g.goodsname,un.unitname,g.cost
                    FROM tbgoods g 
                    LEFT JOIN tbunit un ON g.unitid = un.unitid
                    WHERE g.goodsid = '$goodsid'";
            $query = $conn->query($sql);
            $rs = $query->fetch_assoc();
            $last = 0;
            $_SESSION['ordgoodsid'][$last] = $goodsid;
            $_SESSION['ordgoodsname'][$last] = $rs['goodsname'];
            $_SESSION['ordunitname'][$last] = $rs['unitname'];
            $_SESSION['ordcost'][$last] = $rs['cost'];
            $_SESSION['ordgoodsqty'][$last] = 1;
        }
     
    }

}
header("refresh:0, url=addord.php");
?>