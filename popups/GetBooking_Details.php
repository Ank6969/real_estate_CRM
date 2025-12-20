<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['id2'];
		
		$sql1="SELECT *, a.date FROM Booking a INNER JOIN Project b ON a.project_id = b.project_id LEFT JOIN Staff c ON a.close_id=c.staff_id where a.booking_id='$id'";
		$result =  mysqli_query($con,$sql1);
		$num_rows = mysqli_num_rows($result);

		if($num_rows > 0){
			$return=mysqli_fetch_array($result);
		}
		return json_encode($return);
	}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>