<?php
// Assuming this is your login API page: http://fortecardfintech.com/api/login
// Database connection (main)
$servername = "localhost";
$mainusername = "csismxq9_crm"; 
$mainpassword = "Nwl_6!GL-*Ik"; 
$maindbname = "csismxq9_crm"; 

// Create main connection
$conn = new mysqli($servername, $mainusername, $mainpassword, $maindbname);

// Check for connection errors
if ($conn->connect_error) {
    echo json_encode(array('success' => false, 'message' => 'Connection Failed'));
}

// Check if username and password are provided
if (isset($_POST['username']) && isset($_POST['password'])&& isset($_POST['phone'])) {
    // Retrieve username and password from the POST request
    $username = $_POST['username'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];


    $currentdate = date('Y-m-d');
    
    if (!empty($phone)) {
        $query1 = "SELECT * FROM `clients` WHERE phone = '$phone' AND expiry_date > '$currentdate'";
        $result1 = mysqli_query($conn, $query1);
    
        if (!$result1) {
            echo json_encode(array('success' => false, 'message' => 'Query failed'));
        }
    
        $rowcount = mysqli_num_rows($result1);
    
        if ($rowcount == 0) {
            echo json_encode(array('success' => false, 'message' => 'Your Demo Login has expired'));
        }
        
        // Fetch database credentials from the clients table
        $row2 = mysqli_fetch_assoc($result1);
        $dbusername = $row2['DBusername'];
        $dbpassword = $row2['DBpassword'];
        $dbname = $row2['DBname'];
        $uniqueid = $row2['unique_id'];
        
        $_SESSION['uid'] = $uniqueid;
    
        // Create secondary connection to the client-specific database
        $con = mysqli_connect($servername, $dbusername, $dbpassword, $dbname);
    
        // Check for connection errors
        if (!$con) {
           
            echo json_encode(array('success' => false, 'message' => 'Connection to client database failed'));
        }
    }

    // Prepare SQL statement to fetch user details based on username
    $sql = "SELECT * FROM Staff WHERE username = ? AND role_id='8'";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if a user with the provided username exists
    if ($result->num_rows > 0) {
        // Fetch user details
        $row = $result->fetch_assoc();
        // Verify if the password matches
        if ($password == $row['password']) {
            // Authentication successful, generate a token
            $token = generateToken();

            // Return JSON response indicating success and providing the token
            echo json_encode(array('success' => true, 'token' => $token, 'uniqueID' => $uniqueid));
        } else {
            // Password does not match, return JSON response with a failure message
            echo json_encode(array('success' => false, 'message' => 'Incorrect password'));
        }
    } else {
        // User with provided username does not exist, return JSON response with a failure message
        echo json_encode(array('success' => false, 'message' => 'User not found'));
    }

    // Close database connection
    $stmt->close();
    $con->close();
} else {
    // If username or password is not provided, return JSON response with an error message
    echo json_encode(array('success' => false, 'message' => 'Username and password are required'));
}

// Function to generate a token (you may use any secure method here)
function generateToken() {
    return md5(uniqid(rand(), true));
}
?>
