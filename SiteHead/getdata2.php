<?php
class AjaxValid {
    public function formValidate() {
        include("../db.php");
        $return = array();
        
        $id2 = $_POST['mobile'];
        $mobile1 = $_POST['mobile1'];
        if($id2!=''){
        $sql3 = "SELECT * FROM Staff WHERE mobile='$id2' AND status='1'";
        }else{
        $sql3 = "SELECT * FROM CP_Details WHERE mobile='$mobile1' AND status='1'";
        }
        $result3 = mysqli_query($con, $sql3) or die(mysqli_error($con));
        
        $num_rows3 = mysqli_num_rows($result3);

        if ($num_rows3 > 0) {
            $return['username'] = true;
        }
        
        return json_encode($return);
    }
}

$ajaxvalid1 = new AjaxValid();
echo $ajaxvalid1->formValidate();
?>