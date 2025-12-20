<?php
/*// Database connection
$servername = "";
$username = "realgblm_demouser"; // Change this as per your database credentials
$password = "oK4-%6wOQl3F"; // Change this as per your database credentials
$dbname = "realgblm_demo"; // Change this to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to generate a unique code
function generateUniqueID($length = 8) {
    return strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, $length));
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $business_name = $_POST['business_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $current_date = $_POST['current_date'];
    $expiry_date = $_POST['expiry_date'];

    // Generate unique ID for the client
    $unique_id = generateUniqueID();  // Generate an 8-character unique ID
    
    // cPanel and Database credentials
    $cpanelUser    = 'realgblm';
    $cpanelDomain = 'csismgroup.co.in';
    $apiToken = 'RC4EHKC5AQGPXR7BFD36SVW4A7TDIDH3';
    $dbName = 'realgblm_'.$unique_id;
    $dbUser    = 'realgblm_'.$unique_id;
    $dbPassword = $unique_id.$unique_id;
    $mysqlHost = 'localhost';

    // Prepare an SQL statement to insert the data
    $sql = "INSERT INTO clients (unique_id, name, business_name, email, phone, created_date, expiry_date, DBusername, DBpassword, DBname, cstatus)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '2')";

    // Prepare and bind the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $unique_id, $name, $business_name, $email, $phone, $current_date, $expiry_date, $dbUser, $dbPassword, $dbName);

    // Execute the statement
    if ($stmt->execute()) {
        echo "New client registered successfully with Unique ID: " . $unique_id . "<br>";
        
        // Function to make UAPI requests
        function callUapi($module, $action, $params = []) {
            global $cpanelUser , $apiToken, $cpanelDomain;

            $url = "https://$cpanelDomain:2083/execute/$module/$action";
            if (!empty($params)) {
                $url .= '?' . http_build_query($params);
            }

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                "Authorization: cpanel $cpanelUser:$apiToken"
            ]);

            $response = curl_exec($curl);
            if ($response === false) {
                die("cURL error: " . curl_error($curl));
            }
            curl_close($curl);

            $decodedResponse = json_decode($response, true);
            if (isset($decodedResponse['status']) && $decodedResponse['status'] != 1) {
                die("API Error: " . implode(', ', $decodedResponse['errors']) . "\n");
            }

            return $decodedResponse;
        }

        // Step 1: Create Database
        callUapi('Mysql', 'create_database', ['name' => $dbName]);

        // Step 2: Create User
        callUapi('Mysql', 'create_user', ['name' => $dbUser, 'password' => $dbPassword]);

        // Step 3: Grant privileges to the user
        callUapi('Mysql', 'set_privileges_on_database', [
            'user' => $dbUser,
            'database' => $dbName,
            'privileges' => 'ALL'
        ]);

        // Step 4: Create a sample table
        $tableName = 'sample_table';
        $sqlCreateTable = "CREATE TABLE $tableName (
            id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(30) NOT NULL,
            email VARCHAR(50),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";
        
        // Debugging output for SQL query
        echo "SQL Query for table creation: $sqlCreateTable <br>";

        

        // Function to execute SQL queries
        function executeSql($sql) {
            global $mysqlHost, $dbName, $dbUser, $dbPassword;

            // Create a connection
            $conn = new mysqli($mysqlHost, $dbUser, $dbPassword);

            // Check connection
            if ($conn->connect_error) {
                die("Connection failed: " . $conn->connect_error);
            }

            // Select the newly created database explicitly
            if (!$conn->select_db($dbName)) {
                die("Error selecting database: " . $conn->error);
            }

            // Debugging output for connection
            echo "Connected to database: $dbName with user: $dbUser<br>";

            // Execute the SQL query
            if ($conn->query($sql) === TRUE) {
                echo "Table created successfully.<br>";
            } else {
                echo "Error creating table: " . $conn->error . "<br>";
            }

            // Close the connection
            $conn->close();
        }
        
        // Execute the SQL query using the `executeSql()` function
        executeSql($sqlCreateTable);

    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}*/


?>

<?php
// Database connection
$servername = "localhost";
$username = "csismxq9_crm"; // Change this as per your database credentials
$password = "Nwl_6!GL-*Ik"; // Change this as per your database credentials
$dbname = "csismxq9_crm"; // Change this to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Function to generate a unique code
function generateUniqueID($length = 8) {
    return strtoupper(substr(md5(uniqid(mt_rand(), true)), 0, $length));
}

