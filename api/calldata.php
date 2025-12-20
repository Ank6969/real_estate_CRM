<?php
header("Content-Type: application/json");

$headers = getallheaders();
$token = isset($headers['TOKEN_KEY']) ? $headers['TOKEN_KEY'] : null;
$username = isset($headers['username']) ? $headers['username'] : null;
$uniqueId = isset($headers['uniqueId']) ? $headers['uniqueId'] : null;
$type = isset($headers['type']) ? $headers['type'] : null;
$startDate = isset($headers['start_date']) ? $headers['start_date'] : '';
$endDate = isset($headers['end_date']) ? $headers['end_date'] : '';

date_default_timezone_set('Asia/Kolkata');
$current_date = date('Y-m-d');
$current_time = date('h:i A');
$current_time = trim($current_time); // Remove invisible characters

// Basic validation
if (!$uniqueId) {
    http_response_code(400);
    echo json_encode(["error" => "Missing uniqueId"]);
    exit;
}

$con = mysqli_connect("localhost","csismxq9_$uniqueId","$uniqueId$uniqueId","csismxq9_$uniqueId");
// Ensure you have both token and username


// Ensure both token and username are present
if (!$token || !$username) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}


// Fetch staff_id based on username
$query = "SELECT staff_id FROM Staff WHERE username = ?";
$stmt = $con->prepare($query);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if($type == 'totalcalls'){
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $staff_id = $row['staff_id'];

    // Fetch call details based on staff_id
    // $query2 = "SELECT name, id, cdate, ftime, number, Callduration, remark FROM teledata WHERE tele_id = ? AND contacted != '' AND status='1' AND cdate BETWEEN '$startDate' AND '$endDate'";
    $query2 = "SELECT name, a.id as tid, b.calling_date, calling_time, number, Call_duration, b.descrip as discription, b.contacted as contac, tele_id, b.remark as allremark FROM teledata a inner join 
                Callback_details b on a.id=b.Teledata_id WHERE a.tele_id =? AND a.contacted != '' AND a.descrip != '' AND (a.status='1' OR a.status='3') AND b.calling_date BETWEEN '$startDate' AND '$endDate'";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("i", $staff_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $callDetailsList = array();

    // if ($result2->num_rows > 0) {
        while ($row2 = $result2->fetch_assoc()) {
            $callDetails = array(
                "id"  => $row2["tid"],
                "date" => $row2["calling_date"],
                "time" => $row2["calling_time"],
                "mobileNumber" => $row2["number"],
                "callDuration" => $row2["Call_duration"],
                "descrip" => $row2["discription"],
                "name" => $row2["name"],
                "remark" => $row2["allremark"],
            );
            $callDetailsList[] = $callDetails;
        }
        echo json_encode($callDetailsList);
    // } else {
    //     // http_response_code(404); // Not Found
    //     echo json_encode(array("message" => "No call data found for the provided username."));
    // }
} else {
    http_response_code(404); // Not Found
    echo json_encode(array("message" => "Username not found."));
}
}else if($type == 'upcomingfollowup'){
    if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $staff_id = $row['staff_id'];

    // Fetch call details based on staff_id
    $query2 = $query2 = "SELECT name, id, cdate, fdate, ftime, number, Callduration, lead, descrip FROM teledata WHERE tele_id = ? AND descrip = 'Callback' AND (status='1' OR status='3') AND fdate > CURRENT_DATE";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("i", $staff_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $callDetailsList = array();

    // if ($result2->num_rows > 0) {
        while ($row2 = $result2->fetch_assoc()) {
            $callDetails = array(
                "id"  => $row2["id"],
                "date" => $row2["fdate"],
                "time" => $row2["ftime"],
                "mobileNumber" => $row2["number"],
                "callDuration" => $row2["Callduration"],
                "name" => $row2["name"]
            );
            $callDetailsList[] = $callDetails;
        }
        echo json_encode($callDetailsList);
    // } else {
    //     // http_response_code(404); // Not Found
    //     echo json_encode(array("message" => "No call data found for the provided username."));
    // }
} else {
    http_response_code(404); // Not Found
    echo json_encode(array("message" => "Username not found."));
}
}else if($type == 'lead'){
    if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $staff_id = $row['staff_id'];

    // Fetch call details based on staff_id
    $query2 = $query2 = "SELECT * FROM teledata a INNER join Customer_Details b on a.id=b.Teledata_id WHERE a.tele_id = ? AND a.descrip = 'Lead' AND (a.status='1' OR a.status='3') AND b.status='2'";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("i", $staff_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $callDetailsList = array();

    // if ($result2->num_rows > 0) {
        while ($row2 = $result2->fetch_assoc()) {
            $callDetails = array(
                "id"  => $row2["Teledata_id"],
                "date" => $row2["visit_date"],
                "time" => $row2["visit_time"],
                "mobileNumber" => $row2["number"],
                "name" => $row2["name"]
                // "callDuration" => $row2["Callduration"]
            );
            $callDetailsList[] = $callDetails;
        }
        echo json_encode($callDetailsList);
    // } else {
    //     // http_response_code(404); // Not Found
    //     echo json_encode(array("message" => "No call data found for the provided username."));
    // }
} else {
    http_response_code(404); // Not Found
    echo json_encode(array("message" => "Username not found."));
}
}else if($type == 'notattended'){
    if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $staff_id = $row['staff_id'];

    // Fetch call details based on staff_id
    $query2 = $query2 = "SELECT name, id, cdate, ftime, number, Callduration, contacted, lead FROM teledata WHERE tele_id = ? AND (status='1' OR status='3') AND contacted = 'no'";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("i", $staff_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $callDetailsList = array();

    // if ($result2->num_rows > 0) {
        while ($row2 = $result2->fetch_assoc()) {
            $callDetails = array(
                "id"  => $row2["id"],
                "date" => $row2["cdate"],
                "time" => $row2["ftime"],
                "mobileNumber" => $row2["number"],
                "callDuration" => $row2["Callduration"],
                "name" => $row2["name"]
            );
            $callDetailsList[] = $callDetails;
        }
        echo json_encode($callDetailsList);
    // } else {
    //     // http_response_code(404); // Not Found
    //     echo json_encode(array("message" => "No call data found for the provided username."));
    // }
} else {
    http_response_code(404); // Not Found
    echo json_encode(array("message" => "Username not found."));
}
}else if($type == 'followuplead'){
    if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $staff_id = $row['staff_id'];

    // Fetch call details based on staff_id
    $query2 = "SELECT name, id, fdate, ftime, number, Callduration, descrip FROM teledata WHERE tele_id = ? AND descrip = 'Callback' AND fdate = '$current_date' 
                          AND STR_TO_DATE(ftime, '%h:%i %p') > STR_TO_DATE('$current_time', '%h:%i %p')";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("i", $staff_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $callDetailsList = array();

    // if ($result2->num_rows > 0) {
        while ($row2 = $result2->fetch_assoc()) {
            $callDetails = array(
                "id"  => $row2["id"],
                "date" => $row2["fdate"],
                "time" => $row2["ftime"],
                "mobileNumber" => $row2["number"],
                "callDuration" => $row2["Callduration"],
                "name" => $row2["name"]
            );
            $callDetailsList[] = $callDetails;
        }
        echo json_encode($callDetailsList);
    // } else {
    //     // http_response_code(404); // Not Found
    //     echo json_encode(array("message" => "No call data found for the provided username."));
    // }
} else {
    http_response_code(404); // Not Found
    echo json_encode(array("message" => "Username not found."));
}
}else if($type == 'missedfollowup'){
    if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $staff_id = $row['staff_id'];

    // Fetch call details based on staff_id
    $query2 = "SELECT name, id, fdate, ftime, number, Callduration, descrip FROM teledata WHERE tele_id = ? AND descrip = 'Callback' AND ((fdate < '$current_date') OR (fdate = '$current_date' AND STR_TO_DATE(ftime, '%h:%i %p') < STR_TO_DATE('$current_time', '%h:%i %p')))";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("i", $staff_id);
    $stmt2->execute();
    $result2 = $stmt2->get_result();

    $callDetailsList = array();

    // if ($result2->num_rows > 0) {
        while ($row2 = $result2->fetch_assoc()) {
            $callDetails = array(
                "id"  => $row2["id"],
                "date" => $row2["fdate"],
                "time" => $row2["ftime"],
                "mobileNumber" => $row2["number"],
                "callDuration" => $row2["Callduration"],
                "name" => $row2["name"]
            );
            $callDetailsList[] = $callDetails;
        }
        echo json_encode($callDetailsList);
    // } else {
    //     // http_response_code(404); // Not Found
    //     echo json_encode(array("message" => "No call data found for the provided username."));
    // }
} else {
    http_response_code(404); // Not Found
    echo json_encode(array("message" => "Username not found."));
}
}else{
      http_response_code(404); // Not Found
    echo json_encode(array("message" => "Type not found."));
}
// Close database connection
$stmt2->close();
$stmt->close();
$con->close();
?>
