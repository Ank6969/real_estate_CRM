<?php
class ajaxvalid {
    function formValidate() {
        include("../db.php");
        $return = array();
        
        // Fetch `bookid` and `percen` from the POST request
        $bookid = $_POST['bookid'];
        $percen = $_POST['percen'];
        
        // First query: Fetch data from Booking and Project
        $sql1 = "SELECT * FROM Booking WHERE booking_id = '$bookid'";
        $result1 = mysqli_query($con, $sql1);
        $num_rows1 = mysqli_num_rows($result1);
        
        if ($num_rows1 > 0) {
            // Store the first query's result in the `$return` array
            $return['booking_data'] = mysqli_fetch_array($result1);
        }
        
        // Second query: Calculate the total payment for the given booking_id
        $sql2 = "SELECT SUM(pay) AS total_payment FROM payment WHERE bookid = '$bookid' AND thro='bank'";
        $result2 = mysqli_query($con, $sql2);
        $num_rows2 = mysqli_num_rows($result2);
        
        if ($num_rows2 > 0) {
            $payment_data = mysqli_fetch_array($result2);
            $return['total_payment'] = $payment_data['total_payment'];  // Store the total payment
        } else {
            $return['total_payment'] = 0;  // If no payments exist, set the total to 0
        }
        
        // Return the results of both queries as JSON
        return json_encode($return);
    }
}

$ajaxvalid1 = new ajaxvalid;
echo $ajaxvalid1->formValidate();
?>
