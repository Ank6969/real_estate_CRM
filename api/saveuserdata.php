<?php

include("db.php");

// Check if the request is a POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // Check if the necessary fields are set in the POST request
    if (isset($_POST['json']) && isset($_FILES['image'])) {

        // Decode the JSON data
        $jsonData = json_decode($_POST['json'], true);

        // Extract data from JSON
        $mobile = $jsonData['mobile'];
        $telecaller_name = $jsonData['telecaller_name'];
        $email = $jsonData['email'];
        $teleid = $jsonData['teleid'];

        // Define upload directory for images
        $uploadDirectory = '../uploads/staff/';

        // Get the file details
        $fileTmpName = $_FILES['image']['tmp_name'];
        $fileName = $_FILES['image']['name'];

        // Move the uploaded file to the specified directory
        $targetFilePath = $uploadDirectory . basename($fileName);
        if (move_uploaded_file($fileTmpName, $targetFilePath)) {

        $directory = 'https://crm.realgrow.in/uploads/staff/';
        $lastimagelink = $directory . basename($fileName);
            // Insert data into database
            $sql = "UPDATE Staff SET 
                    mobile = '$mobile', 
                    fullname = '$telecaller_name', 
                    email = '$email', 
                    staff_image = '$lastimagelink'
                    WHERE staff_id = $teleid";
            if ($con->query($sql) === TRUE) {
                // Data insertion successful
                $response = array("success" => true);
                echo json_encode($response);
            } else {
                // Error occurred during data insertion
                $response = array("success" => false);
                echo json_encode($response);
            }

            $con->close();
        } else {
            // Failed to move uploaded file
            $response = array("success" => false);
            echo json_encode($response);
        }
    } else {
          if (isset($_POST['json'])) {
        // Decode the JSON data
        $jsonData = json_decode($_POST['json'], true);
        // Extract data from JSON
        $mobile = $jsonData['mobile'];
        $telecaller_name = $jsonData['telecaller_name'];
        $email = $jsonData['email'];
        $teleid = $jsonData['teleid'];
        $sql = "UPDATE Staff SET 
                    mobile = '$mobile', 
                    fullname = '$telecaller_name', 
                    email = '$email'
                  
                    WHERE staff_id = $teleid";
            if ($con->query($sql) === TRUE) {
                // Data insertion successful
                $response = array("success" => true);
                echo json_encode($response);
            } else {
                // Error occurred during data insertion
                $response = array("success" => false);
                echo json_encode($response);
            }

            $con->close();
    }else {
            // Failed to move uploaded file
            $response = array("success" => false);
            echo json_encode($response);
        }}
} else {
    // Invalid request method
    $response = array("success" => false);
    echo json_encode($response);
}

?>
