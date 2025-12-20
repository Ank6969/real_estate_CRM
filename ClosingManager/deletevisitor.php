<?php
session_start();
  
class ajaxValidate {

	function formValidate() 
	{
		include("../db.php");
		
		$id = @$_POST['id'];
		
		$return = array();
		
		if($_POST['id'])
		{
			
			$sql1="Update Customer_Details set status='0' where id='$id'";
			$result =  mysqli_query($con,$sql1) or die(mysqli_error($con));
			$num_rows = mysqli_num_rows($result);
			
		}
		
		if($num_rows > 0)
		{
			$return = mysqli_fetch_array($result);
		}
		return json_encode($return);
	}
}

$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>