<?php
@session_start();
if(isset($_SESSION['userid'])) {
    if($_SESSION['userid'] == "") {
        $userid = "not login";
    }
} else{
    $userid = "not login";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>document</title>
    <?php include '../center/linkcss.php'; ?>
</head>
<body>
<div class="container-fluid">
        <div class="row">
            <form action="checklogin.php" method="post">
                 <div class="col-4 offset-4 mt-5">
                    <div class="card"> 
                        <div class="card-header text-center">
                            Login
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-12 ">
                                    <div class="input-group mt-3">
                                        <span class="input-group-text" id="basic-addon1">@</span>
                                        <input type="text" class="form-control" placeholder="ชื่อผู้ใช้" name="userid" id="userid" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12 ">
                                    <div class="input-group mt-3">
                                        <span class="input-group-text" id="basic-addon1">@</span>
                                        <input type="text" class="form-control" placeholder="รหัสผ่าน" name="userpass" id="userpass" required>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center mt-2">
                               
                                            <input type="submit" value="Login" class="btn btn-success">
                                            &nbsp;
                                            <a href="../index.php" class="btn btn-primary">ย้อนกลับ</a>
                            </div>
                        </div>
                    </div>
                </div> 
                
     

            </form>

        </div>
    </div>
    <?php include '../center/linkjs.php'; ?>
</body>
</html>