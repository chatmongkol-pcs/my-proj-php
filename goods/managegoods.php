<?php
@session_start();
include '../db/connectDB.php';
$sql = "SELECT g.goodsid , g.goodsname, un.unitname ,st.statusname
            FROM tbgoods g
            LEFT JOIN tbunit un ON g.unitid = un.unitid
            LEFT JOIN tbstatus st ON g.statusid = st.statusid
            WHERE st.statusid = '10'
            ORDER BY g.goodsid*1 DESC";
$query = $conn->query($sql);
// echo $sql; exit;  
$goodsidList=$goodsnameList=$unitnameList=$statusnameList=array();
if($query->num_rows > 0) {
    while ($rs = $query ->fetch_assoc()) {
        array_push($goodsidList,$rs['goodsid']);
        array_push($goodsnameList,$rs['goodsname']);
        array_push($unitnameList,$rs['unitname']);
        array_push($statusnameList,$rs['statusname']);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>goods</title>
    
     <?php include ('../center/linkcss.php'); ?>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <?php include ('../center/menu.php'); ?>
                    <h1 class = "text-center mt-5">จัดการสินค้า</h1>
                <div class="d-grid justify-content-md-end">
                <a href="addgoods.php"class ="btn btn-primary">เพิ่มข้อมูล</a>
                </div>
                    <table class = "table table-striped"    >
                        <thead class = "bg-primary text-white" >
                            <th>#</th>
                            <th>รหัสสินค้า</th>
                            <th>ชื่อสินค้า</th>
                            <th>หน่วยนับ</th>
                            <th>สถานะ</th>
                            <th>แก้ไข</th>
                            <th>แสดง</th>
                            <th>ลบ</th>
                        </thead>
                        <tbody>
                            <?php
                            if(count($goodsidList) > 0) {
                                for($i=0; $i < count($goodsidList); $i++) {
                                    $item=$i+1;
                                    $goodsid = $goodsidList[$i];
                                    $goodsname = $goodsnameList[$i];
                                    $unitname = $unitnameList[$i];
                                    $statusname = $statusnameList[$i];


                                    ?>
                                    <tr>
                                        <td><?php echo $item; ?></td>
                                        <td><?php echo $goodsid; ?></td>
                                        <td><?php echo $goodsname; ?></td>
                                        <td><?php echo $unitname; ?></td>
                                        <td><?php echo $statusname; ?></td>
                                        <td><a class="btn btn-success" href="editgoods.php?id=<?php echo $goodsid; ?>"><i class="fa-solid fa-pen-to-square"></i></a></td>
                                        <td><a class="btn btn-info" href="viewgoods.php?id=<?php echo $goodsid; ?>"><i class="fa-solid fa-eye"></i></a></td>
                                        <td>
                                            <a  class="btn btn-danger" href="cancelgoods.php? id=<?php echo $goodsid;?>">
                                            <i class="fa-solid fa-trash-can"></i>
                                            </a>
                                            
                                        </td>
                                        
                                    </tr>

                                <?php }
                                
                            } else {
                                ?>
                                <tr>
                                    <td colspan="3" class ="text-center" >ไม่มีข้อมูล</td>
                                </tr>
                                <?php
                            }
                            ?>
                        </tbody>
                    </table>
            </div>

        </div>
    
    </div>
    
    
    <?php include ('../center/linkjs.php'); ?>    
</body>
</html>