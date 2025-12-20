<?php
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

include("db.php");

$username = $_POST['username'];
$leadid = $_POST['followupleadid'];

$query2 = "SELECT staff_id FROM Staff WHERE username = '$username'";
$result2 = mysqli_query($con, $query2);
$current_date = date('Y-m-d'); 
$current_time = date('h:i A');
$response = array();

if ($result2 && mysqli_num_rows($result2) > 0) {
    $row = mysqli_fetch_assoc($result2);
    $staff_id = $row['staff_id'];
    // echo $staff_id;
    
    
    $query3 = "SELECT * 
           FROM `Assign_Project` a 
           INNER JOIN Staff b ON FIND_IN_SET($staff_id, b.staff_id) > 0 
           WHERE b.staff_id IS NOT NULL";
    
    $result3 = mysqli_query($con, $query3);
    $rows = mysqli_fetch_all($result3, MYSQLI_ASSOC);
    // Process the data as needed
    foreach ($rows as $row) {
        // Access the project id for each row
        $projectid = $row['assign_project_id'];
        // Process other data as needed
    }
    // echo $projectid;

    $query = "SELECT tele_id FROM teledata WHERE (status='1' OR status='3') AND contacted='no'";
    $result2 = mysqli_query($con, $query);

    if ($result2) {
        $rowcount = mysqli_num_rows($result2);

        if ($rowcount > 0) {
            // $query1 = "SELECT * FROM teledata WHERE tele_id='$staff_id' AND id = '$leadid' AND status='1' AND contacted='no'";
            //  $query1 = "SELECT a.descrip, a.fdate, a.ftime, a.sourceid, a.id as tid, b.id as cid , a.name as tname, a.number as tnumber, a.email as temail, tele_id, a.project as tproject, b.name as cname FROM teledata a left join CP_Details b on a.cpid=b.id WHERE a.tele_id=$staff_id AND (a.status='1' OR a.status='3') AND a.contacted='no' AND a.id = '$leadid' AND a.scall='1'";
        $query1 = "SELECT descrip, fdate, ftime, sourceid, id, name, number, email, tele_id, project, fromex, cpid FROM teledata where tele_id=$staff_id AND (status='1' OR status='3') AND contacted='no' AND id = '$leadid' AND scall='1'";
     
            $result1 = mysqli_query($con, $query1);
          
            if ($result1) {
                $rcount = mysqli_num_rows($result1);
                // echo $rcount;
                
                if ($rcount == 0) {
                    $querynew = "UPDATE teledata SET tele_id = '$staff_id' WHERE project = '$projectid' AND tele_id='' ORDER BY RAND() LIMIT 1";
                    $result = mysqli_query($con, $querynew);
                   
                    if ($result) {
                        $affected_rows = mysqli_affected_rows($con);
                        if ($affected_rows > 0) {
                            $response['message'] = 'Success';
                            $response['teledata'] = 'Data updated successfully';
                        } else {
                            $response['message'] = 'Error';
                            $response['teledata'] = 'No datas found';
                        }
                    }
                } else {
                    $response['message'] = 'Success';
                    $response['teledata'] = array();
                    while ($row1 = mysqli_fetch_array($result1)) {
                        $response['teledata'][] = array(
                            'id' => $row1['id'],
                            'name' => $row1['name'],
                            'number' => $row1['number'],
                            'email' => $row1['email'],
                            'teleid' =>$row1['tele_id'],
                            'projid' =>$row1['project'],
                            'descrip' =>$row1['descrip'],
                            'fdate' =>$row1['fdate'],
                            'ftime' =>$row1['ftime'],
                            'cpname' => $row1['fromex'] ?? '',
                            'cid' => $row1['cpid'] ?? '',
                            'sid' => $row1['sourceid'] ?? ''
                        );
                    }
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
$con->close();
?>
