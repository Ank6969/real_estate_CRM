<?php
class ajaxvalid {
    function formValidate() {
        include("../db.php");
        $return = array('Success');
        $emp=$_POST['interest']; 
        $sessionprojectid=$_POST['session']; 
        $id2=$_POST['id'];
        $closeid=$_POST['staffid'];
        $name = $_POST['fname'];
        $lname=$_POST['lname'];
        $pref=$_POST['pref'];
        $desc=$_POST['desc'];
        $booking=$_POST['booking'];
        $fdate=$_POST['fdate'];
        $cmid=$_POST['cmid'];
        date_default_timezone_set('Asia/Kolkata');
        $date =	date('Y-m-d');
        $time = date("H:i:s");
        if($emp=='1') {
            $sql1 = "UPDATE Customer_Details set preference='$pref', interested='Interested',bookingstatus='$booking',followdate='$fdate',closingid='$cmid',description='$desc' ,closing_date='$date' where id='$id2'";
            $result =  mysqli_query($con,$sql1);
        } else{
        	$sql2 = "UPDATE Customer_Details set description='$desc', interested='Not Interested',closingid='$cmid',closing_date='$date' where id='$id2'";
            $result =  mysqli_query($con,$sql2);
        }
        if ($emp == '1') {
            $newquery = "INSERT INTO `Notification`(`project_id`, `notify_date`, `notify_time`, `notify_head`, `notify_name`, `notify_msg`,`cust_id`,`notify_to`,`notify_from`, `notify_to_role`, `notify_from_role`, `notify_status`, `cstatus`)
                    VALUES ('$sessionprojectid', '$date', '$time', 'Visitor Attended', '$name $lname', 'Interested ($desc)','$id2','','$closeid', '1', '4', 'inserted', '1')";
            $result = mysqli_query($con, $newquery);
        } else {
            $newquery1 = "INSERT INTO `Notification`(`project_id`, `notify_date`, `notify_time`, `notify_head`, `notify_name`, `notify_msg`,`cust_id`,`notify_to`,`notify_from`, `notify_to_role`, `notify_from_role`, `notify_status`, `cstatus`)
                    VALUES ('$sessionprojectid', '$date', '$time', 'Visitor Attended', '$name $lname', 'Not Interested ($desc)','$id2','','$closeid','1', '4', 'inserted', '1')";
            $result1 = mysqli_query($con, $newquery1);
        }
    return json_encode($return);
    }
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>