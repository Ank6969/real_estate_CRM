<?php
class ajaxvalid {

    function formValidate() {
        include("../db.php");
        $return = array('Success');
        $id2=$_POST['id'];
        date_default_timezone_set('Asia/Kolkata');
        $date =	date('Y-m-d');
        
            $sql = "UPDATE Notification set notify_status='send' where notify_id='$id2'";
            $result =  mysqli_query($con,$sql);
          
        return json_encode($return);
    }
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>