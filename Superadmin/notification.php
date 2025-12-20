<?php
class ajaxvalid {
	function formValidate() 
	{
	include("../db.php");
	$return = array();
	
    $pid=$_GET['pid'];
    
    $query7 = "SELECT * FROM `Notification` a inner join Project b on a.project_id=b.project_id WHERE ((a.notify_to_role='1' and a.notify_to='' and a.cstatus='1') or (a.telesuper='1')) order by a.notify_id desc";
    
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