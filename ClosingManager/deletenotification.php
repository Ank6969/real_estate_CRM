<?php
session_start();
class ajaxValidate {
	function formValidate() 
	{
		include("../db.php");

		$id = $_POST['id'];
		$tablename= $_POST['tablename'];
		$proid= $_POST['proid'];
		$return = array();
		if($tablename=="Notification")
		{
			$sql1="UPDATE Notification SET cstatus='0' WHERE notify_id='$id'";
		}
		else {
		    $sql1="UPDATE Notification SET cstatus='0' WHERE notify_to='$proid'";
		}
			$result =  mysqli_query($con,$sql1);
		
		return json_encode($return);
	}

}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>