<?php
session_start();
$_SESSION['mode'] = "edit";
include '../db/connectDB.php';

$goodsid = $goodsname = $statusname = $unitname = ""; // Initialize variables

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = $_GET['id'];

    // Use prepared statements to avoid SQL injection
    $stmt = $conn->prepare("SELECT g.goodsid, g.goodsname, un.unitname, st.statusname, un.unitid, st.statusid
                             FROM tbgoods g
                             JOIN tbunit un ON g.unitid = un.unitid
                             JOIN tbstatus st ON g.statusid = st.statusid
                             WHERE g.goodsid = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $rs = $result->fetch_assoc();
        $goodsid = htmlspecialchars($rs['goodsid']);
        $goodsname = htmlspecialchars($rs['goodsname']);
        $unitname = htmlspecialchars($rs['unitname']);
        $statusname = htmlspecialchars($rs['statusname']);
        $unitid = htmlspecialchars($rs['unitid']);
        $statusid = htmlspecialchars($rs['statusid']);
    }
    $stmt->close();
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>editgoods</title>
    <?php include_once('../center/linkcss.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <?php include_once('../center/menu.php'); ?>
            <h1 class="text-center mt-5">แก้ไขข้อมูล</h1>
            <form action="savegoods.php" method="post">
                <div class="row">
                    <div class="col-4 offset-4">
                        <div class="input-group mt-3">
                            <span class="input-group-text" id="basic-addon1">รหัสสินค้า</span>
                            <input type="text" class="form-control" name="goodsid" id="goodsid" value="<?php echo $goodsid; ?>" readonly>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 offset-4">
                        <div class="input-group mt-3">
                            <span class="input-group-text" id="basic-addon1">ชื่อสินค้า</span>
                            <input type="text" class="form-control" name="goodsname" id="goodsname" value="<?php echo $goodsname; ?>">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-4 offset-4">
                        <div class="input-group mt-3">
                            <span class="input-group-text" id="basic-addon1">รหัสหน่วยนับ</span>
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
                <div class="row mt-3">
                    <div class="col-4 offset-4">
                        <input type="submit" value="บันทึก" class="btn btn-primary">
                        <a href="managegoods.php" class="btn btn-secondary">ย้อนกลับ</a>             
                    </div>
                </div>    
            </form>
        </div>
    </div>
</div>
<script>
    $(document).ready(function() {
        // Fetch status options
        $.ajax({
            url: 'getstatus.php',
            method: 'post',
            success: function(result) {
                $("#statusid").html(result);
                $("#statusid").val("<?php echo $statusid; ?>"); // Set the selected value
            }
        });

        // Fetch unit options
        $.ajax({
            url: 'getunit.php',
            method: 'post',
            success: function(result) {
                $("#unitid").html(result);
                $("#unitid").val("<?php echo $unitid; ?>"); // Set the selected value
            }
        });
    });
</script>
</body>
</html>
