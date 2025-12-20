<?php
class AjaxValid {
    public function formValidate() {
        include("../db.php");
        $return = array();
        
        $id = $_POST['num'];
        $usname = $_POST['usname'];
        if($id!=''){
        $sql1 = "SELECT * FROM Staff WHERE username='$id'";
        }else{
            $sql1 = "SELECT * FROM CP_Details WHERE username='$usname'";
        }
        $result1 = mysqli_query($con, $sql1) or die(mysqli_error($con));
        
        $num_rows1 = mysqli_num_rows($result1);
        
        if ($num_rows1 > 0) {
            $return['username'] = true;
        }
        
        return json_encode($return);
    }
}

$ajaxvalid1 = new AjaxValid();
echo $ajaxvalid1->formValidate();
?>