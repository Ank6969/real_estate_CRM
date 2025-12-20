<?php
session_start();
class ajaxvalid {

function formValidate() {
    include("../db.php");
    $return = array('Success');
     
    $id2=$_POST['id'];
    $sourceid0=$_POST['sourceid0'];
    $date0=$_POST['date0'];
    $name0=$_POST['name0'];
    $email0=$_POST['email0'];
    $mobile0=$_POST['mobile0'];
    $company0=$_POST['company0'];
    $rera0=$_POST['rera0'];
    $gst0=$_POST['gst0'];
    $aadhar0=$_POST['aadhar0'];
    $pan0=$_POST['pan0'];
    $username0=$_POST['username0'];
    $password0=$_POST['password0'];
    date_default_timezone_set('Asia/Kolkata');
    $date =	date('Y-m-d');
    
    $query="INSERT INTO CP_Details (`Sourcing_ID`,`date`,`name`,`email`,`mobile`,`company`,`rera`,`gst`,`aadhar_no`,`pan_no`,`username`,`password`,`status`)
                        value('$sourceid0','$date','$name0','$email0','$mobile0','$company0','$rera0','$gst0','$aadhar0','$pan0','$username0','$password0','1')";
                        $result =  mysqli_query($con,$query);
    
    $sql = "UPDATE CP_Meet set status='2' where id='$id2'";
    $result1 =  mysqli_query($con,$sql);
    
return json_encode($return);
}
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>