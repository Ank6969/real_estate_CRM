<?php
class ajaxvalid {
	function formValidate() 
	{
		include("../db.php");
		$return = array();
		
        $currentdate = date('Y-m-d');
        $cid=$_GET['cid'];		
        $pid=$_GET['pid'];	               
         
        $query7="SELECT * FROM `Customer_Details` where status='1' and interested='' and projectid='$pid' and closingid='$cid'";
        $result7=mysqli_query($con,$query7)or die(mysqli_error());
        $rowcount7=mysqli_num_rows($result7);
        $data['pendingallocatecount']=$rowcount7;    
        $data7 = array();
        foreach ($result7 as $row) {
            $data7[] = $row;
         }
        $data['pendingallocate']=$data7;
        
        
        $query7="SELECT * FROM `Customer_Details` where status='1' and interested!='' and projectid='$pid' and closingid='$cid' and closing_date='$currentdate'";
        $result7=mysqli_query($con,$query7)or die(mysqli_error());
        $rowcount8=mysqli_num_rows($result7);
        $data['allocatecount']=$rowcount8;    
        $data8 = array();
        foreach ($result7 as $row) {
            $data8[] = $row;
         }
        $data['allocate']=$data8;
        
        return json_encode($data);
	}

}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>