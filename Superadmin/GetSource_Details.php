<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['id2'];
		$flat=$_POST['flat'];
		$wing=$_POST['wing'];
		$building=$_POST['building'];
		
		$sql1="SELECT * FROM Booking a inner join Staff b ON a.src_id = b.staff_id inner join CP_Details c on a.cp_id=c.id where a.project_name='$building' and a.flat_no='$flat' and a.wing='$wing' and a.status='1'";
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