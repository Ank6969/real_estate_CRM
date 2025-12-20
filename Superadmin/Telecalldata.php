<?php
class ajaxvalid {
    function formValidate() {
        include("../db.php");
        $return = array();
        
        $id2 = $_POST['id2'];
        
        $sql1 = "SELECT * FROM Callback_details WHERE Teledata_id='$id2'";
        $result = mysqli_query($con, $sql1);
        
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $return[] = $row;
            }
        }
        return json_encode($return);
    }
}

// Instantiate the class and call the formValidate function
$ajaxvalid1 = new ajaxvalid();
echo $ajaxvalid1->formValidate();
?>
