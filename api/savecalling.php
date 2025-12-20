<?php
include("db.php");

// Retrieve POST data
$data = json_decode(file_get_contents('php://input'), true);
$current_date = date('Y-m-d'); // Get the current date in 'YYYY-MM-DD' format
$current_time = date('h:i A'); // Current time in 'HH:MM AM/PM' format

if ($data) {
        $excel = $data['excel'] ?? '';
        $telecaller_name = $data['telecaller_name'] ?? '';
        $mobile = $data['mobile'] ?? '';
        $contacted = $data['contacted'] ?? '';
        $disposition_yes = $data['disposition_yes'] ?? '';
        $customer_first_name = $data['customer_first_name'] ?? '';
        $remark = $data['remark'] ?? '';
        $callback_date = $data['callback_date'] ?? '';
        $callback_time = $data['callback_time'] ?? '';
        $telecaller_id = $data['telecaller_id'] ?? '';
        $visitdate = $data['visitdate'] ?? '';
        $visitime = $data['visitime'] ?? '';
        $purposebuy = $data['purposebuy'] ?? '';
        $cpname = $data['cp_name'] ?? '';
        $projectids = $data['project_id'] ?? '';
        
        $projectid = $data['projectid'] ?? '';
        
        $callduration = $data['callduration'] ?? '';
        $configuration = $data['configuration'] ?? '';
        $cpid = $data['cp_id'] ?? '';
        $sourceid =$data['source_id'] ?? '';
      
        $label = $data['label'] ?? 'no';
        $sheet = '0';
        $scall = '1';
        $status = '1';
        $fromex = 'manual';
    
        if ($con->connect_error) {
            error_log("Database connection failed: " . $con->connect_error);
            echo json_encode(["success" => false, "message" => "Database connection failed: " . $con->connect_error]);
            exit;
        }
    
    
    // Get telecaller name
    $query2 = "SELECT fullname, staff_id FROM Staff WHERE username = ?";
    $stmt2 = $con->prepare($query2);
    $stmt2->bind_param("s", $telecaller_name);
    $stmt2->execute();
    $result2 = $stmt2->get_result();
    if ($result2->num_rows > 0) {
        $row = $result2->fetch_assoc();
        $telename = $row['fullname'];
        $telecaller_id = $row['staff_id'];
        $stmt2->close();
    } else {
        $query3 = "SELECT fullname FROM Staff WHERE staff_id = ?";
        $stmt3 = $con->prepare($query3);
        $stmt3->bind_param("s", $telecaller_id);
        $stmt3->execute();
        $result3 = $stmt3->get_result();
        if ($result3->num_rows > 0) {
            $row = $result3->fetch_assoc();
            $telename = $row['fullname'];
            $stmt3->close();
        } else {
            echo json_encode(["success" => false, "message" => "Telecaller not found"]);
            exit;
        }
    }
    
    // Check if the record exists in teledata table
    $checkQuery = "SELECT id, number FROM teledata WHERE id = ? AND number = ? ORDER BY id DESC LIMIT 1";
    $checkStmt = $con->prepare($checkQuery);
    // Bind parameters ('i' for integer, 's' for string)
    $checkStmt->bind_param("is", $excel, $mobile);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();
    $checkStmt->close(); // Close the check statement after use
    
    // If record exists, update it; otherwise, insert
    if ($checkResult->num_rows > 0) {
        // Record exists, proceed with update
        $stmt = $con->prepare("
            UPDATE teledata
            SET 
                calling_date = ?, 
                name = ?, 
                number = ?, 
                contacted = ?, 
                Callduration = ?, 
                descrip = ?, 
                remark = ?, 
                fdate = ?, 
                ftime = ?, 
                lead = ?
            WHERE 
                id = ?
        ");
    
        // Bind parameters for update
        $stmt->bind_param(
            "ssssssssssi", 
            $current_date, $customer_first_name, $mobile, $contacted, 
            $callduration, $disposition_yes, $remark, $callback_date, 
            $callback_time, $label, $excel
        );
    
        if ($stmt->execute()) {
            echo json_encode(["success" => true, "message" => "Record updated successfully."]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to update record."]);
        }
        
        // $stmt->close(); // Close the statement after use
    } else {
        
    // Check if record already exists by querying a unique field
    $check_stmt = $con->prepare("SELECT id FROM teledata WHERE number = ? AND tele_id = ? LIMIT 1");
    $check_stmt->bind_param("ss", $mobile, $telecaller_id);
    $check_stmt->execute();
    $check_stmt->store_result();
    
    if ($check_stmt->num_rows > 0) {
        // Record already exists
        $check_stmt->bind_result($existing_id);
        $check_stmt->fetch();
        echo json_encode(["success" => false, "message" => "Record already exists.", "existing_id" => $existing_id]);
    } else {
        // Record doesn't exist, proceed with insert
        $stmt = $con->prepare("
            INSERT INTO teledata (project, cdate, calling_date, name, number, tele_id, fromex, status, contacted, Callduration, descrip, remark, fdate, ftime, sheet, lead, scall, id)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
    
        $stmt->bind_param(
            "sssssssssssssssssi", 
            $projectids, $current_date, $current_date, $customer_first_name, 
            $mobile, $telecaller_id, $cpname, $status, $contacted, 
            $callduration, $disposition_yes, $remark, $callback_date, 
            $callback_time, $sheet, $label, $scall, $excel
        );
    
        if ($stmt->execute()) {
            // Fetch the last inserted ID
            $excel = $con->insert_id;
            echo json_encode(["success" => true, "message" => "Record inserted successfully.", "inserted_id" => $excel]);
        } else {
            echo json_encode(["success" => false, "message" => "Failed to insert record."]);
        }
    }
    $check_stmt->close();
        // $stmt->close(); // Close the statement after use
    }
    
    // echo json_encode(["success" => true, "message" => "Operation completed successfully."]);
        // Execute the statement and check for errors
        // if ($stmt->execute()) {
            // Get the ID of the newly inserted record
           
          
           
           
            // Prepare the second insert query for 'Lead' or 'Callback'
            if ($disposition_yes != '' && $disposition_yes != 'Callback' && $disposition_yes != 'Lead') {
                
                
                // Fetch the updated teledata row for Callback
                $query6 = "SELECT * FROM teledata WHERE id='$excel'";
                $result6 = mysqli_query($con, $query6);
    
                if ($result6 && mysqli_num_rows($result6) > 0) {
                    $row6 = mysqli_fetch_assoc($result6);
                    $teledataid = $row6['id'];
                    $callduration = $row6['Callduration'];
                    $descrip = $row6['descrip'];
                    $contacted = $row6['contacted'];
    
                    // Insert into Callback_details table
                    $query_insert2 = "INSERT INTO Callback_details (Teledata_id, calling_date, calling_time, Call_duration, descrip, contacted, remark, status) 
                                     VALUES ('$teledataid', '$current_date', '$current_time', '$callduration', '$descrip', '$contacted', '$remark', '1')";
                    $result_insert2 = mysqli_query($con, $query_insert2);
    
                    if ($result_insert2) {
                        echo json_encode(["success" => true, "message" => "Callback data inserted successfully"]);
                    } else {
                        echo json_encode(["success" => false, "message" => "Error in second query: " . mysqli_error($con)]);
                    }
                } else {
                    echo json_encode(["success" => false, "message" => "Failed to fetch updated teledata ID"]);
                }
                
                
            } else if ($disposition_yes == 'Callback') {
                
                
                
                // Fetch the updated teledata row for Callback
                $query5 = "SELECT * FROM teledata WHERE id='$excel'";
                $result5 = mysqli_query($con, $query5);
    
                if ($result5 && mysqli_num_rows($result5) > 0) {
                    $row = mysqli_fetch_assoc($result5);
                    $teledataid = $row['id'];
                    $callduration = $row['Callduration'];
                    $descrip = $row['descrip'];
                    $contacted = $row['contacted'];
                    $date = $row['fdate'];
                    $time = $row['ftime'];
    
                    // Insert into Callback_details table
                    $query_insert = "INSERT INTO Callback_details (Teledata_id, calling_date, calling_time, Call_duration, descrip, contacted, remark, date, time, status) 
                                     VALUES ('$teledataid', '$current_date', '$current_time', '$callduration', '$descrip', '$contacted', '$remark', '$date', '$time', '1')";
                    $result_insert = mysqli_query($con, $query_insert);
    
                    if ($result_insert) {
                        echo json_encode(["success" => true, "message" => "Callback data inserted successfully"]);
                    } else {
                        echo json_encode(["success" => false, "message" => "Error in second query: " . mysqli_error($con)]);
                    }
                } else {
                    echo json_encode(["success" => false, "message" => "Failed to fetch updated teledata ID"]);
                }
                
                
            } else if ($disposition_yes == 'Lead') {
                
                
                       $query6 = "SELECT * FROM teledata WHERE id='$excel'";
                       $result6 = mysqli_query($con, $query6);
            
                if ($result6 && mysqli_num_rows($result6) > 0) {
                    $row = mysqli_fetch_assoc($result6);
                    $teledataid = $row['id'];
            
                // Check if the entry already exists in Customer_Details
                $check_query = "SELECT * FROM Customer_Details WHERE Teledata_id=?";
                $check_stmt = $con->prepare($check_query);
                if ($check_stmt === false) {
                    error_log("Failed to prepare check statement: " . $con->error);
                    echo json_encode(["success" => false, "message" => "Failed to prepare check statement: " . $con->error]);
                    exit;
                }
                $check_stmt->bind_param("s", $teledataid);
                $check_stmt->execute();
                $check_result = $check_stmt->get_result();
            
                if ($check_result && $check_result->num_rows > 0) {
                    // Entry already exists
                   $update_query = "UPDATE Customer_Details SET visit_date=?, visit_time=?, customervisit=?, fname=?, mobile=?, configur=?, buyingpurpose=?, visit=?, visitname=?, projectid=?, cpid=?, sourceid=?, teleid=?, status=? WHERE Teledata_id=?";
                    $update_stmt = $con->prepare($update_query);
                    if ($update_stmt === false) {
                        error_log("Failed to prepare update statement: " . $con->error);
                        echo json_encode(["success" => false, "message" => "Failed to prepare update statement: " . $con->error]);
                        exit;
                    }
                       $customervisit = "televisit";
                    $visit = "Telecaller";
                    $status = '2';
                    
                    if($projectid == '' || $projectid == null){
                        $update_stmt->bind_param("sssssssssssssss", $visitdate, $visitime, $customervisit, $customer_first_name, $mobile, $configuration, $purposebuy, $visit, $telename, $projectids, $cpid, $sourceid, $telecaller_id, $status, $teledataid);
                    }else{
                        $update_stmt->bind_param("sssssssssssssss", $visitdate, $visitime, $customervisit, $customer_first_name, $mobile, $configuration, $purposebuy, $visit, $telename, $projectid, $cpid, $sourceid, $telecaller_id, $status, $teledataid);
                    }
                    
                    // Execute the update query
                    if ($update_stmt->execute()) {
                        echo json_encode(["success" => true, "message" => "Data updated successfully"]);
                        
                         $query6 = "SELECT * FROM teledata WHERE id='$excel'";
                        $result6 = mysqli_query($con, $query6);
            
                        if ($result6 && mysqli_num_rows($result6) > 0) {
                            $row6 = mysqli_fetch_assoc($result6);
                            $teledataid = $row6['id'];
                            $callduration = $row6['Callduration'];
                            $descrip = $row6['descrip'];
                            $contacted = $row6['contacted'];
            
                            // Insert into Callback_details table
                            $query_insert2 = "INSERT INTO Callback_details (Teledata_id, calling_date, calling_time, Call_duration, descrip, contacted, remark,  date, time, status) 
                                             VALUES ('$teledataid', '$current_date', '$current_time', '$callduration', '$descrip', '$contacted', '$remark', '$visitdate', '$visitime', '1')";
                            $result_insert2 = mysqli_query($con, $query_insert2);
            
                            if ($result_insert2) {
                                echo json_encode(["success" => true, "message" => "Callback data inserted successfully"]);
                            } else {
                                echo json_encode(["success" => false, "message" => "Error in second query: " . mysqli_error($con)]);
                            }
                        } else {
                            echo json_encode(["success" => false, "message" => "Failed to fetch updated teledata ID"]);
                        }
                        
                    } else {
                        echo json_encode(["success" => false, "message" => "Error in update query: " . $update_stmt->error]);
                    }
                    $update_stmt->close();
                } else {
                    // Prepare the second query
                    $second_query = "INSERT INTO Customer_Details (Teledata_id, visit_date, visit_time, customervisit, fname, mobile, configur, buyingpurpose, visit, visitname, projectid, cpid, sourceid, teleid, status) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
                    $second_stmt = $con->prepare($second_query);
                    if ($second_stmt === false) {
                        error_log("Failed to prepare second statement: " . $con->error);
                        echo json_encode(["success" => false, "message" => "Failed to prepare second statement: " . $con->error]);
                        exit;
                    }
            
                    // Variables for binding
                    $customervisit = "televisit";
                    $visit = "Telecaller";
                    $status = '2';
                    
                    if($projectid == '' || $projectid == null){
                    // Bind parameters to the second query
                        $second_stmt->bind_param("sssssssssssssss", $teledataid, $visitdate, $visitime, $customervisit, $customer_first_name, $mobile, $configuration, $purposebuy, $visit, $telename, $projectids, $cpid, $sourceid, $telecaller_id, $status);
                    }else{
                        $second_stmt->bind_param("sssssssssssssss", $teledataid, $visitdate, $visitime, $customervisit, $customer_first_name, $mobile, $configuration, $purposebuy, $visit, $telename, $projectid, $cpid, $sourceid, $telecaller_id, $status);
                    }
                    // Execute the second insert query
                    if ($second_stmt->execute()) {
                        echo json_encode(["success" => true, "message" => "Second query executed successfully"]);
                        
                         $query10 = "SELECT * FROM teledata WHERE id='$excel'";
                        $result10 = mysqli_query($con, $query10);
            
                        if ($result10 && mysqli_num_rows($result10) > 0) {
                            $row10 = mysqli_fetch_assoc($result10);
                            $teledataid = $row10['id'];
                            $callduration = $row10['Callduration'];
                            $descrip = $row10['descrip'];
                            $contacted = $row10['contacted'];
            
                            // Insert into Callback_details table
                            $query_insert2 = "INSERT INTO Callback_details (Teledata_id, calling_date, calling_time, Call_duration, descrip, contacted, remark, date, time, status) 
                                             VALUES ('$teledataid', '$current_date', '$current_time', '$callduration', '$descrip', '$contacted', '$remark', '$visitdate', '$visitime', '1')";
                            $result_insert2 = mysqli_query($con, $query_insert2);
            
                            if ($result_insert2) {
                                echo json_encode(["success" => true, "message" => "Callback data inserted successfully"]);
                            } else {
                                echo json_encode(["success" => false, "message" => "Error in second query: " . mysqli_error($con)]);
                            }
                        } else {
                            echo json_encode(["success" => false, "message" => "Failed to fetch updated teledata ID"]);
                        }
                    } else {
                        echo json_encode(["success" => false, "message" => "Error in second query: " . $second_stmt->error]);
                    }
                    $second_stmt->close();
                }
                $check_stmt->close();
            
                        } else {
                            echo json_encode(["success" => false, "message" => "Failed to fetch updated teledata ID"]);
                        }
                    } else {
                        echo json_encode(["success" => true, "message" => "Data updated successfully"]);
                    }
                    
                    
        $stmt->close();
} else {
    error_log("No data received or invalid JSON: " . print_r($data, true));
    echo json_encode(["success" => false, "message" => "No data received or invalid JSON"]);
}

$con->close();
?>