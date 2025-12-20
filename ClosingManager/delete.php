<?php
session_start();
class ajaxValidate {

	function formValidate() 
	{
		include("../db.php");

		$id = $_POST['id'];
		$tablename= $_POST['tablename'];
		$return = array();
		if($tablename=="clos_visit")
		{
			$sql1="UPDATE clos_visit SET status='0' WHERE vid='$id'";
		}
			$result =  mysqli_query($con,$sql1);
		
		return json_encode($return);
	}

}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>