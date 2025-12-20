<?php
class AjaxValid {
    public function formValidate() {
        include("../db.php");
        $return = array();
        
        $mobile = $_POST['mobile'] ?? '';
        $mobile1 = $_POST['mobile1'] ?? '';

        if (!empty($mobile)) {
            $sql = "SELECT * FROM Staff WHERE mobile = '$mobile'";
        } elseif (!empty($mobile1)) {
            $sql = "SELECT * FROM CP_Details WHERE mobile = '$mobile1'";
        } else {
            echo json_encode($return);
            return;
        }

        $result = mysqli_query($con, $sql);

        if ($result && mysqli_num_rows($result) > 0) {
            $return['username'] = true;
        }

        echo json_encode($return);
    }
}

$ajaxvalid = new AjaxValid();
$ajaxvalid->formValidate();
?>
