<?php
session_start();

class ajaxvalid {

function formValidate() 
{
include("db.php");
$return = array('Success');

$id=$_POST['id'];
$src=$_POST['src'];
$sales=$_POST['sales'];
date_default_timezone_set('Asia/Kolkata');
$date =	date('d-m-Y');

    $sql1 = "UPDATE Customer_Details set src_manager='$src',sales_manager='$sales',update_date='$date' WHERE id = '$id' ";
$result =  mysqli_query($con,$sql1) or die(mysqli_error($con));



return json_encode($return);

}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>