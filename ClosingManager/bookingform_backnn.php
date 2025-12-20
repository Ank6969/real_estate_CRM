<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
?>
<html>
<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://www.phptutorial.net/app/css/style.css">
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.min.css'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.10.1/dist/sweetalert2.all.min.js"></script>
    <title>Submit</title>
    <style>
        button {
          background: cornflowerblue;
          color: white;
          border: none;
          padding: 10px;
          border-radius: 8px;
          font-family: 'Lato';
          margin: 5px;
          text-transform: uppercase;
          cursor: pointer;
          outline: none;
        }
        button:hover {
          background: orange;
        }
    </style>
	</head>
</html>

<?php
include('../db.php');
    extract($_POST);
    $today = date("H:i:s"); 
    $dt1 = date('Y-m-d');
    
    // Escape all input variables
    $cpid = mysqli_real_escape_string($con, $cpid);
    $date = mysqli_real_escape_string($con, $date);
    $firstname = mysqli_real_escape_string($con, $firstname);
    $lastname = mysqli_real_escape_string($con, $lastname);
    $mobile = mysqli_real_escape_string($con, $mobile);
    $email = mysqli_real_escape_string($con, $email);
    $project_id = mysqli_real_escape_string($con, $project_id);
    $project_name = mysqli_real_escape_string($con, $project_name);
    $source_id = mysqli_real_escape_string($con, $source_id);
    $close_id = mysqli_real_escape_string($con, $close_id);
    $tele_id = mysqli_real_escape_string($con, $tele_id);
    $visitby = mysqli_real_escape_string($con, $visitby);
    $flatno = mysqli_real_escape_string($con, $flatno);
    $wing = mysqli_real_escape_string($con, $wing);
    $flareaInput = mysqli_real_escape_string($con, $flareaInput);
    $flattype = mysqli_real_escape_string($con, $flattype);
    $flatcost = mysqli_real_escape_string($con, $flatcost);
    $aadharno = mysqli_real_escape_string($con, $aadharno);
    $panno = mysqli_real_escape_string($con, $panno);
    $resaddress = mysqli_real_escape_string($con, $resaddress);
    $firstname1 = mysqli_real_escape_string($con, $firstname1);
    $lastname1 = mysqli_real_escape_string($con, $lastname1);
    $mobile3 = mysqli_real_escape_string($con, $mobile3);
    $mobile4 = mysqli_real_escape_string($con, $mobile4);
    $aadharno1 = mysqli_real_escape_string($con, $aadharno1);
    $panno2 = mysqli_real_escape_string($con, $panno2);
    $email2 = mysqli_real_escape_string($con, $email2);
    $resaddress3 = mysqli_real_escape_string($con, $resaddress3);
    $unitcost = mysqli_real_escape_string($con, $unitcost);
    $agreementvalue = mysqli_real_escape_string($con, $agreementvalue);
    $stampduty = mysqli_real_escape_string($con, $stampduty);
    $registration = mysqli_real_escape_string($con, $registration);
    $gst = mysqli_real_escape_string($con, $gst);
    $societydevlopment = mysqli_real_escape_string($con, $societydevlopment);
    $legal = mysqli_real_escape_string($con, $legal);
    $parking = mysqli_real_escape_string($con, $parking);
    $maintenance = mysqli_real_escape_string($con, $maintenance);
    $amenitiescharges = mysqli_real_escape_string($con, $amenitiescharges);
    $othercharges = mysqli_real_escape_string($con, $othercharges);
    $totalpackage = mysqli_real_escape_string($con, $totalpackage);
    $totalpackage2 = mysqli_real_escape_string($con, $totalpackage2);
    $loan = mysqli_real_escape_string($con, $loan);
    $receiveamt = mysqli_real_escape_string($con, $receiveamt);
    $token = mysqli_real_escape_string($con, $token);
    $booked = mysqli_real_escape_string($con, $booked);
    $downpay = mysqli_real_escape_string($con, $downpay);
    $fivehundred = mysqli_real_escape_string($con, $fivehundred);
    $twohundred = mysqli_real_escape_string($con, $twohundred);
    $onehundred = mysqli_real_escape_string($con, $onehundred);
    $fifty = mysqli_real_escape_string($con, $fifty);
    $account = mysqli_real_escape_string($con, $account);
    $ifcode = mysqli_real_escape_string($con, $ifcode);
    $bankname = mysqli_real_escape_string($con, $bankname);
    $cname = mysqli_real_escape_string($con, $cname);
    // $totalamts = mysqli_real_escape_string($con, $totalamts);
    $cheque = mysqli_real_escape_string($con, $cheque);
    $tm = mysqli_real_escape_string($con, $tm);
    $bkname = mysqli_real_escape_string($con, $bkname);
    $cuname = mysqli_real_escape_string($con, $cuname);
    $upiaccount = mysqli_real_escape_string($con, $upiaccount);
    $upimobile = mysqli_real_escape_string($con, $upimobile);
    
    // Process CP ID
    if(!empty($cpid)){
        if (is_numeric($cpid)) {
            $cpid1 = $cpid;
        } else {
            $cpquery = "INSERT INTO `CP_Details`(`date`,`name`,`username`,`password`,`status`)
                        VALUES('$dt1','$cpid','$cpid','$cpid','1')";
            if ($con->query($cpquery) === TRUE) {
                $cplast_id = $con->insert_id;
            }
            $cpid1 = "$cplast_id";
        }
    }
    
    // Insert Booking if submit is set
    if(isset($_POST["submit"])){
        $querycus = "INSERT INTO Customer_Details(`visit_date`,`fname`,`lname`,`mobile`,`email`,`status`)
                    VALUES ('$date','$firstname','$lastname','$mobile','$email','1')";
        if($con->query($querycus) == TRUE){
            $customer_id = $con->insert_id;
        }
        
        $query = "INSERT INTO Booking(`date`,`time`,`customer_id`,`cp_id`,`project_id`,`project_name`,`src_id`,`close_id`,`tele_id`,`visit_by`,`flat_no`,`wing`,`area_use`,`flat_type`,`flat_cost`,
                    `fname1`,`lname1`,`mobile1`,`mobile2`,`email1`,`aadhar1`,`pan1`,`address1`,
                    `fname2`,`lname2`,`mobile3`,`mobile4`,`aadhar2`,`pan2`,`email2`,`address2`,`unitcost`,`agreementvalue`,`stampduty`,`registration`,
                    `gst`,`societydevlopment`,`legal`,`Parking`,`maintenance`,`amenitiescharges`,`othercharges`,`totalpack`,`pack2`,`loan`,`rec_amt`,`token_pay`,`booked`,`downpay`,`status`)
                    VALUES ('$date','$today','$customer_id','$cpid1','$project_id','$project_name','$source_id','$close_id','$tele_id','$visitby','$flatno','$wing','$flareaInput','$flattype','$flatcost',
                    '$firstname','$lastname','$mobile','$mobile2','$email','$aadharno','$panno','$resaddress',
                    '$firstname1','$lastname1','$mobile3','$mobile4','$aadharno1','$panno2','$email2','$resaddress3','$unitcost','$agreementvalue','$stampduty','$registration',
                    '$gst','$societydevlopment','$legal','$parking','$maintenance','$amenitiescharges','$othercharges','$totalpackage','$totalpackage2','$loan','$receiveamt','$token', '$booked','$downpay','1')";
        
        if($con->query($query) == TRUE) {
            $last_id = $con->insert_id;
            $newquery = "UPDATE Customer_Details SET bookingstatus='$booked' WHERE id='$customer_id'";
            $result = mysqli_query($con, $newquery);
        } else {
            echo "Error: " .$query. "<br>" . $con->error;
        }
        
        $query6 = "INSERT INTO Amount_Pay(`cust_id`,`book_id`,`cash_500`,`cash_200`,`cash_100`,`cash_50`,
                    `neft_acc_no`,`neft_ifsc`,`neft_bank_name`,`neft_cust_name`,`neft_amount`,
                    `cheque_no`,`cheque_amount`,`cheque_bank_name`,`cheque_cust_name`,
                    `upi_id`,`upi_mobile`,`status`)
                    VALUES ('$customer_id','$last_id','$fivehundred','$twohundred','$onehundred','$fifty',
                    '$account','$ifcode','$bankname','$cname','$totalamts',
                    '$cheque','$tm','$bkname','$cuname',
                    '$upiaccount','$upimobile','1')";
        if($con->query($query6) == TRUE) { }
        
        // File Uploads
        $imgsrc1 = $imgsrc2 = $imgsrc3 = $imgsrc4 = $imgsrc5 = '';
        
        if(!empty($_FILES['aadharimage']['name'])){
            $tmpFilePath1 = $_FILES['aadharimage']['tmp_name'];
            $newFilePath1 = "uploads/proof/" . $_FILES['aadharimage']['name'];
            move_uploaded_file($tmpFilePath1, '../'.$newFilePath1);
            $imgsrc1 = 'https://'.$_SERVER['SERVER_NAME'].'/'.$newFilePath1;
        }
        
        if(!empty($_FILES['panimage']['name'])){
            $tmpFilePath2 = $_FILES['panimage']['tmp_name'];
            $newFilePath2 = "uploads/proof/" . $_FILES['panimage']['name'];
            move_uploaded_file($tmpFilePath2, '../'.$newFilePath2);
            $imgsrc2 = 'https://'.$_SERVER['SERVER_NAME'].'/'.$newFilePath2;
        }
        
        if(!empty($_FILES['aadharimage2']['name'])){
            $tmpFilePath3 = $_FILES['aadharimage2']['tmp_name'];
            $newFilePath3 = "uploads/proof/" . $_FILES['aadharimage2']['name'];
            move_uploaded_file($tmpFilePath3, '../'.$newFilePath3);
            $imgsrc3 = 'https://'.$_SERVER['SERVER_NAME'].'/'.$newFilePath3;
        }
        
        if(!empty($_FILES['panimage2']['name'])){
            $tmpFilePath4 = $_FILES['panimage2']['tmp_name'];
            $newFilePath4 = "uploads/proof/" . $_FILES['panimage2']['name'];
            move_uploaded_file($tmpFilePath4, '../'.$newFilePath4);
            $imgsrc4 = 'https://'.$_SERVER['SERVER_NAME'].'/'.$newFilePath4;
        }
        
        if(!empty($_FILES['paymentproof']['name'])){
            $tmpFilePath5 = $_FILES['paymentproof']['tmp_name'];
            $newFilePath5 = "uploads/proof/" . $_FILES['paymentproof']['name'];
            move_uploaded_file($tmpFilePath5, '../'.$newFilePath5);
            $imgsrc5 = 'https://'.$_SERVER['SERVER_NAME'].'/'.$newFilePath5;
        }
        
        $query5 = "INSERT INTO Proof(`booking_id`,`aadhar1`,`pan1`,`aadhar2`,`pan2`,`payment_proof`,`status`)
                    VALUES ('$last_id','$imgsrc1','$imgsrc2','$imgsrc3','$imgsrc4','$imgsrc5','1')";
        if($con->query($query5) == TRUE) { }
        
        $queryp = "INSERT INTO payment(`bookid`,`proid`,`date`,`pay`,`pack2`,`note`,`doc`,`thro`,`status`)
                            VALUES ('$last_id','$project_id','$date','$receiveamt','$totalpackage2','Booking','$imgsrc5','oc','1')";
        if ($con->query($queryp) === TRUE) { }
        
        $selectedFlatNos = mysqli_real_escape_string($con, $_POST['flatno']);
        $update = "UPDATE inventery SET availability='$booked', cust_id='$customer_id', book_id='$last_id' WHERE building='$project_id' AND wing='$wing' AND flat IN ($selectedFlatNos)";
        $result1 = mysqli_query($con, $update);
    } 

    echo '<script type="text/javascript">
        Swal.fire({
        icon: "success",
        title: "successful",
        }).then(function(){window.location.href = "Bookingform.php";})
    </script>';
?>