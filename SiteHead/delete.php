<?php
  
class ajaxValidate {

	function formValidate() 
	{
		include("../db.php");
		
		$id = $_POST['id'];
		$tablename= $_POST['tablename'];
		$return = array();
		if($tablename=="CP_Details"){
			$sql1="UPDATE CP_Details SET status='0' WHERE id='$id'";
		}
		else if($tablename=="Customer_Details"){
			$sql1="UPDATE Customer_Details SET status='0' WHERE id='$id'";
		}
		else if($tablename=="Assign_Project"){
			$sql1="UPDATE Assign_Project SET status='0' WHERE assign_project_id='$id'";
		}
		else if($tablename=="Staff"){
			$sql1 = "DELETE FROM Staff WHERE staff_id='$id'";
		}
		else if($tablename=="Project"){
			$sql1="UPDATE Project SET status='0' WHERE project_id='$id'";
		}
		else if($tablename=="inventery"){
			$sql1="UPDATE inventery SET status='0' WHERE id='$id'";
		}
		else if($tablename=="documents"){
			$sql1="UPDATE documents SET status='0' WHERE did='$id'";
		}
		$result =  mysqli_query($con,$sql1);
		
		return json_encode($return);
	}

}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>