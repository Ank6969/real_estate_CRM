<?php
session_start();
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['id2'];
		
		$sql1="SELECT * FROM Booking a inner join Staff b ON a.src_id = b.staff_id inner join CP_Details c on a.cp_id=c.id where a.booking_id='$id'";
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