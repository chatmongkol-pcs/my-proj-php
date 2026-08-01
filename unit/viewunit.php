<?php
    @session_start();
    $_SESSION['mode'] = "view";

    include '../db/connectDB.php';
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sql = "SELECT unitid,unitname
                    FROM tbunit
                    WHERE unitid = '$id'";
        // echo $sql; exit ();

        $query = $conn->query($sql);
        if($query->num_rows > 0){
            $rs = $query->fetch_assoc();
            $unitname = $rs['unitname'];
        }            
    }


?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>unit</title>
    <?php include '../center/linkcss.php'; ?>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <div class class="col-12">
                <?php include '../center/menu.php'; ?>
            </div>
        </div>
    </div>
    <h1 class="text-center">แสดงข้อมูล</h1>

        <div class="text-center">
            <label for="unitid" >รหัสสถานะ</label>
            <input type="text" name="unitid" id="unitid" value="<?php echo $id?>" readonly>
    
            <label for="unitname" >ชื่อสถานะ</label>
            <input type="text" name="unitname" id="unitname" value="<?php echo $unitname?>" readonly>
    
            
            <a href="manageunit.php" class="btn btn-primary">ย้อนกลับ</a>

        </div>
    



   
    <?php include '../center/linkjs.php';?>
</body>

</html>