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
if($emp=='1')
{
    //,followdate='$fdate'
    $sql = "UPDATE Customer_Details set sales_visitdate='$date', preference='$pref',description='$desc1', interested='Interested', followdate='$fdate', closingid='$shid1' ,salesid='$salesid' where id='$id2'";
    $result =  mysqli_query($con,$sql);
    // $sql1 = "UPDATE Notification set close_id='$shid1' ,sales_id='$salesid' where cust_id='$id2'";
    // $result1 =  mysqli_query($con,$sql1);
}
else if($emp=='2'){
	$sql2 = "UPDATE Customer_Details set sales_visitdate='$date' description='$desc', interested='Not Interested',closingid='$shid' ,salesid='$salesid' where id='$id2'";
	 $result2 =  mysqli_query($con,$sql2);
	 $sql3 = "UPDATE Notification set close_id='$shid' ,sales_id='$salesid' where cust_id='$id2'";
	  $result3 =  mysqli_query($con,$sql3);
}
else if($emp=='3'){
    	$sql4 = "UPDATE Customer_Details set sales_visitdate='$date', salesid='$salesid' ,bookingstatus='Booknow' where id='$id2'";
    	 $result4 =  mysqli_query($con,$sql4);
}

return json_encode($return);

}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>