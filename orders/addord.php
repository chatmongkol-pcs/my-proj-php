<?php
@session_start();
$_SESSION['mode'] = "add";



if (isset($_SESSION['supplierid']) && $_SESSION['supplierid'] != "") {
    $supplierid = $_SESSION['supplierid'];
} else {
    $supplierid = "";
}
if (isset($_SESSION['orddate']) && $_SESSION['orddate'] != "") {
    $orddate = $_SESSION['orddate'];
} else {
    $orddate = new DateTime(date('Y-m-d'));
    $orddate = date_format($orddate,'d-m-Y');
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
                <h1 class="text-center mt-5">เพิ่มใบสั่งซื้อ</h1>
                <form action="saveorders.php" method="post">
                    <div class="row">
                        <div class="col-3 offset-9">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">เลขที่</span>
                                <input type="text" class="form-control" placeholder="" name="ordid" id="ordid" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">ผู้ขาย</span>
                                <select name="supplierid" id="supplierid" class="form-control" required></select>
                            </div>
                        </div>
                        <div class="col-3 offset-5">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">วันที่</span>
                                <input type="text" class="form-control" placeholder="" name="orddate" id="orddate" value="<?php echo $orddate; ?>" required readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="d-grid justify-content-md-end">
                            <a href="additem.php" class="btn btn-primary">เพิ่มรายการ</a>
                        </div>
                    </div>
                    <div class="row">
                        <table class="table">
                            <thead>
                                <th width="10%">#</th>
                                <th width="10%">รหัสสินค้า</th>
                                <th width="30%">ชื่อสินค้า</th>
                                <th width="10%">หน่วย</th>
                                <th width="10%">ราคาซื้อ</th>
                                <th width="10%">จำนวน</th>
                                <th width="10%">เป็นเงิน</th>
                                <th width="10%">ลบ</th>
                            </thead>
                            <tbody>
                                <?php
                                $item = 0;
                                $granditem = $grandtotal = 0;
                                if (isset($_SESSION['ordgoodsid']) && count($_SESSION['ordgoodsid']) > 0) {
                                    for ($i = 0; $i < count($_SESSION['ordgoodsid']); $i++) {
                                        if ($_SESSION['ordgoodsid'][$i] != "") {
                                            $goodsid = $_SESSION['ordgoodsid'][$i];
                                            $goodsname = $_SESSION['ordgoodsname'][$i];
                                            $unitname = $_SESSION['ordunitname'][$i];
                                            $cost = $_SESSION['ordcost'][$i];
                                            $goodsqty = $_SESSION['ordgoodsqty'][$i];
                                            $total = $cost * $goodsqty;
                                            $item++;
                                            $granditem += $goodsqty;
                                            $grandtotal += $total;
                                ?>
                                            <tr>
                                                <td><?php echo $item; ?></td>
                                                <td><?php echo $goodsid; ?></td>
                                                <td><?php echo $goodsname; ?></td>
                                                <td><?php echo $unitname; ?></td>
                                                <td class="text-center"><input style="text-align: right;" goodsid="<?php echo $goodsid; ?>" class="form-control cost" type="number" name="cost[]" id="cost<?php echo $i; ?>" key="<?php echo $i; ?>" min="1" step=".01" value="<?php echo number_format($cost, 2); ?>"></td>
                                                <td class="text-center"><input style="text-align: right;" goodsid="<?php echo $goodsid; ?>" type="number" class="form-control goodsqty" name="goodsqty[]" id="goodsqty<?php echo $i; ?>" key="<?php echo $i; ?>" min="1" value="<?php echo number_format($goodsqty, 0); ?>"></td>
                                                <td class="text-end"><span id="total<?php echo $i; ?>"><?php echo number_format($total, 2); ?></span></td>
                                                <td><a href="removeitem.php?id=<?php echo $goodsid; ?>" class="text-danger"><i class="fa-solid fa-trash"></i></a></td>
                                            </tr>
                                <?php

                                        }
                                    }
                                }
                                ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="5"><?php echo "รวม " . $item . " รายการ"; ?></td>
                                    <td class="text-end"><span id="granditem"><?php echo number_format($granditem, 0); ?></span></td>
                                    <td class="text-end"><span id="grandtotal"><?php echo number_format($grandtotal, 2); ?></span></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                    <div class="row mt-1">
                        <div class="col-4 offset-4">

                            <input type="submit" value="บันทึกข้อมูล" class="btn btn-primary">
                            <a href="manageorders.php" class="btn btn-secondary">ย้อนกลับ</a>

                        </div>
                    </div>




                </form>

            </div>
        </div>
    </div>
    <?php include '../center/linkjs.php'; ?>
    <script>
        $(document).ready(function() {
            $("#orddate").datepicker({
                dateFormat: 'dd-mm-yy',
                changeMonth: true,
                changeYear: true
            });
            $.ajax({
                url: 'getsupplier.php',
                method: 'post',
                data: '',
                success: function(result) {
                    $("#supplierid").html(result)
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
            $(".cost").change(function() {
                var key = $(this).attr("key");
                // console.log(key)
                var cost = $("#cost" + key).val();
                var goodsqty = $("#goodsqty" + key).val();
                // console.log("key : " + key + " cost : " + cost + " qty : " + goodsqty);
                var total = parseFloat(cost) * parseFloat(goodsqty);
                $("#total" + key).text(total);
                var goodsid = $(this).attr("goodsid");
                $.ajax({
                    url: 'updatecost.php',
                    method: 'post',
                    data: ({
                        goodsid: goodsid,
                        cost: cost
                    }),
                    success: function(result) {
                        var obj = $.parseJSON(result)
                        var granditem = parseInt(obj.granditem)
                        var grandtotal = parseFloat(obj.grandtotal)
                        // console.log(grandtotal)
                        grandtotal = grandtotal.toLocaleString(undefined, {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })
                        $("#grandtotal").text(grandtotal)
                    }
                });
            });
            $(".goodsqty").change(function() {
                var key = $(this).attr("key");
                // console.log(key)
                var cost = $("#cost" + key).val();
                var goodsqty = $("#goodsqty" + key).val();
                // console.log("key : " + key + " cost : " + cost + " qty : " + goodsqty);
                var total = parseFloat(cost) * parseFloat(goodsqty);
                $("#total" + key).text(total);
                var goodsid = $(this).attr("goodsid");
                // granditem += goodsqty;
                $.ajax({
                    url: 'updateqty.php',
                    method: 'post',
                    data: ({
                        goodsid: goodsid,
                        goodsqty: goodsqty
                    }),
                    success: function(result) {
                        var obj = $.parseJSON(result)
                        var granditem = parseInt(obj.granditem)
                        var grandtotal = parseFloat(obj.grandtotal)
                        // console.log(grandtotal)
                        grandtotal = grandtotal.toLocaleString(undefined, {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        })
                        $("#granditem").text(granditem)
                        $("#grandtotal").text(grandtotal)
                    }
                });
            });
            $("#supplierid").change(function() {
                var supplierid = $("#supplierid").val()
                $.ajax({
                    url: 'changesupplierid.php',
                    method: 'post',
                    data: ({
                        supplierid: supplierid
                    }),
                    success: function() {}
                });
            });
            var supplierid = "<?php echo $supplierid; ?>"
            $.ajax({
                url: 'getsupplier.php',
                method: 'post',
                data: ({
                    supplierid: supplierid
                }),
                success: function(result) {
                    // console.log(result)
                    $("#supplierid").html(result)
                }
            });
            $("#orddate").change(function() {
                let orddate = $("#orddate").val()
                $.ajax({
                    url: 'changeorddate.php',
                    method: 'post',
                    data: ({
                        orddate: orddate
                    }),
                    success: function() {}
                });
            });
        });
    </script>
</body>

</html>