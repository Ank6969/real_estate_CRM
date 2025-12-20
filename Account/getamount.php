<?php
include('../db.php');

// Check if the 'month' parameter is set
if (isset($_GET['month'])) {
    $weekStart = ['1', '8', '15', '22', '29'];
    $weekEnd = ['7', '14', '21', '28', '31'];
    $selectedMonth = $_GET['month'];
    $Project = $_GET['project'];
    
    // Extract month and year from the selected value
    list($month, $year) = explode('-', $selectedMonth);
    
    // Initialize an array to store weekly earnings
    $weeklyData = [];
    $totalEarnings = 0; // To store the total earnings for the month
    
    // Loop through the weeks (5 weeks max)
    for ($i = 0; $i < 5; $i++) {
        // if ($i == 4) {
        //     // Get earnings for the entire month for the last week
        //     $sql = "SELECT SUM(pay) AS total FROM payment WHERE MONTH(date) = '$month' AND YEAR(date) = '$year' AND status = '1' AND proid='$Project'";
        // } else {
            // Get earnings for the specific week
            $sql = "SELECT SUM(pay) AS total FROM payment WHERE DAY(date) BETWEEN {$weekStart[$i]} AND {$weekEnd[$i]} AND MONTH(date) = '$month' AND YEAR(date) = '$year' AND status = '1' AND proid='$Project'";
        // }
        
        // Execute the query and fetch the result
        $result = $con->query($sql);
        
        if ($result) {
            $row = $result->fetch_assoc();
            $weekEarning = $row['total'] !== null ? $row['total'] : 0; // Add 0 if no data found
            $weeklyData[] = $weekEarning;
            $totalEarnings += $weekEarning; // Add weekly earnings to total
        } else {
            // Handle query failure
            $weeklyData[] = 0;
        }
    }
    
    // Add the total earnings to the response
    $weeklyData[] = $totalEarnings;
    
    // Encode the data as JSON and output it
    echo json_encode($weeklyData);
    
    // Close the database connection
    $con->close();
} else {
    // Return an error if 'month' parameter is not set
    echo json_encode(['error' => 'Month parameter not set.']);
}
?>
