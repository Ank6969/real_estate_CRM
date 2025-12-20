<?php
class ajaxvalid {
function formValidate()
{
include("../db.php");
$return = array();

	$source=$_POST['source'];
	
        $sql1="SELECT * FROM CP_Details WHERE Sourcing_ID='$source' and status='1'";
        
        $result = mysqli_query($con,$sql1);
        $num_rows = mysqli_num_rows($result);
        if($num_rows > 0)
        {
        $rows = array();
            while($r = mysqli_fetch_assoc($result)) {
            $rows[] = $r;
            }
        return json_encode($rows);
        }
    }
}
$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>