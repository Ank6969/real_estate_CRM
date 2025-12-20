<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php"); 
$close_id = $_SESSION['staff_id'];
 $id=$_SESSION['username'];
 $sessionprojectid = $_SESSION['project_id'];

    $emp=$_POST['colorRadio']; 
    $id2=$_POST['id3'];
    $name=$_POST['name'];
    $lname=$_POST['lastname'];
    $pref=$_POST['pref'];
    $desc=$_POST['desc'];
    $desc1=$_POST['desc1'];
    $booking=$_POST['booking'];
    $fdate=$_POST['fdate'];
    date_default_timezone_set('Asia/Kolkata');
    $date =	date('d-m-Y');
    $time = date("H:i:s"); 
    if($emp=='1')
    {
     $sql1 = "UPDATE Customer_Details set preference='$pref',description='$desc1', interested='Interested',bookingstatus='$booking',followdate='$fdate' where id='$id2'";
    $result =  mysqli_query($con,$sql1) or die(mysqli_error($con));
    
    }else{
	$sql2 = "UPDATE Customer_Details set description='$desc', interested='Not Interested' where id='$id2'";
        $result =  mysqli_query($con,$sql2) or die(mysqli_error($con));
    }

if ($emp == '1') {
    $newquery = "INSERT INTO `Notification`(`project_id`, `notify_date`, `notify_time`, `notify_head`, `notify_name`, `notify_msg`,`notify_from`, `notify_to_role`, `notify_from_role`, `notify_status`, `cstatus`)
            VALUES ('$sessionprojectid', '$date', '$time', 'New Visitor Visited', '$name $lname', '$pref Interested ($desc1)','$close_id','1', '4', 'inserted', '1')";
    $result = mysqli_query($con, $newquery);
} else {
    $newquery = "INSERT INTO `Notification`(`project_id`, `notify_date`, `notify_time`, `notify_head`, `notify_name`, `notify_msg`,`notify_from`, `notify_to_role`, `notify_from_role`, `notify_status`, `cstatus`)
            VALUES ('$sessionprojectid','$date','$time','New Visitor Visited','$name $lname', 'Not Interested (dead)($desc)','$close_id', '1', '4', 'inserted', '1')";
    $result = mysqli_query($con, $newquery);
}

if($booking=="Booknow"){
     echo "<script type='text/javascript'>window.location.href = 'Bookingform.php?custid=".$id2."';</script>"; 
}
else{
 echo "<script type='text/javascript'>alert('Visitor Updated Successfully');window.location.href = 'newvisitor.php';</script>"; 
 }
?>