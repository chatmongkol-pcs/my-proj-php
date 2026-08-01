<?php
@session_start();
$_SESSION['mode'] = "add";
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
                <form action="saveord.php" method="post">
                    <div class="row">
                        <div class="col-3 offset-9">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">เลขที่ใบสั่งซื้อ</span>
                                <input type="text" class="form-control" placeholder="" name="ordid" id="ordid" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">ผู้ขาย</span>
                                <select name="unitid" id="unitid" class="form-control" required></select>
                            </div>
                        </div>
                        <div class="col-3 offset-5">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">วันที่</span>
                                <input type="date" class="form-control" placeholder="" name="orddate" id="orddate">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-2 float-right">
                        <div class="d-grid justify-content-md-end">
                            <a href="additem.php" class="form-control btn btn-primary">เพิ่มรายการ</a>
                        </div>
                    </div>
                    <div>
                        <table class="table">
                            <thead class="table-primary">
                                <th>#</th>
                                <th>รหัสสินค้า</th>
                                <th>ชื่อสินค้า</th>
                                <th>หน่วย</th>
                                <th>ราคาทุน</th>
                                <th>จำนวน</th>
                                <th>เป็นเงิน</th>
                                <th>ลบ</th>
                            </thead>
                            <tbody>
                                <?php if (isset($_SESSION['buygoodsid']) && count($_SESSION['buygoodsid']) > 0) {
                                    $item = 0;
                                    for ($i = 0; $i < count($_SESSION['buygoodsid']); $i++) {
                                        if ($_SESSION['buygoodsid'] != "") {
                                            $item++;
                                            $goodsid = $_SESSION['buygoodsid'][$i];
                                            $goodsname = $_SESSION['buygoodsname'][$i];
                                            $unitname = $_SESSION['buyunitname'][$i];
                                            $cost = $_SESSION['buycost'][$i];
                                            $amount = $_SESSION['buyamount'][$i];
                                            $total = round($cost * $amount, 2);

                                ?>
                                            <tr>
                                                <td><?php echo $item; ?></td>
                                                <td><?php echo $goodsid; ?></td>
                                                <td><?php echo $goodsname; ?></td>
                                                <td><?php echo $unitname; ?></td>
                                                <td><?php echo number_format($cost, 2); ?></td>
                                                <td><?php echo $amount; ?></td>
                                                <td><?php echo number_format($total, 2); ?></td>
                                                <td><a href="removeitem.php?id=<?php echo $i; ?>"><i class="fa-solid fa-trash text-danger"></i></a></td>
                                            </tr>
                                    <?php
                                        }
                                    }
                                } else { ?>
                                    <tr>
                                        <td colspan="8" class="text-center">ไม่มีข้อมูล</td>
                                    </tr>
                                <?php
                                } ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">

                        </div>
                    </div>
                    <div class="row mt-1">
                        <div class="col-4">
                            <input type="submit" value="บันทึกข้อมูล" class="btn btn-primary">
                            <a href="manageord.php" class="btn btn-secondary">ย้อนกลับ</a>
                        </div>
                    </div>




                </form>

            </div>
        </div>
    </div>
    <?php include '../center/linkjs.php'; ?>
    <script>
        $(document).ready(function() {
            $.ajax({
                url: 'getunit.php',
                method: 'post',
                data: '',
                success: function(result) {
                    $("#unitid").html(result)
                }
            });
            $.ajax({
                url: 'getstatus.php',
                method: 'post',
                data: '',
                success: function(result) {
                    $("#statusid").html(result)
                }
            });
        });
    </script>
</body>

</html>