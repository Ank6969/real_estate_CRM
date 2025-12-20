<?php
class ajaxValidate {
	function formValidate() 
	{
		include("../db.php");
		
		$id = $_POST['id'];
		$tablename= $_POST['tablename'];
		$return = array();
		if($tablename=="Notification"){
			$sql1="UPDATE Notification SET cstatus='0', telesite='0' WHERE notify_id='$id'";
		}else{
		    $sql1="UPDATE Notification SET cstatus='0', telesite='0' WHERE (telesite='1' or telesite='')";
		}
		$result =  mysqli_query($con,$sql1);
		return json_encode($return);
	}
}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();
?>