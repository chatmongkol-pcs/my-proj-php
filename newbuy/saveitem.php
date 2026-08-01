<?php 
    @session_start();
    echo '<pre>',print_r($_POST),'</pre>';
    if(isset($_POST['selecteditem']) && $_POST['selecteditem'] > 0) {
        for($i=0; $i < count($_POST['selecteditem']); $i++) {
            echo $i.'  gid : '.$_SESSION['buygoodsid'][$i].'<br>';
        }
    }
?>