<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include('../db.php');
    $id=$_SESSION['username'];
    $bokkid = $_GET['bookid'] ?? '';
    
	$query="select *, a.date from Booking a left join Staff b on a.close_id=b.staff_id where a.booking_id='$bokkid'";
		$result=mysqli_query($con,$query);
			while($row=mysqli_fetch_array($result))
			{
			    $booking_id=$row['booking_id'];
				$date11=$row['date'];
				$time=$row['time'];
				$customer_id=$row['customer_id'];
				$cp_id=$row['cp_id'];
				$project_id=$row['project_id'];
				$src_id=$row['src_id'];
				$close_id=$row['close_id'];
				$tele_id=$row['tele_id'];
				$flat_no=$row['flat_no'];
				$wing=$row['wing'];
				$area_use=$row['area_use'];
				$flat_cost=$row['flat_cost'];
				$flat_type=$row['flat_type'];
				$fname1=$row['fname1'];
				$lname1=$row['lname1'];
				$mobile1=$row['mobile1'];
				$mobile2=$row['mobile2'];
				$email1=$row['email1'];
				$aadhar1=$row['aadhar1'];
				$pan1=$row['pan1'];
				$address1=$row['address1'];
				$fname2=$row['fname2'];
				$lname2=$row['lname2'];
				$mobile3=$row['mobile3'];
				$mobile4=$row['mobile4'];
				$aadhar2=$row['aadhar2'];
				$pan2=$row['pan2'];
				$email2=$row['email2'];
				$address2=$row['address2'];
				$unitcost=$row['unitcost'];
				$agreementvalue=$row['agreementvalue'];
				$stampduty=$row['stampduty'];
				$registration=$row['registration'];
				$gst=$row['gst'];
				$societydevlopment=$row['societydevlopment'];
				$legal=$row['legal'];
				$Parking=$row['Parking'];
				$maintenance=$row['maintenance'];
				$amenitiescharges=$row['amenitiescharges'];
				$othercharges=$row['othercharges'];
				$totalpack=$row['totalpack'];
				$pack2=$row['pack2'];
				$loan=$row['loan'];
				$rec_amt=$row['rec_amt'];
				$token_pay=$row['token_pay'];
				$close_mng=$row['fullname'];
				$booked=$row['booked'];
				$downpay=$row['downpay'];
			}
			$query4="select * from Staff where staff_id='$src_id'";
    		$result4=mysqli_query($con,$query4);
    		while($row4=mysqli_fetch_array($result4))
    		{ $sourname=$row4['fullname']; }
    		
    		$query5="select * from Staff where staff_id='$tele_id'";
    		$result5=mysqli_query($con,$query5);
    		while($row5=mysqli_fetch_array($result5))
    		{ $telename=$row5['fullname']; }
    		
			$query3="select * from Booking a inner join CP_Details b on a.cp_id=b.id where booking_id='$booking_id'";
			$result3=mysqli_query($con,$query3);
			while($row3=mysqli_fetch_array($result3))
			{
			    $cp_name=$row3['name'];
				$cp_mobile=$row3['mobile'];
				$cp_company=$row3['company'];
				$cp_rera=$row3['rera'];
			}
			
			$query1="select * from Proof where booking_id='$booking_id'";
			$result1=mysqli_query($con,$query1);
			 while($row1=mysqli_fetch_array($result1))
			{
			    $proof_id=$row1['proof_id'];
				$paadhar1=$row1['aadhar1'];
				$ppan1=$row1['pan1'];
				$paadhar2=$row1['aadhar2'];
				$ppan2=$row1['pan2'];
				$payment_proof=$row1['payment_proof'];
			}
			
			$query2="select * from Amount_Pay where book_id='$booking_id'";
			$result2=mysqli_query($con,$query2);
			 while($row2=mysqli_fetch_array($result2))
			{
			    $book_id=$row2['book_id'];
				$cash_500=$row2['cash_500'];
				$cash_200=$row2['cash_200'];
				$cash_100=$row2['cash_100'];
				$cash_50=$row2['cash_50'];
				$neft_acc_no=$row2['neft_acc_no'];
				$neft_ifsc=$row2['neft_ifsc'];
				$neft_bank_name=$row2['neft_bank_name'];
				$neft_cust_name=$row2['neft_cust_name'];
				$neft_amount=$row2['neft_amount'];
				$cheque_no=$row2['cheque_no'];
				$cheque_amount=$row2['cheque_amount'];
				$cheque_bank_name=$row2['cheque_bank_name'];
				$cheque_cust_name=$row2['cheque_cust_name'];
				$upi_id=$row2['upi_id'];
				$upi_mobile=$row2['upi_mobile'];
			}
			
			$logo="SELECT * FROM `logo`";
            $logores=mysqli_query($con,$logo);
            while($logorow=mysqli_fetch_array($logores))
            { $logoimage=$logorow['image']; }
	?>
	
<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Booking Form</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
    <!-- END: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
    
  </head>
  <!-- END: Head-->
<style type="text/css">
    body { font-family: Arial; font-size: 10pt;}
    .error { color: Red; }
    @media (min-width: 768px) {
        .desktopview {
            flex: 0 0 20%;
            max-width: 20%;
        }
    }
