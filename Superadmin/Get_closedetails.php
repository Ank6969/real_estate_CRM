<?php
class ajaxvalid {
	function formValidate()
	{
		include("../db.php");
		$return = array();
		
		$id=$_POST['id'];
		
		$sql1="SELECT c.staff_id as closename FROM Customer_Details a inner join Staff c on a.closingid=c.staff_id where a.status='1' and a.id='$id'";
		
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