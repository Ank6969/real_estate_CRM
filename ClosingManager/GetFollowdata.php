<?php
class ajaxvalid {
    function formValidate() {
        include("../db.php");  // Ensure the path to db.php is correct
        $return = array();
        
        $id2 = $_POST['id2'];  // Ensure the POST variable is used correctly

        // Fetch data from the database based on visitorid
        $sql1 = "SELECT * FROM Followup_Details WHERE visitorid='$id2' ORDER BY id DESC";
        $result = mysqli_query($con, $sql1) or die(mysqli_error($con));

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
