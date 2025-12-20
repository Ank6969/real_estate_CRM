<?php
// Enable error reporting for debugging
// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

// Include the database connection file
include("db.php");

// Get the ID from the POST request
$id = $_POST['id'];

// Initialize an array to hold the response
$response = array();

if (isset($id) && !empty($id)) {
    // Prepare the SQL query to fetch details from the callbackdetails table
    $stmt = $con->prepare("SELECT Teledata_id, calling_date, remark, descrip FROM Callback_details WHERE Teledata_id = ?");
    $stmt->bind_param("i", $id);

    // Execute the query
    if ($stmt->execute()) {
        // Get the result of the query
        $result = $stmt->get_result();

        // Check if any rows were returned
        if ($result->num_rows > 0) {
            // Fetch all rows as an associative array
            while ($row = $result->fetch_assoc()) {
                $response[] = $row;
            }
        } else {
            // No rows found for the provided ID
            $response['error'] = "No details found for the provided ID.";
        }

        // Free the result set
        $result->free();
    } else {
        // Error executing the query
        $response['error'] = "Error executing query.";
    }

    // Close the statement
    $stmt->close();
} else {
    // ID is not set or is empty
    $response['error'] = "Invalid ID.";
}

// Close the database connection
$con->close();

// Set the Content-Type header to application/json
header('Content-Type: application/json');

// Output the response in JSON format
echo json_encode($response);
?>
