<?php
header('Content-Type: application/json');

// Get all headers
$headers = getallheaders();
$uniqueId = isset($headers['uniqueId']) ? $headers['uniqueId'] : null;

// Basic validation
if (!$uniqueId) {
    http_response_code(400);
    echo json_encode(["error" => "Missing uniqueId"]);
    exit;
}

// Database connection
$con = mysqli_connect("localhost", "csismxq9_$uniqueId", "$uniqueId$uniqueId", "csismxq9_$uniqueId");

// Check connection
if (!$con) {
    http_response_code(500);
    echo json_encode(["error" => "Database connection failed"]);
    exit;
}

// SQL query to fetch dropdown data
$sql = "SELECT a.assign_project_id, a.project_id, b.project_name 
        FROM Assign_Project a 
        INNER JOIN Project b ON a.project_id = b.project_id"; // Replace with your actual table and column names

$result = $con->query($sql);

if ($result) {
    if ($result->num_rows > 0) {
        $data = [];
        while ($row = $result->fetch_assoc()) {
            // Store both project_id and project_name in the response
            $data[] = [
                "project_id" => $row['project_id'] !== null ? $row['project_id'] : 'No Project ID Found',
                "project_name" => $row['project_name'] !== null ? $row['project_name'] : 'No Project Name Found'
            ];
        }
        echo json_encode(["success" => true, "data" => $data]);
    } else {
        echo json_encode(["success" => false, "message" => "No data found"]);
    }
} else {
    http_response_code(500);
    echo json_encode(["error" => "SQL query failed"]);
}

$con->close();
?>
