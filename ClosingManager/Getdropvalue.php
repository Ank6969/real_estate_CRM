<?php
class ajaxvalid {
function formValidate()
{
include("../db.php");
$return = array();

	$wing=$_POST['wing'] ?? '';
	$flatty=$_POST['flatty'] ?? '';
	$projectname=$_POST['projectname0'] ?? '';
	$wing0=$_POST['wing0'] ?? '';
	$action=$_POST['action'] ?? '';
        if($action!=''){
            $sql1="SELECT * FROM inventery WHERE wing='$wing' and building='$projectname' and status='1'";
        }else{
            $sql1="SELECT * FROM inventery WHERE wing='$wing0' and flat_type='$flatty' and building='$projectname' and status='1'";
        }
        $result = mysqli_query($con,$sql1) or die(mysqli_error($con));
        $num_rows = mysqli_num_rows($result);
        if($num_rows > 0) {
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