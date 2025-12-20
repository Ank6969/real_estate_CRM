<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("db.php");

$username = $_POST['username'];

// Query the database to get the user ID based on the username
// This is a simplified example, make sure to sanitize input to prevent SQL injection
$query2 = "SELECT username, fullname, mobile, email, password, staff_id, staff_image FROM Staff WHERE username = '$username'";
$result2 = mysqli_query($con, $query2);
$response['message'] = 'Success';
$response['teledata'] = array();
  while ($row1 = mysqli_fetch_array($result2)) {
                        $response['teledata'][] = array(
                            'username' => $row1['username'],
                            'name' => $row1['fullname'],
                            'number' => $row1['mobile'],
                            'email' => $row1['email'],
                            'pass' => $row1['password'],
                            'teleid' =>$row1['staff_id'],
                            'image' =>$row1['staff_image'],
                        );
                    }
    // echo $staff_id;
    
    
// Encode the response as JSON and echo it
echo json_encode($response);
?>