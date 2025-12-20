<?php
session_start();
class ajaxvalid {

function formValidate() {
    include("../db.php");
    $return = array('SUCCESS');
    extract($_POST);
    date_default_timezone_set('Asia/Kolkata');
    $cdate = date('d-m-Y');
    
    $sql1 = "UPDATE Customer_Details set visit_date='$date',age='$age',fname='$fname',lname='$lname',mobile='$mobile',email='$email',nationality='$nationality',resaddress='$resaddress',rescity='$rescity',reslocal='$reslocal',respin='$respin',emptype='$emptype',cmpname='$companyname',offlocal='$offlocal',offpin='$offpin',industry='$industry',configur='$configure',budget='$budget',area='$area',construct='$construction',buyingpurpose='$purpose',visit='$source',visitdesc='$specification',visitcompany='$company2',visitmobile='$mobile2',visitname='$channel',visitrera='$rera',customervisit='$type',src_manager='$src',sales_manager='$sales',update_date='$cdate' WHERE id = '$id' ";
    $result =  mysqli_query($con,$sql1);
    
    return json_encode($return);
    }
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>