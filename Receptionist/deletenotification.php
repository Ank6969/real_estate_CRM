<?php
  
class ajaxValidate {
	function formValidate() 
	{
		include("../db.php");

		$id = $_POST['id'];
		$tablename= $_POST['tablename'];
		$proid = $_POST['pid'];
		$return = array();
		if($tablename=="Notification")
		{
			$sql1="UPDATE Notification SET rstatus='0' WHERE notify_id='$id'";
		}
		else if($tablename=="Notifi") {
		    $sql1="UPDATE Notification SET rstatus='0' WHERE project_id='$proid'";
		}
			$result =  mysqli_query($con,$sql1);
		
		return json_encode($return);
	}

}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>