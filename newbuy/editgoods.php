<?php
@session_start();
$_SESSION['mode'] = "edit";

include '../db/connectDB.php';

if(isset($_GET['id'])) {
    $goodsid = $_GET['id'];
    $sql = "SELECT goodsname,unitid,statusid 
                FROM tbgoods
                WHERE goodsid = '$goodsid'";
    $query = $conn->query($sql);
    $rs = $query->fetch_assoc();
    $goodsname = $rs['goodsname'];
    $unitid = $rs['unitid'];
    $statusid = $rs['statusid'];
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
                <h1 class="text-center mt-5">เพิ่มข้อมูล</h1>
                <form action="savegoods.php" method="post">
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
                                <input type="text" class="form-control" placeholder="" name="goodsname" id="goodsname" value="<?php echo $goodsname; ?>">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">หน่วยนับ</span>
                                <select name="unitid" id="unitid" class="form-control" required></select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">สถานะ</span>
                                <select name="statusid" id="statusid" class="form-control" required></select>
                            </div>
                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-4 offset-4">

                            <input type="submit" value="บันทึกข้อมูล" class="btn btn-primary">
                            <a href="managegoods.php" class="btn btn-secondary">ย้อนกลับ</a>

                        </div>
                    </div>




                </form>

            </div>
        </div>
    </div>
    <?php include '../center/linkjs.php'; ?>
    <script>
        $(document).ready(function() {
            var unitid = "<?php echo $unitid; ?>"
            $.ajax({
                url: 'getunit.php',
                method: 'post',
                data: ({unitid: unitid}),
                success: function(result) {
                    $("#unitid").html(result)
                }
            });
            var statusid = "<?php echo $statusid; ?>"
            $.ajax({
                url: 'getstatus.php',
                method: 'post',
                data: ({statusid: statusid}),
                success: function(result) {
                    $("#statusid").html(result)
                }
            });
        });
    </script>
</body>

</html>