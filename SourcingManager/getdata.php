<?php
session_start();
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['num'];
		$project=$_POST['project'];
		$username=$_POST['usname'];
		
		if($username==''){
		$sql1="SELECT * FROM Customer_Details WHERE mobile='$id' and projectid='$project' order by id desc limit 1";
		}else{
		$sql1="SELECT * FROM CP_Details WHERE username='$username'";
		}
		
		$result =  mysqli_query($con,$sql1) or die(mysqli_error($con));
		$num_rows = mysqli_num_rows($result);

			if($num_rows > 0)
		{
			$return=mysqli_fetch_array($result);
			
		}
		
		
		return json_encode($return);
	}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>