<?php
@session_start();
$_SESSION['mode'] = "add";

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>adduser</title>
    <?php include ('../center/linkcss.php'); ?>
</head>
<body>
<div class="container-fluid">
        <div class="row">
            <div class class="col-12">
                <?php include '../center/menu.php'; ?>
                <h1 class="text-center mt-5">เพิ่มข้อมูล</h1>
                <form action="saveuser.php" method="post">

                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">@</span>
                                <input type="text" class="form-control" placeholder="รหัสผู้ใช้" name="userid" id="userid" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">@</span>
                                <input type="text" class="form-control" placeholder="ชื่อผู้ใช้" name="username" id="username">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">@</span>
                                <input type="text" class="form-control" placeholder="รหัสผ่านผู้ใช้" name="userpass" id="userpass" value="password1">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">ตำแหน่ง</span>
                                
                                <select name="positionid" id="positionid" class="form-control" required >
                                     <!-- <option value="">--เลือกสถานะ--</option>  -->
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-4 offset-4">
                            <div class="input-group mt-3">
                                <span class="input-group-text" id="basic-addon1">สถานะ</span>
                                
                                <select name="statusid" id="statusid" class="form-control" required >
                                     <!-- <option value="">--เลือกสถานะ--</option>  -->
                                </select>
                            </div>
                        </div>
                    </div>
                    
                        <div class="row">
                            <div class="col-4 offset-4">
                                <div class="input-group mt-3 btn btn-center">
                                    

                                        <input type="submit" value="บันทึกข้อมูล" class="btn btn-success">
                                        &nbsp;
                                        <a href="manageuser.php" class="btn btn-primary">ย้อนกลับ</a>
                                    
                                </div>
                            </div>
                        </div>
                    

                </form>
            </div>
        </div>
    </div>


    
        <?php include ('../center/linkjs.php'); ?>
        <script>
            $(document).ready(function() {
                $.ajax({
                    url:'getposition.php',
                    method: 'post',
                    date: '',
                    success: function(result) {
                        $("#positionid").html(result)
                    } 
                });
                $.ajax({
                    url:'getstatus.php',
                    method: 'post',
                    date: '',
                    success: function(result) {
                        $("#statusid").html(result)
                    } 
                });
            });
        </script>
</body>
</html>