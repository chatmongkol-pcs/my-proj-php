<?php
@session_start();
include '../db/connectDB.php';
if(isset($_POST['unitid'])) {
  $unitid = $_POST['unitid'];
}
$sql = "SELECT unitid,unitname 
            FROM tbunit 
            WHERE statusid IN ('10','90')";
$query = $conn->query($sql);
// echo $sql; exit();
$opt = '<option value="">--- เลือกหน่วยนับ ---</option>';

if($query->num_rows > 0) {
    while ($rs = $query->fetch_assoc()) {
      if($unitid == $rs['unitid']) {
        $selected = " selected ";
      } else {
        $selected = "";
      }
      $opt .= '<option value="'.$rs['unitid'].'" '.$selected.'>'.$rs['unitname'].'</option>';  
    }
}
echo $opt;
?>