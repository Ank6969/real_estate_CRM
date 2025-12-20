<?php

class ajaxvalid {

function formValidate() 
{
include("../db.php");
$return = array('Success');
 $emp=$_POST['interest']; 
$id2=$_POST['id'];
$pref=$_POST['pref'];
$desc=$_POST['desc'];
$desc1=$_POST['desc1'];
$shid=$_POST['site'];
$shid1=$_POST['site1'];
$fdate=$_POST['fdate'];
$salesid=$_POST['sales'];
date_default_timezone_set('Asia/Kolkata');
$date =	date('Y-m-d');


    $sql = "UPDATE Customer_Details set sales_visitdate='$date', preference='$pref',description='$desc1', interested='Interested', followdate='$fdate', closingid='$shid1' ,salesid='$salesid' where id='$id2'";
    $result =  mysqli_query($con,$sql);


return json_encode($return);
}
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>