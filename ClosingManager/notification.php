<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
    $currentdate = date('Y-m-d');
    $cid=$_GET['cid'];
    $pid=$_GET['pid'];
    // $query7="SELECT * from Notification where notify_status='inserted' and rstatus='' order by notify_id desc";
    $query7="SELECT * from Notification where project_id='$pid' and notify_to='$cid' and cstatus='1' and notify_status='inserted' and notify_to_role='4' order by notify_id desc";
    $result7=mysqli_query($con,$query7)or die(mysqli_error());
    $rowcount7=mysqli_num_rows($result7);
    $data['pendingnotificationcount']=$rowcount7;    
    
    	$data7 = array();
    foreach ($result7 as $row) {
        $data7[] = $row;
     }
    $data['pendingnotification']=$data7;
    
    return json_encode($data);
	}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>