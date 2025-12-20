<?php
class AjaxValid {
    public function formValidate() {
        include("../db.php");
        $return = array();
        
        $id1 = $_POST['email'];
        $email1 = $_POST['email1'];
        
        if(!empty($id1)){
        $sql2 = "SELECT * FROM Staff WHERE email='$id1'";
        }else{
            $sql2 = "SELECT * FROM CP_Details WHERE email='$email1'";
        }
        $result2 = mysqli_query($con, $sql2) or die(mysqli_error($con));
        
        $num_rows2 = mysqli_num_rows($result2);

        if ($num_rows2 > 0) {
            $return['username'] = true;
        }
        
        return json_encode($return);
    }
}

$ajaxvalid1 = new AjaxValid();
echo $ajaxvalid1->formValidate();
?>