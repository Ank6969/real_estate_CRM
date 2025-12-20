<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
    $currentdate = date('Y-m-d');
    $cid=$_GET['cid'];		
    $pid=$_GET['pid'];	               
     
    $query7="SELECT * FROM `Customer_Details` where projectid='$pid' and customervisit='cpvisit' and status='2' and visit_date='$currentdate' order by id desc";
    $result7=mysqli_query($con,$query7)or die(mysqli_error());
    $rowcount7=mysqli_num_rows($result7);
    $data['pendingallocatecount']=$rowcount7;
    $data7 = array();
    foreach ($result7 as $row) {
        $data7[] = $row;
     }
    $data['pendingallocate']=$data7;
    	
    return json_encode($data);
	}
    }
    $ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>