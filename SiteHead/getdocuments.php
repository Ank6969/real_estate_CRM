<?php
include("../db.php");

$return = array();
$id2 = $_POST['id2'];

// Fetch documents from documents table
$sql_docs = "SELECT img, did FROM documents WHERE bookid = ? AND status = '1'";
$stmt = mysqli_prepare($con, $sql_docs);

if ($stmt) {
    mysqli_stmt_bind_param($stmt, 's', $id2);
    mysqli_stmt_execute($stmt);
    $result_docs = mysqli_stmt_get_result($stmt);

    while ($doc = mysqli_fetch_assoc($result_docs)) {
        $return[] = $doc;
    }

    mysqli_stmt_close($stmt);
}

header('Content-Type: application/json');
echo json_encode($return);
mysqli_close($con);
?>
