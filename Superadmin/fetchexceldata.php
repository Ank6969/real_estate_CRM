<?php
class ajaxvalid {
    function formValidate() {
        include("../db.php");
        $return = array();
        
        $id = $_POST['id2'];
        
        $sql1 = "SELECT * FROM teledata WHERE sheet='$id' and (status='2' or status='4')";
        
        $result = mysqli_query($con, $sql1);
        $num_rows = mysqli_num_rows($result);
        
        if ($num_rows > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $return[] = $row;
            }
        }
        return json_encode($return);
    }
}

$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>