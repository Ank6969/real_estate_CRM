<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['id2'];
		
		$sql1="SELECT * FROM Booking inner join Staff ON Booking.src_id = Staff.staff_id inner join Project ON Booking.project_id = Project.project_id where Booking.booking_id='$id'";
	//	echo $sql1;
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