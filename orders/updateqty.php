<?php 
@session_start();

$goodsid = $_POST['goodsid'];
$goodsqty = $_POST['goodsqty'];

// echo '<pre>',print_r($_POST),'</pre>'; exit();

$granditem = $grandtotal = $totalitem = 0;
for($i=0; $i < count($_SESSION['ordgoodsid']); $i++) {
    if($_SESSION['ordgoodsid'][$i] != "") {
        if($_SESSION['ordgoodsid'][$i] == $goodsid) {
            $_SESSION['ordgoodsqty'][$i] = $goodsqty;
        }
        $granditem += $_SESSION['ordgoodsqty'][$i];
        $total = $_SESSION['ordcost'][$i] * $_SESSION['ordgoodsqty'][$i];
        $grandtotal += $total;
        // echo  $_SESSION['ordcost'][$i]." $cost $grandtotal <br>";
    }
}
$result = array(
    'granditem'=>$granditem,
    'grandtotal'=>$grandtotal
);
// echo $grandtotal;
echo json_encode($result);
?>