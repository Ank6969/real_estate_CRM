<?php
    class ajaxvalid {
    	function formValidate() 
    	{
    		include("../db.php");
    		$return = array();
    		
    		$flatno=$_POST['flatno1'];
    		$projectname0=$_POST['projectname1'];
    		$wing0=$_POST['wing1'];
    		$flattype0=$_POST['flattype1'];
    		
    		$sql1="SELECT flat_cost FROM inventery WHERE building='$projectname0' and wing='$wing0' and flat='$flatno' and flat_type='$flattype0'";
    		$result =  mysqli_query($con,$sql1) or die(mysqli_error($con));
    		$num_rows = mysqli_num_rows($result);
    		
    		if($num_rows > 0)
    		{ $return=mysqli_fetch_array($result); }
    		return json_encode($return);
    	}
    }
    $ajaxvalid1 = new ajaxvalid;
    echo $ajaxvalid1->formValidate();
?>