<?php
@session_start();
?>

<nav class="navbar navbar-expand-lg text-bg-dark " data-bs-theme="dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Porlaroid</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNavDropdown">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="../index.php">Home</a>
        </li>
        <?php if($_SESSION['positionid']  != "4") { ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            ซื้อ
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../supplier/managesupplier.php">จัดการผู้ขาย</a></li>
            <li><a class="dropdown-item" href="../orders/manageorders.php">ใบสั่งซื้อ</a></li>
          </ul>
        </li>
          <?php } ?>
          <?php if($_SESSION['positionid'] != "3") { ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            ขาย
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../customer/managecustomer.php">จัดการข้อมูลลูกค้า</a></li>
            <li><a class="dropdown-item" href="../invoice/manageinvoice.php">ใบขาย</a></li>
          </ul>
          
        </li>
            <?php } ?>
            <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            รายงาน
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../report/stockbalance.php">รายงานสินค้าคงเหลือ</a></li>
            <li><a class="dropdown-item" href="../report/reportorders.php">รายงานการสั่งซื้อ</a></li>
          </ul>
        </li>

            <?php if($_SESSION['positionid'] == "1") { ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            ข้อมูลระบบ
          </a>  
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../status/managestatus.php">จัดการสถานะ</a></li>
            <li><a class="dropdown-item" href="../unit/manageunit.php">จัดการหน่วยนับ</a></li>
            <li><a class="dropdown-item" href="../goods/managegoods.php">จัดการสินค้า</a></li>
            <li><a class="dropdown-item" href="../user/manageuser.php">จัดการผู้ใช้ระบบ</a></li>
            <li><a class="dropdown-item" href="../position/manageposition.php">จัดการตำแหน่ง</a></li> 
          </ul>
        </li>
            <?php } ?>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            User
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="../user/logout.php">ออกจากระบบ</a></li>
          </ul>
        </li>
      </ul>
    </div>
    <span><?php echo $_SESSION['username']."<br> ตำแหน่ง : ".$_SESSION['positionname']; ?></span>
  </div>
</nav>