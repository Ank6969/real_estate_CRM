<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header("Content-Type: application/json");

$headers = getallheaders();
$token = isset($headers['TOKEN_KEY']) ? $headers['TOKEN_KEY'] : null;
$username = isset($headers['username']) ? $headers['username'] : null;
$uniqueId = isset($headers['uniqueId']) ? $headers['uniqueId'] : null;
$startDate = isset($headers['start_date']) ? $headers['start_date'] : '';
$endDate = isset($headers['end_date']) ? $headers['end_date'] : '';

// Basic validation
if (!$uniqueId) {
    http_response_code(400);
    echo json_encode(["error" => "Missing uniqueId"]);
    exit;
}

$con = mysqli_connect("localhost","csismxq9_$uniqueId","$uniqueId$uniqueId","csismxq9_$uniqueId");
// Ensure you have both token and username


date_default_timezone_set('Asia/Kolkata');
$current_date = date('Y-m-d');
$current_time = date('h:i A');
$current_time = trim($current_time); // Remove invisible characters

$query = "SELECT staff_id FROM Staff WHERE username = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result2 = $stmt->get_result();

if ($result2 && mysqli_num_rows($result2) > 0) {
   $row = $result2->fetch_assoc();
    $staff_id = $row['staff_id'];

    $callCounts = array(
        "notAttended" => 0,
        "followupCalls" => 0,
        "leadCalls" => 0,
        "totalCalls" => 0,
        "followuplead" => 0,
        "notattendedlead" => 0   
    );


    // Query to count total calls
    $queryTotalCalls = "SELECT COUNT(*) as count FROM teledata a 
                        INNER JOIN Callback_details b ON a.id=b.Teledata_id 
                        WHERE a.tele_id = '$staff_id' AND (a.status='1' OR a.status='3') 
                        AND b.calling_date BETWEEN '$current_date' AND '$current_date'";
    $resultTotalCalls = mysqli_query($con, $queryTotalCalls);
    if ($resultTotalCalls) {
        $row = mysqli_fetch_assoc($resultTotalCalls);
        $callCounts['totalCalls'] = $row['count']; // total calls
    }
    
    
    
    $queryFollowupCalls = "SELECT COUNT(*) as count FROM teledata where tele_id = '$staff_id' AND descrip = 'Callback' AND (status='1' OR status='3') AND fdate > '$current_date'";
    $resultFollowupCalls = mysqli_query($con, $queryFollowupCalls);
    if ($resultFollowupCalls) {
        $row = mysqli_fetch_assoc($resultFollowupCalls);
        $callCounts['followupCalls'] = $row['count']; // Upcoming Followup Calls
    }

    
    
    $queryFollowupLead = "SELECT COUNT(*) as count FROM teledata WHERE tele_id = '$staff_id' 
                          AND descrip = 'Callback' 
                          AND (status = '1' OR status = '3') 
                          AND fdate = '$current_date' 
                          AND STR_TO_DATE(ftime, '%h:%i %p') > STR_TO_DATE('$current_time', '%h:%i %p')";
    $resultFollowupLead = mysqli_query($con, $queryFollowupLead);
    if ($resultFollowupLead) {
        $row = mysqli_fetch_assoc($resultFollowupLead);
        $callCounts['followuplead'] = $row['count']; // Today Followup calls
    }


    
    $queryNotAttendedLead = "SELECT COUNT(*) as count FROM teledata where tele_id = '$staff_id' AND descrip = 'Callback' AND (status='1' OR status='3') AND ((fdate < '$current_date') OR (fdate = '$current_date' AND STR_TO_DATE(ftime, '%h:%i %p') < STR_TO_DATE('$current_time', '%h:%i %p')))";
    $resultNotAttendedLead = mysqli_query($con, $queryNotAttendedLead);
    if ($resultNotAttendedLead) {
        $row = mysqli_fetch_assoc($resultNotAttendedLead);
        $callCounts['notattendedlead'] = $row['count'];  // Missed Followup Calls
    }
    
    
    
    // Query to count lead calls where descrip = 'lead'
    $queryLeadCalls = "SELECT COUNT(*) as count FROM teledata a inner join Customer_Details b on a.id=b.Teledata_id where a.tele_id = '$staff_id' AND (a.status='1' OR a.status='3') AND a.descrip = 'Lead'";
    $resultLeadCalls = mysqli_query($con, $queryLeadCalls);
    if ($resultLeadCalls) {
        $row = mysqli_fetch_assoc($resultLeadCalls);
        $callCounts['leadCalls'] = $row['count']; // lead calls
    }
    
    
    
        // Query to count calls where descrip != ''
    $queryNotAttended = "SELECT COUNT(*) as count FROM teledata where tele_id = '$staff_id' AND contacted = 'no'AND (status='1' OR status='3') AND calling_date BETWEEN '$current_date' AND '$current_date'";
    // $queryNotAttended = "SELECT COUNT(*) as count FROM teledata where tele_id = '$staff_id' AND contacted = 'no'";
    $resultNotAttended = mysqli_query($con, $queryNotAttended);
    if ($resultNotAttended) {
        $row = mysqli_fetch_assoc($resultNotAttended);
        $callCounts['notAttended'] = $row['count']; // not received
    }



    // Return the counts as a JSON response
    echo json_encode($callCounts);
} else {
    echo json_encode(['error' => 'Staff not found']);
    http_response_code(404);
}

// Close connection
$con->close();
?>
