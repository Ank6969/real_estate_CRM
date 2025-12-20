<?php
$con = mysqli_connect('localhost', 'csismxq9_2447BD99', '2447BD992447BD99', 'csismxq9_2447BD99');

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Only POST allowed
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["status" => false, "message" => "POST only"]);
    exit;
}

$name   = $_POST['name'] ?? '';
$email  = $_POST['email'] ?? '';
$number = $_POST['number'] ?? '';

if ($name == '' || $email == '' || $number == '') {
    echo json_encode(["status" => false, "message" => "Missing fields"]);
    exit;
}

$date = date('Y-m-d H:i:s');

$stmt = $con->prepare(
    "INSERT INTO google_lead (date, name, email, number) VALUES (?, ?, ?, ?)"
);

if (!$stmt) {
    echo json_encode(["status" => false, "message" => "Prepare failed"]);
    exit;
}

$stmt->bind_param("ssss", $date, $name, $email, $number);

$result = $stmt->execute();

echo json_encode(["status" => $result]);

$stmt->close();
$con->close();
