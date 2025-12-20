<?php
class AjaxValid {
    public function formValidate() {
        include("../db.php");
        $return = [];

        $id = $_POST['num'] ?? '';
        $usname = $_POST['usname'] ?? '';

        // Basic sanitization
        $id = mysqli_real_escape_string($con, $id);
        $usname = mysqli_real_escape_string($con, $usname);

        if (!empty($id)) {
            $sql = "SELECT * FROM Staff WHERE username = '$id'";
        } elseif (!empty($usname)) {
            $sql = "SELECT * FROM CP_Details WHERE username = '$usname'";
        } else {
            echo json_encode(['username' => false]);
            return;
        }

        $result = mysqli_query($con, $sql);

        $return['username'] = ($result && mysqli_num_rows($result) > 0);

        echo json_encode($return);
    }
}

$ajaxvalid = new AjaxValid();
$ajaxvalid->formValidate();
?>
