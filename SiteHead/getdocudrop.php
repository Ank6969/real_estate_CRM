<?php
include("../db.php");

$return = array();
$id2 = $_POST['id2'];

// Fetch availability status from inventery table
$sql_status = "SELECT availability FROM inventery WHERE book_id = ?";
$stmt = mysqli_prepare($con, $sql_status);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $id2);
    mysqli_stmt_execute($stmt);
    $result_status = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result_status)) {
        $return[] = $row;
    }

    mysqli_stmt_close($stmt);
}

header('Content-Type: application/json');
echo json_encode($return);
mysqli_close($con);
?>
