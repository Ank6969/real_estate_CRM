<?php
class ajaxvalid {
    function formValidate() 
    {
        include("../db.php");
        $return = array();
        
        $id = $_POST['id2'];
        
        $sql1 = "SELECT a.*, b.fullname, c.name, c.mobile, c.company, c.rera
                 FROM Booking a 
                 LEFT JOIN Staff b ON a.src_id = b.staff_id 
                 LEFT JOIN CP_Details c ON a.cp_id = c.id 
                 WHERE a.booking_id = '$id'";
        
        $result = mysqli_query($con, $sql1);
        $num_rows = mysqli_num_rows($result);

        if ($num_rows > 0)
        {
            $return = mysqli_fetch_array($result);
        }
        
        return json_encode($return);
    }
}

$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();

?>