// Function to import an SQL file
function importSQLFile($dbHost, $dbUser, $dbPass, $dbName, $filePath) {
    // Create a new connection to the newly created database
    $conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Read the SQL file
    $sqlContent = file_get_contents($filePath);

    // Debugging output for SQL import
    echo "SQL file content: " . substr($sqlContent, 0, 100) . "...<br>"; // Output first 100 characters for debugging

    // Execute the SQL content
    if ($conn->multi_query($sqlContent)) {
        do {
            /* store first result set */
            if ($result = $conn->store_result()) {
                $result->free();
            }
        } while ($conn->next_result());

        echo "SQL file imported successfully.<br>";
    } else {
        echo "Error importing SQL file: " . $conn->error . "<br>";
    }

    // Close the connection
    $conn->close();
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $business_name = $_POST['business_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $current_date = $_POST['current_date'];
    $expiry_date = $_POST['expiry_date'];

    // Generate unique ID for the client
    $unique_id = generateUniqueID();  // Generate an 8-character unique ID
    
    // cPanel and Database credentials
    $cpanelUser    = 'csismxq9';
    $cpanelDomain = 'realgrow.in';
    $apiToken = '7677NV1IQM9DVSMKIZRY2I9BMRGDTL7M';
    $dbName = 'csismxq9_'.$unique_id;
    $dbUser    = 'csismxq9_'.$unique_id;
    $dbPassword = $unique_id.$unique_id;
    $mysqlHost = 'localhost';

    // Prepare an SQL statement to insert the data
    $sql = "INSERT INTO clients (unique_id, name, business_name, email, phone, created_date, expiry_date, DBusername, DBpassword, DBname, cstatus)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, '2')";

    // Prepare and bind the statement
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssssssss", $unique_id, $name, $business_name, $email, $phone, $current_date, $expiry_date, $dbUser, $dbPassword, $dbName);

    // Execute the statement
    if ($stmt->execute()) {
        echo "New client registered successfully with Unique ID: " . $unique_id . "<br>";

        // Prepare the email
        $to = "rohitsolanki@csismtechnologies.com";
        $subject = "New Client Registration - Unique ID: $unique_id";

        // Construct the link with the unique ID
        $currentServer = "http://" . $_SERVER['SERVER_NAME'];
        $uniqueLink = $currentServer . "/index.php?uid=" . $unique_id; // Change 'path_to_your_page' to the actual page

        // Create the email message with all the details
        $message = "A new client has been registered with the following details:\n\n";
        $message .= "Unique ID: $unique_id\n";
        $message .= "Name: $name\n";
        $message .= "Business Name: $business_name\n";
        $message .= "Email: $email\n";
        $message .= "Phone: $phone\n";
        $message .= "Registration Date: $current_date\n";
        $message .= "Expiry Date: $expiry_date\n\n";
        $message .= "Database Credentials:\n";
        $message .= "Database Name: $dbName\n";
        $message .= "Database User: $dbUser\n";
        $message .= "Database Password: $dbPassword\n\n";
        $message .= "Access Link: $uniqueLink\n\n";
        $message .= "Please check the database for more details.";

        // Set the headers
        $headers = "From: RealGrow Support <support@realgrow.in>\r\n"; // Replace with your domain

        // Send the email
        if (mail($to, $subject, $message, $headers)) {
            echo "Email sent successfully.<br>";
        } else {
            echo "Failed to send the email.<br>";
        }

        // Function to make UAPI requests
        function callUapi($module, $action, $params = []) {
            global $cpanelUser , $apiToken, $cpanelDomain;

            $url = "https://$cpanelDomain:2083/execute/$module/$action";
            if (!empty($params)) {
                $url .= '?' . http_build_query($params);
            }

            $curl = curl_init();
            curl_setopt($curl, CURLOPT_URL, $url);
            curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
            curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($curl, CURLOPT_HTTPHEADER, [
                "Authorization: cpanel $cpanelUser:$apiToken"
            ]);

            $response = curl_exec($curl);
            if ($response === false) {
                die("cURL error: " . curl_error($curl));
            }
            curl_close($curl);

            $decodedResponse = json_decode($response, true);
            if (isset($decodedResponse['status']) && $decodedResponse['status'] != 1) {
                die("API Error: " . implode(', ', $decodedResponse['errors']) . "\n");
            }

            return $decodedResponse;
        }

        // Step 1: Create Database
        callUapi('Mysql', 'create_database', ['name' => $dbName]);

        // Step 2: Create User
        callUapi('Mysql', 'create_user', ['name' => $dbUser, 'password' => $dbPassword]);

        // Step 3: Grant privileges to the user
        callUapi('Mysql', 'set_privileges_on_database', [
            'user' => $dbUser,
            'database' => $dbName,
            'privileges' => 'ALL'
        ]);

        // Path to your SQL import file
        $sqlFilePath = 'csismxq9_realgrow.sql'; // Change this to your actual file path

        // Import the SQL file into the newly created database
        importSQLFile($mysqlHost, $dbUser, $dbPassword, $dbName, $sqlFilePath);
        
         echo "<script>
        alert('New client registered successfully with Unique ID: " . $unique_id . "');
        window.location.href = document.referrer; // Redirects to the previous page
    </script>";

    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>


