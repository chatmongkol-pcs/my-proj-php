<?php
@session_start();
$_SESSION['mode'] = "view";

include '../db/connectDB.php';

if(isset($_GET['id'])) {
    $goodsid = $_GET['id'];
    $sql = "SELECT g.goodsname,un.unitname,un.statusid,st.statusname  
                FROM tbgoods g 
                LEFT JOIN tbunit un ON g.unitid = un.unitid 
                LEFT JOIN tbstatus st ON g.statusid = st.statusid
                WHERE g.goodsid = '$goodsid'";
    $query = $conn->query($sql);
    $rs = $query->fetch_assoc();
    $goodsname = $rs['goodsname'];
    $unitname = $rs['unitname'];
    $statusid = $rs['statusid'];
    $statusname = $rs['statusname'];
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
                <h1>เพิ่มข้อมูล</h1>
                
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">รหัสสินค้า</span>
                                <input type="text" class="form-control" placeholder="" name="goodsid" id="goodsid" value="<?php echo $goodsid; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">ชื่อสินค้า</span>
                                <input type="text" class="form-control" placeholder="" name="goodsname" id="goodsname" value="<?php echo $goodsname; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">หน่วยนับ</span>
                                <input type="text" class="form-control" placeholder="" name="unitname" id="unitname" value="<?php echo $unitname; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">สถานะ</span>
                                <input type="text" class="form-control" placeholder="" name="statusname" id="statusname" value="<?php echo $statusname; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-4 offset-4">

                            
                            <a href="managegoods.php" class="btn btn-secondary">ย้อนกลับ</a>

                        </div>
                    </div>

            </div>
        </div>
    </div>
    <?php include '../center/linkjs.php'; ?>

</body>

</html>