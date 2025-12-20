<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = 'localhost';
$username = 'csismxq9_renttpe';
$password = 'mU=Q7ughIf2w';
$database = 'csismxq9_renttpe';

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data
    $name = $_POST['name'];
    $business_name = $_POST['business_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];

    // Insert client data into the clients table
    $sql = "INSERT INTO clients (name, business_name, email, phone, latitude, longitude) VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $name, $business_name, $email, $phone, $latitude, $longitude);

    if ($stmt->execute()) {
        $client_id = $stmt->insert_id; // Get the last inserted client ID

        // Handle image uploads
        if (isset($_FILES['visitimage']) && $_FILES['visitimage']['error'][0] == 0) {
            $upload_dir = 'uploads/'; // Directory to store uploaded images

            // Check if the upload directory exists, if not, create it
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0777, true);
            }

            // Check if multiple files were uploaded or a single file
            if (is_array($_FILES['visitimage']['name'])) {
                // Handle multiple files upload
                foreach ($_FILES['visitimage']['name'] as $key => $image_name) {
                    $image_tmp_name = $_FILES['visitimage']['tmp_name'][$key];
                    $image_type = $_FILES['visitimage']['type'][$key];
                    $image_size = $_FILES['visitimage']['size'][$key];
                    $image_error = $_FILES['visitimage']['error'][$key];

                    if ($image_error == 0) {
                        // Generate a unique filename to avoid overwriting
                        $new_image_name = uniqid('', true) . '-' . basename($image_name);
                        $image_path = $upload_dir . $new_image_name;

                        // Move the uploaded image to the uploads directory
                        if (move_uploaded_file($image_tmp_name, $image_path)) {
                            // Insert image path into client_images table
                            $img_sql = "INSERT INTO client_images (client_id, image_path) VALUES (?, ?)";
                            $img_stmt = $conn->prepare($img_sql);
                            $img_stmt->bind_param("is", $client_id, $image_path);
                            $img_stmt->execute();
                        } else {
                            echo "Error uploading image: $image_name";
                        }
                    }
                }
            } else {
                // Handle single file upload
                $image_name = $_FILES['visitimage']['name'];
                $image_tmp_name = $_FILES['visitimage']['tmp_name'];
                $image_type = $_FILES['visitimage']['type'];
                $image_size = $_FILES['visitimage']['size'];
                $image_error = $_FILES['visitimage']['error'];

                if ($image_error == 0) {
                    // Generate a unique filename to avoid overwriting
                    $new_image_name = uniqid('', true) . '-' . basename($image_name);
                    $image_path = $upload_dir . $new_image_name;

                    // Move the uploaded image to the uploads directory
                    if (move_uploaded_file($image_tmp_name, $image_path)) {
                        // Insert image path into client_images table
                        $img_sql = "INSERT INTO client_images (client_id, image_path) VALUES (?, ?)";
                        $img_stmt = $conn->prepare($img_sql);
                        $img_stmt->bind_param("is", $client_id, $image_path);
                        $img_stmt->execute();
                    } else {
                        echo "Error uploading image: $image_name";
                    }
                }
            }
        }

        header("Location: NewClient.php?status=success");
        exit;
    } else {
        header("Location: NewClient.php?status=error");
        exit;
    }
    
    

    $stmt->close();
}

$conn->close();
?>
