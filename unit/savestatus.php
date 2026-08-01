<?php include_once('../db/linkdb.php');
$statusid=$_POST['statusid'];
$statusname=$_POST['statusname'];

$sql = "INSERT INTO tbstatus(statusid,statusname) VALUES ('$statusid,$statusname')" ;
$query = $conn->query($sql);

?>