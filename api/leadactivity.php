<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include("db.php");

$username = $_POST['username'];
$leadid = $_POST['followupleadid'];

// Query the database to get the user ID based on the username
// This is a simplified example, make sure to sanitize input to prevent SQL injection
$query2 = "SELECT staff_id FROM Staff WHERE username = '$username'";
$result2 = mysqli_query($con, $query2);
$current_date = date('Y-m-d'); 
$current_time = date('H:i:s'); 
$response = array();

if ($result2 && mysqli_num_rows($result2) > 0) {
    $row = mysqli_fetch_assoc($result2);
    $staff_id = $row['staff_id'];
    // echo $staff_id;
    
    $query3 = "SELECT * FROM `Assign_Project` a inner join Staff b on a.Telecaller=b.staff_id where b.staff_id='$staff_id'";
    
    $result3 = mysqli_query($con, $query3);
    $rows = mysqli_fetch_all($result3, MYSQLI_ASSOC);
    // Process the data as needed
    foreach ($rows as $row) {
        // Access the project id for each row
        $projectid = $row['assign_project_id'];
        // Process other data as needed
    }
    // echo $projectid;

    $query = "SELECT tele_id, fromex FROM teledata WHERE tele_id=$staff_id AND (status='1' OR status='3') AND descrip='Lead'";
    $result = mysqli_query($con, $query);

    if ($result) {
        $rowcount = mysqli_num_rows($result);

        if ($rowcount > 0) {
            $query1 = "SELECT * FROM Customer_Details a inner join teledata b on  a.Teledata_id = b.id WHERE a.teleid=$staff_id AND a.Teledata_id = '$leadid' AND a.status='2' AND a.receptionid = ''";
            $result1 = mysqli_query($con, $query1);
            
            // echo $query1;
            if ($result1) {
                $rcount = mysqli_num_rows($result1);

                // if ($rcount == 0) {
                //     $querynew = "UPDATE teledata SET tele_id = '$staff_id' WHERE project = '$projectid' AND tele_id='' ORDER BY RAND() LIMIT 1";
                //     $result = mysqli_query($con, $querynew);
                   
                //     if ($result) {
                //         $affected_rows = mysqli_affected_rows($con);
                //         if ($affected_rows > 0) {
                //             $response['message'] = 'Success';
                //             $response['teledata'] = 'Data updated successfully';
                //         } else {
                //             $response['message'] = 'Error';
                //             $response['teledata'] = 'No data found';
                //         }
                //     }
                // } else {
                    $response['message'] = 'Success';
                    $response['teledata'] = array();
                    while ($row1 = mysqli_fetch_array($result1)) {
                            $visit_date = DateTime::createFromFormat('Y-m-d', $row1['visit_date']);
                            $formatted_visit_date = $visit_date->format('d-m-Y');
                        $response['teledata'][] = array(
                            'id' => $row1['Teledata_id'],
                            'name' => $row1['fname'] . ' ' . $row1['lname'],
                            'number' => $row1['mobile'],
                            'email' => $row1['email'],
                            'teleid' =>$row1['teleid'],
                            'teledataid' => $row1['Teledata_id'],
                            'projid' =>$row1['projectid'],
                            'vdate' =>$formatted_visit_date,
                            'vtime' =>$row1['visit_time'],
                            'cpname' => $row1['fromex'] ?? '',
                            'cid' => $row1['cpid'] ?? '',
                            'sid' => $row1['sourceid'] ?? ''
                        );
                    // }
                }
            } else {
                $response['message'] = 'Error';
                $response['teledata'] = 'Query error';
            }
        } else {
            $response['message'] = 'Error';
            $response['teledata'] = 'No data found';
        }
    } else {
        $response['message'] = 'Error';
        $response['teledata'] = 'Query error';
    }
} else {
    $response['message'] = 'Error';
    $response['teledata'] = 'User not found';
}

// Encode the response as JSON and echo it
echo json_encode($response);
?>
