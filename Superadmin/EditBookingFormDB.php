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
    
    // Escape all inputs to prevent SQL injection
    $cpid = mysqli_real_escape_string($con, $cpid);
    $source_id = mysqli_real_escape_string($con, $source_id);
    $close_id = mysqli_real_escape_string($con, $close_id);
    $tele_id = mysqli_real_escape_string($con, $tele_id);
    $date = mysqli_real_escape_string($con, $date);
    $flatno = mysqli_real_escape_string($con, $flatno);
    $wing = mysqli_real_escape_string($con, $wing);
    $flatcost = mysqli_real_escape_string($con, $flatcost);
    $flattype = mysqli_real_escape_string($con, $flattype);
    $flareaInput = mysqli_real_escape_string($con, $flareaInput);
    $firstname = mysqli_real_escape_string($con, $firstname);
    $lastname = mysqli_real_escape_string($con, $lastname);
    $mobile = mysqli_real_escape_string($con, $mobile);
    $mobile2 = mysqli_real_escape_string($con, $mobile2);
    $email = mysqli_real_escape_string($con, $email);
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
    $downpay = mysqli_real_escape_string($con, $downpay);
    $fivehundred = mysqli_real_escape_string($con, $fivehundred);
    $twohundred = mysqli_real_escape_string($con, $twohundred);
    $onehundred = mysqli_real_escape_string($con, $onehundred);
    $fifty = mysqli_real_escape_string($con, $fifty);
    $account = mysqli_real_escape_string($con, $account);
    $ifcode = mysqli_real_escape_string($con, $ifcode);
    $bankname = mysqli_real_escape_string($con, $bankname);
    $cname = mysqli_real_escape_string($con, $cname);
    $totalamts = mysqli_real_escape_string($con, $totalamts);
    $cheque = mysqli_real_escape_string($con, $cheque);
    $tm = mysqli_real_escape_string($con, $tm);
    $bkname = mysqli_real_escape_string($con, $bkname);
    $cuname = mysqli_real_escape_string($con, $cuname);
    $upiaccount = mysqli_real_escape_string($con, $upiaccount);
    $upimobile = mysqli_real_escape_string($con, $upimobile);
    $mainid = mysqli_real_escape_string($con, $mainid);
    $customer_id = mysqli_real_escape_string($con, $customer_id);
    $project_id = mysqli_real_escape_string($con, $project_id);
    $booked = mysqli_real_escape_string($con, $booked);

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
    
    if(isset($_POST["submit"])){
        $query = "UPDATE Booking SET cp_id='$cpid1', src_id='$source_id', close_id='$close_id', tele_id='$tele_id', 
                                    date='$date',flat_no='$flatno',wing='$wing',flat_cost='$flatcost',flat_type='$flattype',area_use='$flareaInput',
                                    fname1='$firstname',lname1='$lastname',mobile1='$mobile',mobile2='$mobile2',email1='$email',aadhar1='$aadharno',pan1='$panno',
                                    address1='$resaddress',fname2='$firstname1',lname2='$lastname1',mobile3='$mobile3',mobile4='$mobile4',aadhar2='$aadharno1',
                                    pan2='$panno2',email2='$email2',address2='$resaddress3',unitcost='$unitcost',agreementvalue='$agreementvalue',stampduty='$stampduty',
                                    registration='$registration',gst='$gst',societydevlopment='$societydevlopment',legal='$legal',Parking='$parking',maintenance='$maintenance',
                                    amenitiescharges='$amenitiescharges',othercharges='$othercharges',totalpack='$totalpackage',pack2='$totalpackage2',loan='$loan', rec_amt='$receiveamt',
                                    token_pay='$token',downpay='$downpay' 
                  WHERE booking_id='$mainid'";
                
        if ($con->query($query) == TRUE) {
            $newquery = "UPDATE Customer_Details SET bookingstatus='$booked' WHERE id='$customer_id'";
            $result =  mysqli_query($con, $newquery);
            
            $update1 = "UPDATE inventery SET availability='', cust_id='', book_id='' WHERE cust_id='$customer_id'";
            $result11 =  mysqli_query($con, $update1);
            
            $update = "UPDATE inventery SET availability='$booked', cust_id='$customer_id', book_id='$mainid' 
                       WHERE building='$project_id' AND wing='$wing' AND flat='$flatno'";
            $result1 =  mysqli_query($con, $update);
        }
        
        $query6 = "UPDATE Amount_Pay SET cash_500='$fivehundred',cash_200='$twohundred',cash_100='$onehundred',cash_50='$fifty',
                                        neft_acc_no='$account',neft_ifsc='$ifcode',neft_bank_name='$bankname',neft_cust_name='$cname',neft_amount='$totalamts',
                                        cheque_no='$cheque',cheque_amount='$tm',cheque_bank_name='$bkname',cheque_cust_name='$cuname',
                                        upi_id='$upiaccount',upi_mobile='$upimobile'
                  WHERE book_id='$mainid'";
        if ($con->query($query6) == TRUE) { }
        
        $queryp = "UPDATE payment SET pay='$receiveamt',pack2='$totalpackage2' WHERE bookid='$mainid' LIMIT 1";
        if ($con->query($queryp) == TRUE) { }
        
        // File upload handling
        if (!empty($_FILES['aadharimage']['name'])) {
            $tmpFilePath1 = $_FILES['aadharimage']['tmp_name'];
            $newFilePath1 = "uploads/proof/" . mysqli_real_escape_string($con, $_FILES['aadharimage']['name']);
            move_uploaded_file($tmpFilePath1, '../' . $newFilePath1);
            $imgsrc1 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath1;
            
            if ($imgsrc1 != '') {
                $query0 = "UPDATE Proof SET aadhar1='$imgsrc1' WHERE booking_id='$mainid'";
                $con->query($query0);
            }
        }
        
        if (!empty($_FILES['panimage']['name'])) {
            $tmpFilePath2 = $_FILES['panimage']['tmp_name'];
            $newFilePath2 = "uploads/proof/" . mysqli_real_escape_string($con, $_FILES['panimage']['name']);
            move_uploaded_file($tmpFilePath2, '../' . $newFilePath2);
            $imgsrc2 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath2;
            
            if ($imgsrc2 != '') {
                $query0 = "UPDATE Proof SET pan1='$imgsrc2' WHERE booking_id='$mainid'";
                $con->query($query0);
            }
        }
        
        if (!empty($_FILES['aadharimage2']['name'])) {
            $tmpFilePath3 = $_FILES['aadharimage2']['tmp_name'];
            $newFilePath3 = "uploads/proof/" . mysqli_real_escape_string($con, $_FILES['aadharimage2']['name']);
            move_uploaded_file($tmpFilePath3, '../' . $newFilePath3);
            $imgsrc3 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath3;
            
            if ($imgsrc3 != '') {
                $query0 = "UPDATE Proof SET aadhar2='$imgsrc3' WHERE booking_id='$mainid'";
                $con->query($query0);
            }
        }
        
        if (!empty($_FILES['panimage2']['name'])) {
            $tmpFilePath4 = $_FILES['panimage2']['tmp_name'];
            $newFilePath4 = "uploads/proof/" . mysqli_real_escape_string($con, $_FILES['panimage2']['name']);
            move_uploaded_file($tmpFilePath4, '../' . $newFilePath4);
            $imgsrc4 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath4;
            
            if ($imgsrc4 != '') {
                $query0 = "UPDATE Proof SET pan2='$imgsrc4' WHERE booking_id='$mainid'";
                $con->query($query0);
            }
        }
        
        if (!empty($_FILES['paymentproof']['name'])) {
            $tmpFilePath5 = $_FILES['paymentproof']['tmp_name'];
            $newFilePath5 = "uploads/proof/" . mysqli_real_escape_string($con, $_FILES['paymentproof']['name']);
            move_uploaded_file($tmpFilePath5, '../' . $newFilePath5);
            $imgsrc5 = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath5;
            
            if ($imgsrc5 != '') {
                $query0 = "UPDATE Proof SET payment_proof='$imgsrc5' WHERE booking_id='$mainid'";
                $con->query($query0);
                
                $query1 = "UPDATE payment SET doc='$imgsrc5' WHERE bookid='$mainid' LIMIT 1";
                $con->query($query1);
            }
        }
    }

    echo '<script type="text/javascript">
        Swal.fire({
        icon: "success",
        title: "successful",
        }).then(function(){window.location.href = "BookingList.php";})
        </script>';
?>