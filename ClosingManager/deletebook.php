<?php
session_start();
class ajaxValidate {
	function formValidate() 
	{
		include("../db.php");
		
		$id = $_POST['id'];
		$return = array();
		
		$sql2="UPDATE inventery SET availability='', cust_id='', book_id='' WHERE book_id='$id'";
		$result2 =  mysqli_query($con,$sql2);
		
		$sql1="UPDATE Booking SET status='0' WHERE booking_id='$id'";
		$result =  mysqli_query($con,$sql1);
		
		$sql3="UPDATE payment SET status='0' WHERE bookid='$id'";
		$result =  mysqli_query($con,$sql3);
		
		return json_encode($return);
	}
}
$ajaxValidate = new ajaxValidate;
echo $ajaxValidate->formValidate();

?>