</style>
  <!-- BEGIN: Body-->
  <?php if($token_pay=='cash'){
    echo '<body onload="cal1();cal2();cal3();cal4();cal5();myFunction()" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">';
    }else if($token_pay=='neft'){
    echo '<body onload="myFunction1()" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">';
    }else if($token_pay=='cheque'){
    echo '<body onload="myFunction2()" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">';
    }else if($token_pay=='upi'){
    echo '<body onload="myFunction3()" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">';
    }else{
    echo '<body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">';
    }
    ?>
    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
        <section class="row flexbox-container">
        
		    <div class="row match-height" style="width:100%">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
						    <div class="col-md-3 desktopview">
								<label for="project">Project*</label>
								<select name="project" id="project" class="form-control" onchange="updateSessionValue1(this.value)" required>
								    <option value=""></option>
								    <?php
                                        $query0="select * from Project where status='1'";
                                    	$result0=mysqli_query($con,$query0);
                                    	while($row0=mysqli_fetch_array($result0))
                                    	{
                                    		$projectname11=$row0['project_name'];
                                    		$project_id11=$row0['project_id'];
                                    		$selected = ($project_id11 == $project_id) ? 'selected' : '';
                                    		echo '<option value="'.$project_id11.'" '.$selected.'>'.$projectname11.'</option>';
                                    	}
                                	?>
                                </select>
							</div>
						    <div style="text-align:left"> <img src="<?= $project_image ?>" height="55px"></div>
						    <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2" style="font-size: 1.5rem!important;margin:auto;font-weight:bold"><p>BOOKING FORM</p></h6>
							
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							
                  			<form class="form" id="form" action="EditBookingFormDB.php" method="POST" enctype="multipart/form-data">
			 				    <input type="hidden" name="customer_id" id="customer_id" value="<?= $customer_id ?>">
			 				    <input type="hidden" name="mainid" id="mainid" value="<?= $booking_id ?>">
			 				    <input type="hidden" name="project_id" id="project_id" value="<?= $project_id ?>">
			 				    
			 				<div class="row">
								<div class="col-md-3 desktopview">
									<div class="form-group">
										<label for="date">Date*</label>
										<input type="date" class="form-control" name="date" value="<?php echo $date11 ?>" required>
									</div>
								</div>
								<div class="col-md-3 desktopview">
                                    <label for="wing">Wing*</label>
                                    <select name="wing" id="wing" class="wing form-control" onchange="buildingwing()" required>
                                        <option value="" selected> </option>
                                        <?php
                                            $query2 = "SELECT * FROM `inventery` WHERE status='1' AND building='$project_id' GROUP BY wing";
                                            $result2 = mysqli_query($con, $query2);
                                            while ($row2 = mysqli_fetch_array($result2)) {
                                                $wing11 = $row2['wing'];
                                                $selected = ($wing11 == $wing) ? 'selected' : '';
                                                echo '<option value="'.$wing11.'" '.$selected.'>'.$wing11.'</option>';
                                            }
                                        ?>
                                    </select>
                                </div>
                                
                                <div class="col-md-3 desktopview">
                                    <label for="usablearea">Flat Type*</label>
                                    <select name="flattype" id="flattype" class="flattype select2-tags form-control" onchange="buildingflattype()" required>
                                        <option value="" selected></option>
                                    </select>
                                </div>
                                
                                <input type="hidden" name="flareaInput" id="flareaInput">
                                
                                <div class="col-md-3 desktopview">
                                    <label for="flatno">Flat no*</label>
                                    <select name="flatno" id="flatno" class="flatno select2-tags form-control" required>
                                        <option value="" selected></option>
                                    </select>
                                </div>
                                
								<div class="col-md-3 desktopview">
									<div class="form-group">
										<label for="flatcost">Flat Cost*</label>
										<input type="text" id="flatcost" class="form-control" placeholder="Flat no." name="flatcost" value="<?= $flat_cost ?>">
									</div>
								</div>
             			    </div>
             			    <br>
						    <h3><span style="background:black;color:white;">Client Details : &nbsp;</span></h3><br>
						        
									<div class="form-body">
									    <fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                            <legend style="color:#000">First Applicant</legend>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput1">First Name*</label>
													<input type="text" id="firstname" class="form-control" placeholder="First Name" name="firstname" value="<?= $fname1 ?>" required>
												</div>
											</div>	
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput1">Last Name*</label>
													<input type="text" id="lastname" class="form-control" placeholder="Last Name" name="lastname" value="<?= $lname1 ?>" required>
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput2">Mobile Number*</label>
													<input type="text" id="mobile" maxlength="10" class="form-control" minlength="10" placeholder="Mobile Number" name="mobile" onkeypress='validate(event)' value="<?= $mobile1 ?>" required>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput3">Another Mobile Number</label>
													<input type="text" minlength="10" id="mobile2" maxlength="10" class="form-control" onkeypress='validate(event)' placeholder="Mobile Number" name="mobile2" value="<?= $mobile2 ?>">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput4">Aadhar no</label>
													<input type="adhaar-number" onkeypress='validate(event)' minLength="12" maxlength="12" id="aadharno" class="form-control" placeholder="****/****/****" name="aadharno" value="<?= $aadhar1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="aadharimage">Upload Aadhar</label>
													<input type="file" id="aadharimage" class="form-control" name="aadharimage" accept="image/*" value="<?= $paadhar1 ?>"><br>
													<?php if($paadhar1!=''){
													echo '<img src="'.$paadhar1.'" alt="Aadhar" style="width:217px;">';
													}?>
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Pan No</label>
													<input type="text" id="panno" onkeypress='validate1(event)' minLength="10" maxlength="10" class="form-control pan" placeholder="Pan Number" name="panno" value="<?= $pan1 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="panimage">Upload Pan</label>
													<input type="file" id="panimage" class="form-control" name="panimage" accept="image/*" value="<?= $ppan1 ?>"><br>
													<?php if($ppan1!=''){
													echo '<img src="'.$ppan1.'" alt="Pan" style="width:217px;">';
													}?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput6">Email ID</label>
													<input type="email" id="email" class="form-control" placeholder="Email" name="email" value="<?= $email1 ?>">
												</div>
											</div>	
											
											<div class="col-md-9" >
												<div class="form-group">
													<label for="eventInput7">Address*</label>
													<input type="text" class="form-control" id="resaddress" name="resaddress" placeholder="Address" required style="display:inline-block;padding:5px" value="<?= $address1 ?>">
												</div>
											</div>
										</div>
										</fieldset>
										
										<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                            <legend style="color:#000">Second Applicant</legend>
                                            <div class="row">
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="firstname1">First Name</label>
													<input type="text" id="firstname1" class="form-control" placeholder="First Name" name="firstname1" value="<?= $fname2 ?>">
												</div>
											</div>	
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="lastname1">Last Name</label>
													<input type="text" id="lastname1" class="form-control" placeholder="Last Name" name="lastname1" value="<?= $lname2 ?>">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="mobile3">Mobile Number</label>
													<input type="text" id="mobile3" class="form-control" minlength="10" maxlength="10" onkeypress='validate(event)' placeholder="Mobile Number" name="mobile3" value="<?= $mobile3 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="mobile4">Another Mobile Number</label>
													<input type="text" id="mobile4" class="form-control" minlength="10" maxlength="10" onkeypress='validate(event)' placeholder="Mobile Number" name="mobile4" value="<?= $mobile4 ?>">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="aadharno1">Aadhar no</label>
													<input type="adhaar-number" minlength="12" maxlength="12" onkeypress='validate(event)' id="aadharno1" class="form-control" placeholder="****/****/****" name="aadharno1" value="<?= $aadhar2 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="aadharimage">Upload Aadhar</label>
													<input type="file" id="aadharimage" class="form-control" name="aadharimage2" accept="image/*" value="<?= $paadhar2 ?>"><br>
													<?php if($paadhar2!=''){
													echo '<img src="'.$paadhar2.'" alt="Aadhar" style="width:217px;">';
													}?>
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput12">Pan No</label>
													<input type="text" id="panno2" class="form-control" onkeypress='validate1(event)' minLength="10" maxlength="10" placeholder="Pan no" name="panno2" placeholder="Pan Number" value="<?= $pan2 ?>">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="panimage">Upload Pan</label>
													<input type="file" id="panimage" class="form-control" name="panimage2" accept="image/*" value="<?= $ppan2 ?>"><br>
													<?php if($ppan2!=''){
													echo '<img src="'.$ppan2.'" alt="Pan" style="width:217px;">';
													}?>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput13">Email ID</label>
													<input type="email" id="email2" class="form-control" placeholder="email" name="email2" placeholder="Email" value="<?= $email2 ?>">
												</div>
											</div>	
											
											<div class="col-md-9">
												<div class="form-group">
													<label for="eventInput14">Address</label>
													<input type="text" class="form-control" id="resaddress3" name="resaddress3" placeholder="Address" style="display:inline-block;padding:5px" value="<?= $address2 ?>">
												</div>
											</div>
										</div>	
									</fieldset>
									<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                        <legend style="color:#000">Cost Sheet</legend>
                                        <div class="row">
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="unitcost">Unit Cost</label>
													<input type="text" id="unitcost" class="form-control" placeholder="Unit Cost" name="unitcost" value="<?= $unitcost ?>" onkeypress='validate(event)' oninput="calculateTotal();calculateTotal11()">
												</div>
											</div>	
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="agreementvalue">Agreement Value</label>
													<input type="text" id="agreementvalue" class="form-control" placeholder="Agreement Value" name="agreementvalue" value="<?= $agreementvalue ?>" onkeypress='validate(event)' oninput="calculateTotal11()">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="stampduty">Stamp Duty</label>
													<input type="text" id="stampduty" class="form-control" placeholder="Stamp Duty" name="stampduty" value="<?= $stampduty ?>" onkeypress='validate(event)' oninput="calculateTotal()">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="Registration">Registration</label>
													<input type="text" id="registration" class="form-control" placeholder="Registration" name="registration" value="<?= $registration ?>" onkeypress='validate(event)' oninput="calculateTotal()">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="gst">Gst</label>
													<input type="text" id="gst" class="form-control" placeholder="GST" name="gst" value="<?= $gst ?>" onkeypress='validate(event)' oninput="calculateTotal()">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="societydevlopment">Society Development</label>
													<input type="text" id="societydevlopment" placeholder="Society Devlopment" class="form-control" name="societydevlopment" value="<?= $societydevlopment ?>" onkeypress='validate(event)' oninput="calculateTotal1()">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="legal">Legal</label>
													<input type="text" id="legal" class="form-control" placeholder="Legal" name="legal" value="<?= $legal ?>" onkeypress='validate(event)' oninput="calculateTotal()">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="Parking">Parking</label>
													<input type="text" id="parking" placeholder="Parking" class="form-control" name="parking" value="<?= $Parking ?>" onkeypress='validate(event)' oninput="calculateTotal()">
												</div>
											</div>
										</div>
										<div class="row">
										    <div class="col-md-7">
										        <div class="row">
        											<div class="col-md-4">
        												<div class="form-group">
        													<label for="maintenance">Maintenance</label>
        													<input type="text" id="maintenance" class="form-control" placeholder="Maintenance" name="maintenance" value="<?= $maintenance ?>" onkeypress='validate(event)' oninput="calculateTotal1()">
        												</div>
        											</div>	
        											<div class="col-md-4">
        												<div class="form-group">
        													<label for="amenitiescharges">Amenities Charges</label>
        													<input type="text" class="form-control" id="amenitiescharges" name="amenitiescharges" placeholder="Amenities Charges" value="<?= $amenitiescharges ?>" onkeypress='validate(event)' style="display:inline-block;padding:5px">
        												</div>
        											</div>
        											<div class="col-md-4">
        												<div class="form-group">
        													<label for="othercharges">Other Charges</label>
        													<input type="text" class="form-control" id="othercharges" name="othercharges" placeholder="Other Charges" value="<?= $othercharges ?>" onkeypress='validate(event)' style="display:inline-block;padding:5px">
        												</div>
        											</div>
											    </div>
										    </div>
										    <div class="col-md-5">
										        <div class="row">
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="totalpackage">Package 1</label>
        													<input type="text" class="form-control" id="totalpackage" name="totalpackage" placeholder="Package 1" value="<?= $totalpack ?>" onkeypress='validate(event)' style="display:inline-block;padding:5px">
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="totalpackage">Package 2</label>
        													<input type="text" class="form-control" id="totalpackage2" name="totalpackage2" placeholder="Package 2" value="<?= $pack2 ?>" onkeypress='validate(event)' style="display:inline-block;padding:5px">
        												</div>
        											</div>
											    </div>
											</div>
										</div>	
									</fieldset>
									<h3><span style="background:black;color:white">Token Details :&nbsp;</span></h3><br>
										<div class="row">
										     <div class="col-md-6">
                                                <div class="form-group" style="font-size:20px; display: flex; align-items: center;">
                                                <label for="loan" style="margin-right: 10px;">Loan</label><br>
                                                <?php if($loan=='loan'){
                                                echo '<input type="radio" id="loan" class="form-control" name="loan" value="loan" checked>';
                                                }else{
                                                echo '<input type="radio" id="loan" class="form-control" name="loan" value="loan">';
                                                }
                                                ?>
                                                </div>	
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group" style="font-size:20px; display: flex; align-items: center;">
                                                <label for="sel"  style="margin-right: 10px;">Self</label><br>
                                                <?php if($loan=='self'){
                                                echo '<input type="radio" id="sel" class="form-control" name="loan" value="self" checked>';
                                                }else{
                                                echo '<input type="radio" id="sel" class="form-control" name="loan" value="self">';
                                                }
                                                ?>
                                                </div>	
                                            </div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="downpay">Down Payment</label>
													<input type="text" id="downpay" class="form-control" placeholder="Down Payment" name="downpay" onkeypress='validate(event)' value="<?= $downpay ?>">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="receiveamt">Amount Receive</label>
													<input type="text" id="receiveamt" class="form-control" placeholder="Enter Amount" name="receiveamt" onkeypress='validate(event)' value="<?= $rec_amt ?>">
												</div>
											</div>
											<div class="col-md-6">
                                                <div class="form-group">
                                                    
                                                    <div class="card-content collapse show">
                                                        <div class="card-body">
                                                            <fieldset>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <?php if($token_pay=='cash'){
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="cash" id="colorRadio1" onclick="myFunction()" checked>';
                                                                    }else{
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="cash" id="colorRadio1" onclick="myFunction()">';
                                                                    }
                                                                    ?>
                                                                    <label class="custom-control-label" for="colorRadio1">CASH</label>
                                                                </div>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <?php if($token_pay=='neft'){
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="neft" id="colorRadio2" onclick="myFunction1()" checked>';
                                                                    }else{
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="neft" id="colorRadio2" onclick="myFunction1()">';
                                                                    }
                                                                    ?>
                                                                    <label class="custom-control-label" for="colorRadio2">NEFT</label>
                                                                </div>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <?php if($token_pay=='cheque'){
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="cheque" id="colorRadio3" onclick="myFunction2()" checked>';
                                                                    }else{
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="cheque" id="colorRadio3" onclick="myFunction2()">';
                                                                    }
                                                                    ?>
                                                                    <label class="custom-control-label" for="colorRadio3">CHEQUE</label>
                                                                </div>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <?php if($token_pay=='upi'){
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="upi" id="colorRadio4" onclick="myFunction3()" checked>';
                                                                    }else{
                                                                    echo '<input type="radio" class="custom-control-input bg-primary" name="token" value="upi" id="colorRadio4" onclick="myFunction3()">';    
                                                                    }
                                                                    ?>
                                                                    <label class="custom-control-label" for="colorRadio4">UPI</label>
                                                                </div>
                                                            </fieldset>
                                                        </div>
                                                    </div>
							                    </div>
                                            </div>
                                            <input type="hidden" id="payment" name="payment">
                                            <div id="myDIV" style="display: none;" class="col-md-12">
                                                <div class="table-responsive">
                                                    <table class="table table-bordered mb-0">
                                                <tr>
                                                    <th style="font-weight:800; color:#000;">RS</th>
                                                    <th style="font-weight:800; color:#000;">Notes</th>
                                                    <th style="font-weight:800; color:#000;">Count Notes</th>
                                                    <th style="font-weight:800; color:#000;">Rupees</th>
                                                </tr>
                                                <tr class="bg-danger bg-lighten-2 white" style="background-color:#918e8563!important;">
                                                    <td><label for="inr-500">500</label></td>
                                                    <td> <img src="../app-assets/500.png"style="height: 30px;"></td>
                                                    <td><input id="inr-500" type="number" name="fivehundred" step="1" min="0" value="<?php echo $cash_500?>" onchange="cal2()"></td>
                                                    <td><label id="out500">0</label></td>
                                                </tr>
                                                <tr class="bg-warning bg-lighten-2 white" style="background-color:#ffd40075!important;">
                                                    <td><label for="inr-200">200</label></td>
                                                    <td> <img src="../app-assets/200.png"style="height: 30px;"></td>
                                                    <td><input id="inr-200" type="number" name="twohundred" step="1" min="0" value="<?php echo $cash_200?>" onchange="cal3()"></td>
                                                    <td><label id="out200">0</label></td>
                                                </tr>
                                                <tr class="bg-info bg-lighten-2 white" style="background-color:#0b9abd66!important;">
                                                    <td><label for="inr-100">100</label></td>
                                                    <td> <img src="../app-assets/100.png"style="height: 30px;"></td>
                                                    <td><input id="inr-100" type="number" name="onehundred" step="1" min="0" value="<?php echo $cash_100?>" onchange="cal4()"></td>
                                                    <td><label id="out100">0</label></td>
                                                </tr>
                                                <tr class="bg-success bg-lighten-2 white" style="background-color:#15f4ee6e!important;">
                                                    <td><label for="inr-50">50</label></td>
                                                    <td> <img src="../app-assets/50.png"style="height: 30px;"></td>
                                                    <td><input id="inr-50" type="number" name="fifty" step="1" min="0" value="<?php echo $cash_50?>" onchange="cal5()"></td>
                                                    <td><label id="out50">0</label></td>
                                                </tr>
                                                <tr>
                                                    <td colspan="3" style="font-weight:800; color:#000;">Total Cash</td>
                                                    <td><label  id="sum-total">0</label></td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div id="myDIV1"style="display:none; background-color:#f2f2f2;" class="col-md-12"><br>
                                        <h3 style="text-align: -webkit-center;text-decoration: underline;">NEFT Details :</h3><br>
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="account">Account No</label>
                                                        <input type="number" name="account" class="form-control" id="account" placeholder="Account Number" value="<?php echo $neft_acc_no ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="ifcode">IFSC Code</label>
                                                        <input type="text" name="ifcode" class="form-control" id="ifcode" placeholder="IFSC Code" value="<?php echo $neft_ifsc ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="bankname">Bank Name</label>
                                                        <input type="text" name="bankname" class="form-control" id="bankname" placeholder="Bank Name" value="<?php echo $neft_bank_name ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="cname">Account Holder Name</label>
                                                       <input type="text" id="cname" class="form-control"  name="cname" placeholder="Name" value="<?php echo $neft_cust_name ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <div class="form-group">
                                                        <label for="totalamt">Total Amount</label>
                                                      <input type="text" id="totalamts"  class="form-control PAN" placeholder="Total Amount" name="totalamts" value="<?php echo $neft_amount ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                    
                                    <div id="myDIV2" style="display:none; background-color: #f2f2f2;" class="col-md-12"><br>
                                        <h3 style="text-align: -webkit-center;text-decoration: underline;">Cheque Details :</h3><br>
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="cheque">Cheque No</label>
                                                        <input type="number" name="cheque" class="form-control" id="cheque" placeholder="Cheque Number" value="<?php echo $cheque_no ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="tm">Cheque Amount</label>
                                                        <input type="number" name="tm" class="form-control" id="tm" placeholder="Amount" value="<?php echo $cheque_amount ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="bkname">Bank Name</label>
                                                        <input type="text" name="bkname" class="form-control" id="bkname" placeholder="Bank Name" value="<?php echo $cheque_bank_name ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-3">
                                                    <div class="form-group">
                                                        <label for="cuname">Drawer of the Cheque</label>
                                                       <input type="text" id="cuname" class="form-control"  name="cuname" placeholder="Name" value="<?php echo $cheque_cust_name ?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                        
                                    <div id="myDIV3"style="display:none; background-color:#f2f2f2;" class="col-md-12"><br>
                                        <h3 style="text-align: -webkit-center;text-decoration: underline;">UPI Details :</h3><br>
                                        <fieldset>
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="account">UPI ID</label>
                                                        <input type="text" name="upiaccount" class="form-control" id="account" placeholder="UPI ID" value="<?= $upi_id ?>">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="upimobile">Mobile Number</label>
                                                        <input type="text" name="upimobile" minlength="10" maxlength="10" onkeypress='validate(event)' class="form-control" id="upimobile" placeholder="Mobile Number" value="<?php echo $upi_mobile ?>">
                                                    </div>
                                                </div>
                                            </div>
                                            
                                        </fieldset>
                                    </div>
                                </div>
                                <div class="row" style="margin-top:30px;">
                                    <div class="col-md-6">
    									<div class="form-group">
    										<label for="eventInput31">Payment Proof</label>
    										<input type="file" id="paymentproof" class="form-control" name="paymentproof" accept="image/*" value="<?= $payment_proof ?>">
    									</div>
    								</div>
    								<div class="col-md-6">
    									<div class="form-group">
    										<?php if($payment_proof!=''){
    										echo '<img src="'.$payment_proof.'" alt="Proof" style="width:217px;">';
    										}?>
    									</div>
    								</div>
    							</div>
							    
										<h3 style="margin-top:30px;"><span style="background:black;color:white">Channel Partner Details :&nbsp;</span></h3><br>
										<div class="row">
										    <div class="col-md-6">
												<div class="form-group">
													<label for="eventInput30">Name of Sourcing Manager</label>
													<select class="form-control source" name="source_id" onchange="cpdetails(<?= $cp_id; ?>)">
                                                        <option value=""></option>
                                                        <?php
                                                            $sql5 = "SELECT * FROM Staff a INNER JOIN Assign_Project b ON FIND_IN_SET(a.staff_id, b.Sourcing_Manager) WHERE a.role_id='3' AND a.status='1' AND b.project_id='$project_id'";
                                                            $result5 = mysqli_query($con, $sql5);
                                                            while ($row5 = mysqli_fetch_array($result5)) {
                                                                $sour = $row5['fullname'];
                                                                $sourid = $row5['staff_id'];
                                                                echo '<option value="'.$sourid.'"'.($sourid == $src_id ? ' selected' : '').'>'.$sour.'</option>';
                                                            }
                                                        ?>
                                                    </select>
												</div>
											</div>
                                            <div class="col-md-6">
												<div class="form-group">
													<label for="cpid">Name of the CP</label>
													<select name="cpid" id="cpid" class="cpid select2-tags form-control" required>
                                                        <option value="" selected> </option>
                                                    </select>
												</div>
											</div>
           <!--                                 <div class="col-md-6">-->
											<!--	<div class="form-group">-->
											<!--		<label for="eventInput23">Name of the Company* :</label>-->
											<!--		<input type="text" id="companyname" class="form-control" placeholder="Enter Company Name" name="companyname"  value="<?= $cp_company ?>">-->
											<!--	</div>-->
											<!--</div>-->
           <!--                                 <div class="col-md-6">-->
											<!--	<div class="form-group">-->
											<!--		<label for="eventInput24">Mobile Number*</label>-->
											<!--		<input type="text" id="mobile5" class="form-control" minlength="10" maxlength="10" onkeypress='validate(event)' placeholder="Mobile" name="mobile5"  value="<?= $cp_mobile ?>">-->
											<!--	</div>-->
											<!--</div>-->
                                        </div>
                                       
                                        <h3><span style="background:black;color:white">Other</span></h3><br>
                                        <div class="row">
										    <div class="col-md-6">
											    <div class="form-group">
               									    <label>Closing Manager</label>
               									    <select class="form-control" name="close_id">
													    <option value=""></option>
													    <?php
													        $sql5="SELECT * FROM Staff a inner join Assign_Project b on FIND_IN_SET(a.staff_id, b.Closing_Manager) where a.role_id='4' and a.status='1' and b.project_id='$project_id'";
                                                            $result5=mysqli_query($con,$sql5);
                                                            while($row5 = mysqli_fetch_array($result5)) {
                                                                $close = $row5['fullname'];
                                                                $closeid = $row5['staff_id'];
                                                                if($closeid ==$close_id ) {
                                                                    echo '<option value="'.$closeid.'" selected>'.$close.'</option>';
                                                                } else {
                                                                    echo '<option value="'.$closeid.'">'.$close.'</option>';
                                                                }
                                                            }
                                                        ?>
													</select>
												 </div>
											</div>
											<div class="col-md-6">
											    <div class="form-group">
               									    <label>Telecaller</label>
               									    <select class="form-control" name="tele_id">
													    <option value=""></option>
													    <?php
													        $sql5="SELECT * FROM Staff a inner join Assign_Project b on FIND_IN_SET(a.staff_id, b.Telecaller) where a.role_id='8' and a.status='1' and b.project_id='$project_id'";
                                                            $result5=mysqli_query($con,$sql5);
                                                            while($row5 = mysqli_fetch_array($result5)) {
                                                                $tele = $row5['fullname'];
                                                                $teleid = $row5['staff_id'];
                                                                if($teleid ==$tele_id ) {
                                                                    echo '<option value="'.$teleid.'" selected>'.$tele.'</option>';
                                                                } else {
                                                                    echo '<option value="'.$teleid.'">'.$tele.'</option>';
                                                                }
                                                            }
                                                        ?>
													</select>
												</div>
											</div>
										</div>
										<div class="radio-container" style=" display:flex;justify-content:center; gap:10px;">
                                            <!--<label><input type="radio" id="booked" name="booked" value="Booked" <?php if($booked == 'Booked'){ echo 'checked'; } ?>> Register</label>-->
                                            <label><input type="radio" name="booked" id="hold" value="Sold" checked> Sold</label>
                                        </div>
											<div class="form-actions text-center">
										        <button type="submit" name="submit" onclick="ValidateAadhaar()"class="btn btn-primary">
											        <i class="fa fa-check-square-o"></i> Save
										        </button>
									        </div>
											</div>
										</div>
										
									</div>
									
								</form>
								</div>
								
							</div>
						</div>
					</div>
				</div>
				
