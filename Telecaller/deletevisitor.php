<?php
  
class ajaxValidate {

	function formValidate() 
	{
		include("../db.php");

		$id = $_POST['id'];
		$tablename= $_POST['tablename'];
		$return = array();
		if($tablename=="Customer_Details")
		{
			$sql1="UPDATE Customer_Details SET status='0' WHERE id='$id'";
		}
		
			$result =  mysqli_query($con,$sql1);
		
		return json_encode($return);
	}

}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>