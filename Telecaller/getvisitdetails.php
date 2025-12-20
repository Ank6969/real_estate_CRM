<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['num'];
		$type=$_POST['type'];
		if($type == "Call"){
		   $sql1="SELECT * FROM Enquiry WHERE phone='$id'";
		$result =  mysqli_query($con,$sql1) or die(mysqli_error($con));
		$num_rows = mysqli_num_rows($result); 
		}
		else{
		$sql1="SELECT * FROM Visitor WHERE phone='$id' order by id DESC";
		$result =  mysqli_query($con,$sql1) or die(mysqli_error($con));
		$num_rows = mysqli_num_rows($result);
		}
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