<!-----------for hide show form--------------->
    <script>
        function calculateTotal() {
            const unitCost = parseFloat(document.getElementById('unitcost').value) || 0;
            const stampDuty = parseFloat(document.getElementById('stampduty').value) || 0;
            const registration = parseFloat(document.getElementById('registration').value) || 0;
            const gst = parseFloat(document.getElementById('gst').value) || 0;
            const legal = parseFloat(document.getElementById('legal').value) || 0;
            const parking = parseFloat(document.getElementById('parking').value) || 0;
            
            const totalPackage = unitCost + stampDuty + registration + gst + legal + parking;
            
            document.getElementById('totalpackage').value = totalPackage;
        }
        
        function calculateTotal1() {
            const totalPackage = parseFloat(document.getElementById('totalpackage').value) || 0;
            const societyDevelopment = parseFloat(document.getElementById('societydevlopment').value) || 0;
            const maintenance = parseFloat(document.getElementById('maintenance').value) || 0;
            
            const totalPackage1 = totalPackage + societyDevelopment + maintenance;
            
            document.getElementById('totalpackage2').value = totalPackage1;
        }
        
        function calculateTotal11() {
            const unitcost11 = parseFloat(document.getElementById('unitcost').value) || 0;
            const agreementvalue11 = parseFloat(document.getElementById('agreementvalue').value) || 0;
            
            const totalPackage11 = unitcost11 - agreementvalue11;
            
            const fiftyPercent = totalPackage11 / 2;
            
            document.getElementById('amenitiescharges').value = fiftyPercent;
            document.getElementById('othercharges').value = fiftyPercent;
        }
	</script>
    <script>
    function myFunction() {
        document.getElementById("payment").value = "cash";
        document.getElementById("myDIV").style.display = "block";
        document.getElementById("myDIV1").style.display = "none";
        document.getElementById("myDIV2").style.display = "none";
        document.getElementById("myDIV3").style.display = "none";
    }
    function myFunction1() {
        document.getElementById("payment").value = "neft";
        document.getElementById("myDIV").style.display = "none";
        document.getElementById("myDIV1").style.display = "block";
        document.getElementById("myDIV2").style.display = "none";
        document.getElementById("myDIV3").style.display = "none";
    }
    function myFunction2() {
        document.getElementById("payment").value = "cheque";
        document.getElementById("myDIV").style.display = "none";
        document.getElementById("myDIV1").style.display = "none";
        document.getElementById("myDIV2").style.display = "block";
        document.getElementById("myDIV3").style.display = "none";
    }
    function myFunction3() {
        document.getElementById("payment").value = "upi";
        document.getElementById("myDIV").style.display = "none";
        document.getElementById("myDIV1").style.display = "none";
        document.getElementById("myDIV2").style.display = "none";
        document.getElementById("myDIV3").style.display = "block";
    }
    </script>
    <script type="text/javascript">
    function gtotal(){
        var ttl500=document.getElementById('out500').innerHTML;
        var ttl200=document.getElementById('out200').innerHTML;
        var ttl100=document.getElementById('out100').innerHTML;
        var ttl50=document.getElementById('out50').innerHTML;
        // var ttl10=document.getElementById('out10').innerHTML;
        var subttl = parseInt(ttl500) + parseInt(ttl200) + parseInt(ttl100) + parseInt(ttl50);
        document.getElementById('sum-total').innerHTML=subttl;
    }
    function cal2(){
        var inr_500 = document.querySelector('#inr-500').value;
        var sum500=inr_500*500;
        document.getElementById('out500').innerHTML=sum500;
        gtotal();
    }
    function cal3(){
        var inr_200 = document.querySelector('#inr-200').value;
        var sum200=inr_200*200;
        document.getElementById('out200').innerHTML=sum200;
        gtotal();
    }
    function cal4(){
        var inr_100 = document.querySelector('#inr-100').value;
        var sum100=inr_100*100;
        document.getElementById('out100').innerHTML=sum100;
        gtotal();
    }
    function cal5(){
        var inr_50 = document.querySelector('#inr-50').value;
        var sum50=inr_50*50;
        document.getElementById('out50').innerHTML=sum50;
        gtotal();
    }
    // function cal6(){
    // var inr_10 = document.querySelector('#inr-10').value;
    // var sum10=inr_10*10;
    // document.getElementById('out10').innerHTML=sum10;
    // gtotal();
    //   }
    </script>
    <!--      for  mobile   validation    -->
    <script>
    function validate(evt) {
      var theEvent = evt || window.event;
      // Handle paste
      if (theEvent.type === 'paste') {
          key = event.clipboardData.getData('text/plain');
      } else {
      // Handle key press
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
      }
      var regex = /[0-9]|\../;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    
    // for pan validation
    function validate1(evt) {
      var theEvent = evt || window.event;
      // Handle paste
      if (theEvent.type === 'paste') {
          key = event.clipboardData.getData('text/plain');
      } else {
      // Handle key press
          var key = theEvent.keyCode || theEvent.which;
          key = String.fromCharCode(key);
      }
      var regex = /$/;
      if( !regex.test(key) ) {
        theEvent.returnValue = false;
        if(theEvent.preventDefault) theEvent.preventDefault();
      }
    }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    $(document).ready(function() {
        var cp_id = '<?= $cp_id ?>';
        var wing = '<?= $wing ?>';
        var flat_type = '<?= $flat_type ?>';
        
        // Call the functions with the proper parameters
        cpdetails(cp_id);
        buildingwing(wing);
        buildingflattype(flat_type);
    });
    
    function cpdetails() {
        var source = $(".source option:selected").val();
        if (source) {
            $.ajax({
                type: "POST",
                url: "../SiteHead/Getcpvalue.php",
                data: { source: source }
            }).done(function(data) {
                var response = $.parseJSON(data);
                console.log(response);
                var options = []; // Array to store unique options
                var options1 = []; // Array to store unique options
                
                // Populate the options array with unique values from the response
                for (var i = 0; i < response.length; i++) {
                    if (!options.includes(response[i].name)) {
                        options.push(response[i].name);
                    }
                    if (!options1.includes(response[i].id)) {
                        options1.push(response[i].id);
                    }
                }
                
                // Create the HTML for the dropdown options
                var output = '<option value=""></option>'; // Default empty option
                for (var j = 0; j < options.length; j++) {
                    output += '<option value="' + options1[j] + '">' + options[j] + '</option>';
                }
                
                $("#cpid").html(output); // Populate the #cpid dropdown
                
                // Set the selected option based on cp_id
                $("#cpid").val('<?php echo $cp_id; ?>');
            }).fail(function() {
                // Handle AJAX failure
                $("#cpid").html('<option value=""></option>');
            });
        } else {
            // If no source is selected, clear the #cpid dropdown
            $("#cpid").html('<option value=""></option>');
        }
    }
    
    function buildingwing() {
        var wing = $("#wing").val();
        var projectname0 = $('#project_id').val();
        var action = "flat";
    
        if (wing) {
            $.ajax({
                type: "POST",
                url: "../ClosingManager/Getdropvalue.php",
                data: { wing: wing, action: action, projectname0: projectname0 }
            }).done(function(data) {
                try {
                    var response = $.parseJSON(data);
                } catch (e) {
                    console.error("Failed to parse JSON: ", e);
                    return;
                }
                
                var options = [];
                response.forEach(function(item) {
                    if (item.flat_type && !options.includes(item.flat_type)) {
                        options.push(item.flat_type);
                    }
                });
                
                var output = '<option value=""></option>'; // Default empty option
                options.forEach(function(option) {
                    output += '<option value="' + option + '">' + option + '</option>';
                });
                
                $("#flattype").html(output);
                // Optional: Auto trigger the next function if `flat_type` already exists
                if ('<?= $flat_type; ?>' !== '') {
                    $("#flattype").val('<?= $flat_type; ?>'); // Set previously selected flat type if exists
                    buildingflattype(); // Automatically call buildingflattype() after setting flat type
                }
            }).fail(function() {
                $("#flattype").html('<option value=""></option>'); // Clear dropdown if AJAX fails
            });
        } else {
            $("#flattype").html('<option value=""></option>'); // Clear dropdown if no wing selected
        }
    }
    
    function buildingflattype() {
        var flatty = $("#flattype").val();
        var projectname0 = $('#project_id').val();
        var wing0 = $('#wing').val();
        
        if (flatty) {
            $.ajax({
                type: "POST",
                url: "Getflatno.php",
                data: { flatty: flatty, projectname0: projectname0, wing0: wing0 }
            }).done(function(data) {
                var response;
                try {
                    response = $.parseJSON(data);
                } catch (e) {
                    console.error("Failed to parse JSON response: ", e);
                    return;
                }
                
                var options = [];
                response.forEach(function(item) {
                    var flno = item.flat;
                    var flarea = item.flat_area;
                    var availability = item.availability;
                    
                    if (flno !== '') {
                        if (availability === '') {
                            options.push('<option value="' + flno + '">' + flno + ' (' + flarea + ')</option>');
                        } else if (availability !== '') {
                            options.push('<option value="' + flno + '">' + flno + ' (' + flarea + ') Sold</option>');
                        }
                        
                        // Set flat area input
                        $("#flareaInput").val(flarea);
                    }
                });
                
                var output = '<option value=""></option>' + options.join(''); // Default empty option + generated options
                $("#flatno").html(output);
                $("#flatno").val('<?= $flat_no; ?>'); // Set previously selected flat number if exists
            }).fail(function() {
                $("#flatno").html('<option value=""></option>'); // Clear dropdown if AJAX fails
            });
        } else {
            $("#flatno").html('<option value=""></option>'); // Clear dropdown if no flat type is selected
        }
    }
    </script>
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
  </body>
</html>