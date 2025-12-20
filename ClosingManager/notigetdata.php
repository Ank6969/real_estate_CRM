<?php
class ajaxvalid {

function formValidate() 
{
include("../db.php");
$return = array('Success');
$id2=$_POST['id'];

    $sql = "UPDATE Notification set notify_status='send' where notify_id='$id2'";
    $result =  mysqli_query($con,$sql);
  
return json_encode($return);

}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>