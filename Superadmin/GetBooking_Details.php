<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
// 		$id=$_POST['id2'];
		$flat=$_POST['flat'];
		$building=$_POST['building'];
		$wing=$_POST['wing'];
		
		$sql1="SELECT * FROM Booking where project_name='$building' and flat_no='$flat' and wing='$wing' and status='1'";
		$result =  mysqli_query($con,$sql1);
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