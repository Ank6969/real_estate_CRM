<?php
include("../db.php");

$json_data = file_get_contents('php://input');
$data = json_decode($json_data, true);

// Prepare insert statement
$stmt = $con->prepare("INSERT INTO f_lead (create_time, ad_id, ad_name, campaign_name, full_name, city, phone_number, email, formid) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Check duplicate by lead_id OR email OR phone
function isDuplicate($con, $email, $phone) {
    $stmt = $con->prepare("SELECT id FROM f_lead WHERE (email != '' AND email = ?) OR (phone_number != '' AND phone_number = ?) LIMIT 1");
    $stmt->bind_param("ss", $email, $phone);
    $stmt->execute();
    $stmt->store_result();
    $exists = $stmt->num_rows > 0;
    $stmt->close();
    return $exists;
}

// Helper function
function getFieldData($insight, $fieldName) {
    foreach ($insight['field_data'] as $field) {
        if ($field['name'] === $fieldName) {
            return $field['values'][0] ?? '';
        }
    }
    return '';
}

// Insert leads
foreach ($data['data'] as $row) {
    
    $lead_id       = $row['id']; // Facebook Lead ID
    $created_time  = $row['created_time'] ?? '';
    $ad_id         = $row['ad_id'] ?? '';
    $ad_name       = $row['ad_name'] ?? '';
    $campaign_name = $row['campaign_name'] ?? '';
    $formid        = $row['form_id'] ?? '';
    
    $full_name     = getFieldData($row, 'full_name');
    $city          = getFieldData($row, 'city');
    $phone_number  = getFieldData($row, 'phone_number');
    $email         = getFieldData($row, 'email');

    // Duplicate check
    if (!isDuplicate($con, $email, $phone_number)) {
        
        $stmt->bind_param("sssssssss", $created_time, $ad_id, $ad_name, $campaign_name, $full_name, $city, $phone_number, $email, $formid);
        
        $stmt->execute();
    }
}

$stmt->close();
$con->close();

echo json_encode(['status' => 'success']);
