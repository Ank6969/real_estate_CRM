<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
    $currentdate = date('Y-m-d');
    
    $pid=$_GET['pid'];
    
    $query7="SELECT * from Notification where notify_status='inserted' and project_id='$pid' and ((notify_to='' and cstatus='1') or (telesite='1'))  order by notify_id desc";
    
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