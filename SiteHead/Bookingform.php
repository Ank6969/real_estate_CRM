<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include('../db.php');
    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    $buildingwing= $_SESSION['buildingwing'] ?? '';
	
	$query1="select * from Project where project_id='$sessionprojectid'";
	$result1=mysqli_query($con,$query1);
		while($row1=mysqli_fetch_array($result1))
		{ $projectname=$row1['project_name']; }
		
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
    <link href="../app-assets/vendors/css/forms/selects/select2.min.css" rel="stylesheet"/>
  </head>
  <!-- END: Head-->
<style type="text/css">
    body { font-family: Arial; font-size: 10pt; }
    .error { color: Red; }
    @media (min-width: 768px) {
        .desktopview {
            flex: 0 0 20%;
            max-width: 20%;
        }
    }
</style>
  <!-- BEGIN: Body-->
  <body onload="setTodayDate()" class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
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
						    
						    <div style="text-align:left"> <img src="<?= $project_image ?>" height="55px"></div>
						    
						    <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2" style="font-size: 1.5rem!important;margin:auto;font-weight:bold"><p>BOOKING FORM</p></h6>
						    
						<div class="card-content collapse show">
							<div class="card-body">
                  			    <form class="form" id="form" action="bookingform_backnn.php" method="POST" enctype="multipart/form-data">
                  			    
			 				    <input type="hidden" name="project_id" id="project_id" value="<?= $sessionprojectid ?>">
			 				    <input type="hidden" name="project_name" id="project_name" value="<?= $projectname ?>">
			 				    
			 				<div class="row">
								<div class="col-md-3 desktopview">
									<div class="form-group">
										<label for="date">Date*</label>
										<input type="date" id="dateInput" class="form-control" placeholder="date" name="date" required readonly>
									</div>
							    </div>	
                                <div class="col-md-3 desktopview">
									<label for="wing">Wing*</label>
									<!--onchange="buildingwing(this.value)"-->
									<select name="wing" id="wing" class="wing select2-tags form-control" onchange="buildingwing()" required>
                                        <option value="" selected> </option>
                                        <?php
                                            $query2 = "SELECT * FROM `inventery` where status='1' and building='$sessionprojectid' group by wing";
                                            $result2 = mysqli_query($con, $query2);
                                            while ($row2 = mysqli_fetch_array($result2)) {
                                                $wing = $row2['wing'];
                                                if($wing == $buildingwing){
                                                    echo '<option value="'.$wing.'" selected>'.$wing.'</option>';
                                                }
                                                else{
                                                    echo '<option value="'.$wing.'">'.$wing.'</option>';
                                                }
                                            }
                                        ?>
                                    </select>
								</div>
								<div class="col-md-3 desktopview">
									<label for="usablearea">Flat Type*</label>
									<!--onchange="buildingflattype(this.value)"-->
									<select name="flattype" id="flattype" class="flattype select2-tags form-control" onchange="buildingflattype()" required>
                                        <option value="" selected> </option>
                                    </select>
								</div>
								<div class="col-md-3 desktopview">
									<label for="flatno">Flat no. (Flat Area)*</label>
									<select name="flatno" id="flatno" class="flatno select2-tags form-control" onchange="getflatcost()" required>
                                        <option value="" selected> </option>
                                    </select>
								</div>
								<div class="col-md-3 desktopview">
									<label for="flatcost">Flat Cost*</label>
									<input type="text" name="flatcost" id="flatcost" class="form-control" required>
								</div>
             	    		</div>
             			    <br>
						    <h3><span style="background:black;color:white;">Client Details : &nbsp;</span></h3><br>
						    
								<div class="card-text"><p></p></div>
								
									<div class="form-body">
									    <fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                            <legend style="color:#000">First Applicant</legend>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput1">First Name*</label>
													<input type="text" id="firstname" class="form-control" placeholder="First Name" name="firstname" required>
												</div>
											</div>
											<input type="hidden" name="flareaInput" id="flareaInput">
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput1">Last Name*</label>
													<input type="text" id="lastname" class="form-control" placeholder="Last Name" name="lastname" required>
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput2">Mobile Number*</label>
													<input type="text" id="mobile" maxlength="10" class="form-control" minlength="10" placeholder="Mobile Number" name="mobile" onkeypress='validate(event)' required>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput3">Another Mobile Number</label>
													<input type="text" minlength="10" id="mobile2" maxlength="10" class="form-control" onkeypress='validate(event)' placeholder="Mobile Number" name="mobile2">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput4">Aadhar no</label>
													<input type="adhaar-number" onkeypress='validate(event)' minLength="12" maxlength="12" id="aadharno" class="form-control" placeholder="****/****/****" name="aadharno">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="aadharimage">Upload Aadhar</label>
													<input type="file" id="aadharimage" class="form-control" name="aadharimage">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput5">Pan No</label>
													<input type="text" id="panno" onkeypress='validate1(event)' minLength="10" maxlength="10" class="form-control pan" placeholder="Pan Number" name="panno">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="panimage">Upload Pan</label>
													<input type="file" id="panimage" class="form-control" name="panimage">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput6">Email ID</label>
													<input type="email" id="email" class="form-control" placeholder="Email" name="email">
												</div>
											</div>	
											
											<div class="col-md-9" >
												<div class="form-group">
													<label for="eventInput7">Address</label>
													<input type="text" class="form-control" id="resaddress" name="resaddress" placeholder="Address" required style="display:inline-block;padding:5px" required>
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
													<input type="text" id="firstname1" class="form-control" placeholder="First Name" name="firstname1">
												</div>
											</div>	
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="lastname1">Last Name</label>
													<input type="text" id="lastname1" class="form-control" placeholder="Last Name" name="lastname1">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="mobile3">Mobile Number</label>
													<input type="text" id="mobile3" class="form-control" minlength="10" maxlength="10" onkeypress='validate(event)' placeholder="Mobile Number" name="mobile3">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="mobile4">Another Mobile Number</label>
													<input type="text" id="mobile4" class="form-control" minlength="10" maxlength="10" onkeypress='validate(event)' placeholder="Mobile Number" name="mobile4">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="aadharno1">Aadhar no</label>
													<input type="adhaar-number" minlength="12" maxlength="12" onkeypress='validate(event)' id="aadharno1" class="form-control" placeholder="****/****/****" name="aadharno1">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="aadharimage">Upload Aadhar</label>
													<input type="file" id="aadharimage" class="form-control" name="aadharimage2">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="eventInput12">Pan No</label>
													<input type="text" id="panno2" class="form-control" onkeypress='validate1(event)' minLength="10" maxlength="10" placeholder="Pan no" name="panno2" placeholder="Pan Number">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="panimage">Upload Pan</label>
													<input type="file" id="panimage" class="form-control" name="panimage2">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput13">Email ID</label>
													<input type="email" id="email2" class="form-control" placeholder="email" name="email2" placeholder="Email">
												</div>
											</div>	
											
											<div class="col-md-9">
												<div class="form-group">
													<label for="eventInput14">Address</label>
													<input type="text" class="form-control" id="resaddress3" name="resaddress3" placeholder="Address" style="display:inline-block;padding:5px">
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
													<input type="text" id="unitcost" class="form-control" placeholder="Unit Cost" name="unitcost" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal();calculateTotal11()">
												</div>
											</div>	
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="agreementvalue">Agreement Value</label>
													<input type="text" id="agreementvalue" class="form-control" placeholder="Agreement Value" name="agreementvalue" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal11()">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="stampduty">Stamp Duty</label>
													<input type="text" id="stampduty" class="form-control" placeholder="Stamp Duty" name="stampduty" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal()">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="Registration">Registration</label>
													<input type="text" id="registration" class="form-control" placeholder="Registration" name="registration" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal()">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="gst">Gst</label>
													<input type="text" id="gst" class="form-control" placeholder="GST" name="gst" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal()">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="societydevlopment">Society Development</label>
													<input type="text" id="societydevlopment" placeholder="Society Devlopment" class="form-control" name="societydevlopment" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal1()">
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="legal">Legal</label>
													<input type="text" id="legal" class="form-control" placeholder="Legal" name="legal" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal()">
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="Parking">Parking</label>
													<input type="text" id="parking" placeholder="Parking" class="form-control" name="parking" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal()">
												</div>
											</div>
										</div>
										<div class="row">
										    <div class="col-md-7">
										        <div class="row">
        											<div class="col-md-4">
        												<div class="form-group">
        													<label for="maintenance">Maintenance</label>
        													<input type="text" id="maintenance" class="form-control" placeholder="Maintenance" name="maintenance" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');calculateTotal1()">
        												</div>
        											</div>	
        											<div class="col-md-4">
        												<div class="form-group">
        													<label for="amenitiescharges">Amenities Charges</label>
        													<input type="text" class="form-control" id="amenitiescharges" name="amenitiescharges" placeholder="Amenities Charges" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" style="display:inline-block;padding:5px">
        												</div>
        											</div>
        											<div class="col-md-4">
        												<div class="form-group">
        													<label for="othercharges">Other Charges</label>
        													<input type="text" class="form-control" id="othercharges" name="othercharges" placeholder="Other Charges" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" style="display:inline-block;padding:5px">
        												</div>
        											</div>
											    </div>
										    </div>
										    <div class="col-md-5">
										        <div class="row">
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="totalpackage">Package 1</label>
        													<input type="text" class="form-control" id="totalpackage" name="totalpackage" placeholder="Package 1" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" style="display:inline-block;padding:5px">
        												</div>
        											</div>
        											<div class="col-md-6">
        												<div class="form-group">
        													<label for="totalpackage">Package 2</label>
        													<input type="text" class="form-control" id="totalpackage2" name="totalpackage2" placeholder="Package 2" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" style="display:inline-block;padding:5px">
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
                                                    <label for="loan" style="margin-right: 10px;">Loan</label>
                                                    <input type="radio" id="loan" class="form-control" name="loan" value="loan" style="width: 20px;">
                                                </div>  
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group" style="font-size:20px; display: flex; align-items: center;">
                                                <label for="sel" style="margin-right: 10px;">Self</label><br>
                                                <input type="radio" id="sel" class="form-control" name="loan" value="self" style="width: 20px;">
                                                </div>	
                                            </div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="downpay">Down Payment</label>
													<input type="text" id="downpay" class="form-control" placeholder="Down Payment" name="downpay" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" required>
												</div>
											</div>
                                            <div class="col-md-3">
												<div class="form-group">
													<label for="receiveamt">Amount Receive</label>
													<input type="text" id="receiveamt" class="form-control" placeholder="Enter Amount" name="receiveamt" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/^(\.)/g, '').replace(/(\..*?)\..*/g, '$1');" required>
												</div>
											</div>
											<div class="col-md-6">
                                                <div class="form-group">
                                                    
                                                    <div class="card-content collapse show">
                                                        <div class="card-body">
                                                            <fieldset>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <input type="radio" class="custom-control-input bg-primary" name="token" value="cash" id="colorRadio1" onclick="myFunction()">
                                                                    <label class="custom-control-label" for="colorRadio1">CASH</label>
                                                                </div>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <input type="radio" class="custom-control-input bg-primary" name="token" value="neft" id="colorRadio2" onclick="myFunction1()">
                                                                    <label class="custom-control-label" for="colorRadio2">NEFT</label>
                                                                </div>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <input type="radio" class="custom-control-input bg-primary" name="token" value="cheque" id="colorRadio3" onclick="myFunction2()">
                                                                    <label class="custom-control-label" for="colorRadio3">CHEQUE</label>
                                                                </div>
                                                                <div class="d-inline-block custom-control custom-radio mr-1">
                                                                    <input type="radio" class="custom-control-input bg-primary" name="token" value="upi" id="colorRadio4" onclick="myFunction3()">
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
                                                            <td><input id="inr-500" type="number" name="fivehundred" step="1" min="0" onchange="cal2()"></td>
                                                            <td><label id="out500">0</label></td>
                                                        </tr>
                                                        <tr class="bg-warning bg-lighten-2 white" style="background-color:#ffd40075!important;">
                                                            <td><label for="inr-200">200</label></td>
                                                            <td> <img src="../app-assets/200.png"style="height: 30px;"></td>
                                                            <td><input id="inr-200" type="number" name="twohundred" step="1" min="0" onchange="cal3()"></td>
                                                            <td><label id="out200">0</label></td>
                                                        </tr>
                                                        <tr class="bg-info bg-lighten-2 white" style="background-color:#0b9abd66!important;">
                                                            <td><label for="inr-100">100</label></td>
                                                            <td> <img src="../app-assets/100.png"style="height: 30px;"></td>
                                                            <td><input id="inr-100" type="number" name="onehundred" step="1" min="0" onchange="cal4()"></td>
                                                            <td><label id="out100">0</label></td>
                                                        </tr>
                                                        <tr class="bg-success bg-lighten-2 white" style="background-color:#15f4ee6e!important;">
                                                            <td><label for="inr-50">50</label></td>
                                                            <td> <img src="../app-assets/50.png"style="height: 30px;"></td>
                                                            <td><input id="inr-50" type="number" name="fifty" step="1" min="0" onchange="cal5()"></td>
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
                                                                <input type="number" name="account" class="form-control" id="account" placeholder="Account Number">
                                                            </div>
                                                        </div>
                                                        
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="ifcode">IFSC Code</label>
                                                                <input type="text" name="ifcode" class="form-control" id="ifcode" placeholder="IFSC Code">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="bankname">Bank Name</label>
                                                                <input type="text" name="bankname" class="form-control" id="bankname" placeholder="Bank Name">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="cname">Account Holder Name</label>
                                                               <input type="text" id="cname" class="form-control" name="cname" value="" placeholder="Name">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <div class="form-group">
                                                                <label for="totalamt">Total Amount</label>
                                                                <input type="text" id="totalamts" class="form-control PAN" placeholder="Total Amount" name="totalamts" value="">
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
                                                                <input type="number" name="cheque" minlength="17" maxlength="20" onkeypress='validate(event)' class="form-control" id="cheque" placeholder="Cheque Number">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="tm">Cheque Amount</label>
                                                                <input type="number" name="tm" class="form-control" id="tm" placeholder="Amount">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="bkname">Bank Name</label>
                                                                <input type="text" name="bkname" class="form-control" id="bkname" placeholder="Bank Name">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="form-group">
                                                                <label for="cuname">Drawer of the Cheque</label>
                                                               <input type="text" id="cuname" class="form-control"  name="cuname" value="" placeholder="Name">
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
                                                                <input type="text" name="upiaccount" class="form-control" id="account" placeholder="UPI ID">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="upimobile">Mobile Number</label>
                                                                <input type="text" name="upimobile" minlength="10" maxlength="10" onkeypress='validate(event)' class="form-control" id="upimobile" placeholder="Mobile Number">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
    									</div>
                                        <div class="row" style="margin-top:30px;">
                                            <div class="col-md-6">
            									<div class="form-group">
            										<label for="eventInput31">Payment Proof*</label>
            										<input type="file" id="paymentproof" class="form-control" placeholder="" name="paymentproof">
            									</div>
            								</div>
            							</div>
							            
										<h3 style="margin-top:30px;"><span style="background:black;color:white">Channel Partner Details :&nbsp;</span></h3><br>
										<div class="row">
										    <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="eventInput30">Name of Sourcing Manager*</label>
                                                    <select class="form-control source" name="source_id" onchange="cpdetails()">
                                                        <option value=""></option>
                                                        <?php
                                                            $sql5 = "SELECT * FROM Staff a INNER JOIN Assign_Project b ON FIND_IN_SET(a.staff_id, b.Sourcing_Manager) WHERE a.role_id='3' AND a.status='1' AND b.project_id='$sessionprojectid'";
                                                            $result5 = mysqli_query($con, $sql5);
                                                            while ($row5 = mysqli_fetch_array($result5)) {
                                                                $sour = $row5['fullname'];
                                                                $sourid = $row5['staff_id'];
                                                                echo '<option value="'.$sourid.'">'.$sour.'</option>';
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                            
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="cpid">CP Name</label>
                                                    <select name="cpid" id="cpid" class="cpid select2-tags form-control">
                                                        <option value="" selected> </option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <h3><span style="background:black;color:white">Other :&nbsp;</span></h3><br>
                                        <div class="row">
                                            
											<div class="col-md-6">
											    <div class="form-group">
               									    <label>Closing Manager</label>
               									    <select class="form-control" name="close_id">
													    <option value=""></option>
													    <?php
													        $sql5="SELECT * FROM Staff a inner join Assign_Project b on FIND_IN_SET(a.staff_id, b.Closing_Manager) where a.role_id='4' and a.status='1' and b.project_id='$sessionprojectid'";
                                                            $result5=mysqli_query($con,$sql5);
                                                            while($row5 = mysqli_fetch_array($result5)) {
                                                                $close = $row5['fullname'];
                                                                $closeid = $row5['staff_id'];
                                                                
                                                                echo '<option value="'.$closeid.'">'.$close.'</option>';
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
													        $sql5="SELECT * FROM Staff a inner join Assign_Project b on FIND_IN_SET(a.staff_id, b.Telecaller) where a.role_id='8' and a.status='1' and b.project_id='$sessionprojectid'";
                                                            $result5=mysqli_query($con,$sql5);
                                                            while($row5 = mysqli_fetch_array($result5)) {
                                                                $tele = $row5['fullname'];
                                                                $teleid = $row5['staff_id'];
                                                                
                                                                echo '<option value="'.$teleid.'">'.$tele.'</option>';
                                                            }
                                                        ?>
													</select>
												</div>
											</div>
										</div>
										<div class="radio-container" style="display:flex; justify-content:center; gap:10px;">
                                            <!--<label><input type="radio" id="booked" name="booked" value="Booked" checked>Register</label>-->
                                            <label><input type="radio" id="hold" name="booked" value="Sold" checked>Sold</label>
                                        </div>
											<div class="form-actions text-center">
										        <button type="button" class="btn btn-warning mr-1"><i class="ft-x"></i>Cancel</button>
										        <button type="submit" name="submit" onclick="ValidateAadhaar()"class="btn btn-primary"><i class="fa fa-check-square-o"></i>Save</button>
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
			
			<?php include('footer.php'); ?>
			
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
<!-----------for hide show form--------------->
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
    <script>
        function setTodayDate() {
            var dateInput = document.getElementById('dateInput')
            var today = new Date();
            var year = today.getFullYear();
            var month = ('0' + (today.getMonth() + 1)).slice(-2);
            var day = ('0' + today.getDate()).slice(-2);
            
            var todayFormatted = year + '-' + month + '-' + day;
            dateInput.value = todayFormatted;
        }
    </script>
    <script>
    function cpdetails() {
        var source = $(".source option:selected").val();
        if (source) {
            $.ajax({
                type: "POST",
                url: "Getcpvalue.php",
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
    var wing = $(".wing option:selected").val();
    var projectname0=document.getElementById('project_id').value;
    var action = "flat";
    
        if (wing) {
            $.ajax({
                type: "POST",
                url: "../ClosingManager/Getdropvalue.php",
                data: { wing: wing, action: action ,projectname0:projectname0 }
            }).done(function (data) {
                var response = $.parseJSON(data);
                console.log(response);
                var options = []; // Array to store unique options
                
                var length = response.length;
                for (var i = 0; i < length; i++) {
                    var ftype = response[i].flat_type;
                    if (ftype && !options.includes(ftype)) { // Check if ftype is not empty and not already added
                        options.push(ftype); // Add ftype to the options array
                    }
                }
                
                var output = '<option></option>';
                for (var j = 0; j < options.length; j++) {
                    output += '<option value="' + options[j] + '">' + options[j] + '</option>';
                }
                
                if (output === "") {
                    output = '<option></option>';
                }
                
                $("#flattype").html(output);
            }).fail(function () {
                var output = "<option></option>";
                $("#flattype").html(output);
            });
        } else {
            var output = "<option></option>";
            $("#flattype").html(output);
        }
    }

   function buildingflattype() {
    var flatty = $(".flattype option:selected").val();
    var projectname0=document.getElementById('project_id').value;
    var wing0=document.getElementById('wing').value;
    var action = "";
    
        if (flatty) {
            $.ajax({
                type: "POST",
                url: "../ClosingManager/Getdropvalue.php",
                data: { flatty: flatty, action: action ,projectname0:projectname0, wing0:wing0}
            }).done(function (data) {
                var response = $.parseJSON(data);
                console.log(response);
                var output = "";
                
                var length = response.length;
                if (length !== '0') {
                    for (var i = 0; i < length; i++) {
                        var flno = response[i].flat;
                        var flarea = response[i].flat_area;
                        var availability = response[i].availability;
                        if (flno !=='') {
                            if(availability==='' || availability==='Availabel'){
                            output += '<option value="' + flno + '" class="text-info">' + flno + ' (' + flarea + ')</option>';
                            }else if(availability==='Booked'){
                            output += '<option value="' + flno + '" class="text-success" disabled>' + flno + ' (' + flarea + ')  Booked</option>';
                            }else if(availability==='Hold'){
                            output += '<option value="' + flno + '" class="text-warning" disabled>' + flno + ' (' + flarea + ') Hold</option>';
                            }else  if(availability==='Refuge'){
                            output += '<option value="' + flno + '" class="text-info" disabled>' + flno + ' (' + flarea + ')  Refuge</option>';
                            }
                             document.getElementById("flareaInput").value = flarea;
                        }
                    }
                }
                
                if (output === "") {
                    output = '<option></option>';
                }
                
                $("#flatno").html(output);
            }).fail(function () {
                var output = "<option></option>";
                $("#flatno").html(output);
            });
        } else {
            var output = '<option></option>'; // Add initial blank option
            $("#flatno").html(output);
        }
    }
    
    function getflatcost(){
        var flatno1 = $(".flatno option:selected").val();
        var projectname1=document.getElementById('project_id').value;
        var wing1=document.getElementById('wing').value;
        var flattype1=document.getElementById('flattype').value;
        $.ajax({
            type:"POST",
            url:"../ClosingManager/Getflatcost.php",
            data:{flatno1:flatno1, projectname1:projectname1, wing1:wing1, flattype1:flattype1},
            success:function(data){
                var response = $.parseJSON(data);
				console.log(response);
				$('#flatcost').val(response.flat_cost);
            }
        })
    };
</script>
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <script src="../app-assets/js/scripts/forms/select/form-select2.min.js"></script>

  </body>
</html>