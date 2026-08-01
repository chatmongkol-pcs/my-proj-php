<?php
@session_start();
include '../db/connectDB.php';
$sql = "SELECT o.ordid,o.orddate,st.statusname  
            FROM tbnbheader o 
            LEFT JOIN tbstatus st ON o.statusid = st.statusid  
            ORDER BY o.ordid*1 DESC";
$query = $conn->query($sql);
// echo $sql; exit();
$ordidList=$orddateList=$statusnameList=array();
if($query->num_rows > 0) {
    while ($rs = $query->fetch_assoc()) {
        array_push($ordidList,$rs['ordid']);
        array_push($orddateList,$rs['orddate']);
        array_push($statusnameList,$rs['statusname']);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <?php include '../center/linkcss.php'; ?>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <?php include '../center/menu.php'; ?>
                <h1 class="text-center mt-5">จัดการใบสั่งซื้อ</h1>
                <div class="d-grid justify-content-md-end">
                    <a href="addord.php" class="btn btn-primary">เพิ่มข้อมูล</a>
                </div>
                <table class="table table-striped">
                    <thead class="table-primary">
                        <th>#</th>
                        <th>รหัสใบสั่งซื้อ</th>
                        <th>ชื่อใบสั่งซื้อ</th>
                        <th>สถานะ</th>
                        <th>แก้ไข</th>
                        <th>เรียกดู</th>
                    </thead>
                    <tbody>
                        <?php
                        if(count($ordidList) > 0) {
                            for($i=0; $i < count($ordidList); $i++) {
                                $item=$i+1;
                                $ordid = $ordidList[$i];
                                $orddate = $orddateList[$i];
                                $statusname = $statusnameList[$i];
                                ?>
                                <tr>
                                    <td><?php echo $item; ?></td>
                                    <td><?php echo $ordid; ?></td>
                                    <td><?php echo $orddate; ?></td>
                                    <td><?php echo $statusname; ?></td>
                                    <td><a class="btn btn-success" href="editord.php?id=<?php echo $ordid; ?>"><i class="fa-solid fa-pen-to-square"></i></a></td>
                                    <td><a class="btn btn-info" href="vieword.php?id=<?php echo $ordid; ?>"><i class="fa-regular fa-eye"></i></a></td>
                                    
                                </tr>
                                
                            <?php }
                        } else {
                            ?>
                            <tr>
                                <td colspan="7" class="text-center">ไม่มีข้อมูล</td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>    
    <?php include '../center/linkjs.php'; ?>
</body>
</html>