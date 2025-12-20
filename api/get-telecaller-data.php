<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

include("db.php");

$username = $_POST['username'];

// Sanitize input
$username = mysqli_real_escape_string($con, $username);

// Prepared statement to prevent SQL injection
$query2 = "SELECT staff_id FROM Staff WHERE username = ?";
$stmt2 = mysqli_prepare($con, $query2);
mysqli_stmt_bind_param($stmt2, 's', $username);
mysqli_stmt_execute($stmt2);
$result2 = mysqli_stmt_get_result($stmt2);

$response = array();

if ($result2 && mysqli_num_rows($result2) > 0) {
    $row = mysqli_fetch_assoc($result2);
    $staff_id = $row['staff_id'];
    
    // Fetch assigned projects
    $query3 = "SELECT * FROM `Assign_Project` a INNER JOIN `Staff` b ON FIND_IN_SET(b.staff_id, a.Telecaller) > 0 WHERE b.staff_id = ?";
    $stmt3 = mysqli_prepare($con, $query3);
    mysqli_stmt_bind_param($stmt3, 'i', $staff_id);
    mysqli_stmt_execute($stmt3);
    $result3 = mysqli_stmt_get_result($stmt3);
    $rows = mysqli_fetch_all($result3, MYSQLI_ASSOC);
    
    $projectids = array();
    foreach ($rows as $row) {
        $projectids[] = $row['assign_project_id'];
    }
    
    // Check teledata for the user
    $query = "SELECT tele_id FROM teledata WHERE (status='1' OR status='3') AND contacted='' AND scall='1'";
    $result = mysqli_query($con, $query);

    if ($result) {
        $rowcount = mysqli_num_rows($result);

        if ($rowcount > 0) {
            // $query1 = "SELECT * FROM teledata WHERE tele_id=? AND (status='1' OR status='3') AND contacted='' AND scall='1'";
            // $query1 = "SELECT a.id as tid, b.id as cid , a.sourceid, a.name as tname, a.number as tnumber, a.email as temail, tele_id, a.project as tproject, b.name as cname FROM teledata a left join CP_Details b on a.cpid=b.id WHERE a.tele_id=? AND (a.status='1' OR a.status='3') AND a.contacted='' AND a.scall='1';";
           $query1 = "SELECT descrip, fdate, ftime, sourceid, id, name, number, email, tele_id, project, fromex, cpid FROM teledata WHERE tele_id = ? AND (status = '1' OR status = '3') AND contacted = '' AND scall = '1';";
            $stmt1 = mysqli_prepare($con, $query1);
            mysqli_stmt_bind_param($stmt1, 'i', $staff_id);
            mysqli_stmt_execute($stmt1);
            $result1 = mysqli_stmt_get_result($stmt1);

            if ($result1) {
                $rcount = mysqli_num_rows($result1);

                if ($rcount == 0) {
                    // Update teledata with project ID
                    foreach ($projectids as $projectid) {
                        $querynew = "UPDATE teledata SET tele_id = ? WHERE project = ? AND tele_id='' ORDER BY RAND() LIMIT 1";
                        $stmtnew = mysqli_prepare($con, $querynew);
                        mysqli_stmt_bind_param($stmtnew, 'ii', $staff_id, $projectid);
                        mysqli_stmt_execute($stmtnew);
                        
                        $affected_rows = mysqli_stmt_affected_rows($stmtnew);
                        if ($affected_rows > 0) {
                            $response['message'] = 'Success';
                            $response['teledata'] = 'Data updated successfully';
                            break;
                        }
                    }
                    if ($affected_rows == 0) {
                        $response['message'] = 'Error';
                        $response['teledata'] = 'No rows updated';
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
                            'teleid' => $row1['tele_id'],
                            'projid' => $row1['project'],
                            'cpname' => $row1['fromex'] ?? '',
                            'cid' => $row1['cpid'] ?? '',
                            'sid' => $row1['sourceid'] ?? ''
                        );
                    }
                }
            } else {
                $response['message'] = 'Error';
                $response['teledata'] = 'Query error on fetching teledata';
            }
        } else {
            $response['message'] = 'Success';
            $response['teledata'] = array();
        }
    } else {
        $response['message'] = 'Error';
        $response['teledata'] = 'Query error on teledata';
    }
} else {
    $response['message'] = 'Error';
    $response['teledata'] = 'User not found';
}

// Encode the response as JSON and echo it
echo json_encode($response);
?>
