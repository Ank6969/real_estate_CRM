<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    
    $bid = $_GET['bookid'] ?? '';

  	$query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row1=mysqli_fetch_array($result1))
    { $logoimage=$row1['image']; }
    
    $query5="SELECT * FROM `Booking` WHERE booking_id='$bid' AND status='1'";
    $result5=mysqli_query($con,$query5);
    while($row5=mysqli_fetch_array($result5))
    {
        $booking_id = $row5['booking_id'];
        $customer_id = $row5['customer_id'];
        $date = $row5['date'];
        $flat_no = $row5['flat_no'];
        $wing = $row5['wing'];
        $area_use = $row5['area_use'];
        $flat_type = $row5['flat_type'];
        $fname1 = $row5['fname1'];
        $lname1 = $row5['lname1'];
        $fname2 = $row5['fname2'];
        $lname2 = $row5['lname2'];
        $mobile1 = $row5['mobile1'];
        $mobile3 = $row5['mobile3'];
        $email1 = $row5['email1'];
        $aadhar1 = $row5['aadhar1'];
        $pan1 = $row5['pan1'];
        $address1 = $row5['address1'];
        $loan = $row5['loan'];
        $rec_amt = $row5['rec_amt'];
        $token_pay = $row5['token_pay'];
        $unitcost = $row5['unitcost'];
        $agreementvalue = $row5['agreementvalue'];
        $stampduty = $row5['stampduty'];
        $registration = $row5['registration'];
        $gst = $row5['gst'];
        $societydevlopment = $row5['societydevlopment'];
        $legal = $row5['legal'];
        $parking = $row5['Parking'];
        $maintenance = $row5['maintenance'];
        $amenitiescharges = $row5['amenitiescharges'];
        $othercharges = $row5['othercharges'];
        $totalpack = $row5['totalpack'];
        $pack2 = $row5['pack2'];
        $downpay = $row5['downpay'];
        
        $frombank = (float)$pack2 - (float)$downpay;
    }
    
    $query2="SELECT * FROM `payment` WHERE bookid='$bid'";
    $result2=mysqli_query($con,$query2);
    $totalpay = 0;
    while($row2=mysqli_fetch_array($result2)){
        $pay = (float) $row2['pay'];
        $totalpay += $pay;
    }
    
    $totalpending = $pack2 - $totalpay;
    
    $dt1 = date('Y-m-d');
    
    if(isset($_POST["save"])) {
        $pro_id = mysqli_real_escape_string($con, $_POST['pro_id']);
        $pay_book = mysqli_real_escape_string($con, $_POST['pay_book']);
        $pay_date = mysqli_real_escape_string($con, $_POST['pay_date']);
        $pay_amount = mysqli_real_escape_string($con, $_POST['pay_amount']);
        $pay_note = mysqli_real_escape_string($con, $_POST['pay_note']);
        $payfrom = mysqli_real_escape_string($con, $_POST['payfrom']);
        
        if (!empty($_FILES['pay_doc']['name'])) {
            $tmpFilePath5 = $_FILES['pay_doc']['tmp_name'];
            $newFilePath5 = "uploads/proof/" . $_FILES['pay_doc']['name'];
            move_uploaded_file($tmpFilePath5, '../' . $newFilePath5);
            $pay_doc = 'https://' . $_SERVER['SERVER_NAME'] . '/' . $newFilePath5;
        }
        
        $queryp = "INSERT INTO payment(`bookid`,`proid`,`tdate`,`date`,`pay`,`note`,`doc`,`thro`,`status`)
                            VALUES ('$pay_book','$pro_id','$dt1','$pay_date','$pay_amount','$pay_note','$pay_doc','$payfrom','1')";
        if ($con->query($queryp) === TRUE) { }
        
        echo '<script type="text/javascript">
            alert("Done");
            window.location.href="showalldetails.php?bookid='.$bid.'";
        </script>';
    }
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
    
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>All Details</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/pickers/daterange/daterangepicker.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
  </head>
    
  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu-modern 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    
    <?php include('header.php'); ?> 
	
        <!-- BEGIN: Content-->
        <div class="app-content content">
            <div class="content-overlay"></div>
            <div class="content-wrapper">
                <div class="content-header row"></div>
                <div class="content-body">
                    <section class="row flexbox-container">
    				    <div class="col-md-12">
    					    <div class="card">
    						    <div class="card-header">
    					            <h6 class="card-subtitle line-on-side text-center text-muted pt-2" style="font-size:1.5rem!important;margin:auto;font-weight:bold"><p>Client Details</p></h6>
        						    <div class="card-content collapse show">
        							    <div class="card-body">
                          			            <fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                                    <legend style="color:#000">Flat Details</legend>
                        			 				<div class="row">
                        								<div class="col-md-2 form-group"><h4><b>Date</b> :- <?php echo $date ?></h4></div>	
                                                        <div class="col-md-3 form-group"><h4><b>Wing</b> :- <?php echo $wing ?></h4></div>
                        								<div class="col-md-3 form-group"><h4><b>Flat Type</b> :- <?php echo $flat_type ?></h4></div>
                        								<div class="col-md-4 form-group"><h4><b>Flat no.</b> (Flat Area) :- <?php echo $flat_no ?> (<?php echo $area_use ?>)</h4></div>
                                     	    		</div>
                                     	    	</fieldset>
            									<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                                    <legend style="color:#000">Client Information</legend>
            										<div class="row">
            											<div class="col-md-4 form-group"><h4><b>Applicant Name</b> :- <?php echo $fname1 ?> <?php echo $lname1 ?></h4></div>
            											<div class="col-md-4 form-group"><h4><b>Co-Applicant Name</b> :- <?php echo $fname2 ?> <?php echo $lname2 ?></h4></div>
            											<div class="col-md-4 form-group"><h4><b>Mobile Number</b> :- <?php echo $mobile1 ?> <?php echo $mobile3 ?></h4></div>
                                                        <div class="col-md-6 form-group"><h4><b>Aadhar card / Pan card</b> :- <?php echo $aadhar1 ?> / <?php echo $pan1 ?></h4></div>
                                                        <div class="col-md-6 form-group"><h4><b>Address</b> :- <?php echo $address1 ?></h4></div>
            										</div>
            									</fieldset>
            									<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                                    <legend style="color:#000">Cost Sheet</legend>
            										<div class="row">
                                                        <div class="col-md-3 form-group"><h4><b>Unit Cost</b> :- <?php echo $unitcost; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Agreement Value</b> :- <?php echo $agreementvalue; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Stamp Duty</b> :- <?php echo $stampduty; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Registration</b> :- <?php echo $registration; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>GST</b> :- <?php echo $gst; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Society Dev</b> :- <?php echo $societydevlopment; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Legal</b> :- <?php echo $legal; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Parking</b> :- <?php echo $parking; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Maintenance</b> :- <?php echo $maintenance; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Amenities Charges</b> :- <?php echo $amenitiescharges; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Other Charges</b> :- <?php echo $othercharges; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Package 1</b> :- <?php echo $totalpack; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Package 2</b> :- <?php echo $pack2; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4><b>Downpayment</b> :- <?php echo $downpay; ?></h4></div>
                                                        <div class="col-md-3 form-group"><h4 style="width:fit-content; background-color:#28d094!important; padding:5px;"><b>Received Amt</b> :- <b><?php echo $totalpay; ?></b></h4></div>
                                                        <div class="col-md-3 form-group"><h4 style="width:fit-content; background-color:#ff4961!important; padding:5px;"><b>Pending Amt</b> :- <b><?php echo $totalpending; ?></b></h4></div>
                                                    </div>
            									</fieldset>
            									<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                                    <legend style="color:#000">Payments</legend>
                                                    <div class="row">
                                                        <div class="col-md-6 form-group">
                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                                                <h3 class="text-center" style="font-weight:700; border-bottom:1px solid;">O.C. - <?php echo $downpay ?></h3>
                                                            </div>
                                                            <table style="width: 100%; border-collapse: collapse;">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="border:1px solid #000; padding:10px;">Date</th>
                                                                        <th style="border:1px solid #000; padding:10px;">Amount</th>
                                                                        <th style="border:1px solid #000; padding:10px;">Note</th>
                                                                        <th style="border:1px solid #000; padding:10px;">Document</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                        $totaloc = 0;
                                                                        $query2 = "SELECT * FROM `payment` WHERE bookid='$bid' AND status='1' AND thro='oc'";
                                                                        $result2 = mysqli_query($con, $query2);
                                                                        while($row2 = mysqli_fetch_array($result2)) { $totaloc += $row2['pay']; ?>
                                                                            <tr>
                                                                                <td style="border: 1px solid #000; padding: 10px;"><?php echo $row2['date']; ?></td>
                                                                                <td style="border: 1px solid #000; padding: 10px;"><?php echo $row2['pay']; ?></td>
                                                                                <td style="border: 1px solid #000; padding: 10px;"><?php echo $row2['note']; ?></td>
                                                                                <td style="border: 1px solid #000; padding: 10px;">
                                                                                    <?php if($row2['doc']) { ?>
                                                                                        <a href="<?php echo $row2['doc']; ?>" download><i class="fas fa-download"></i> Download</a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?>
                                                                        <tr>
                                                                            <td colspan="2" style="border: 1px solid #000; padding: 10px; text-align: right;">
                                                                                <strong>Total Received : <?php echo $totaloc; ?></strong>
                                                                            </td>
                                                                        </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                        <div class="col-md-6 form-group">
                                                            <div class="col-xl-12 col-lg-12 col-md-12 col-12">
                                                                <h3 class="text-center" style="font-weight:700; border-bottom:1px solid;">Bank - <?php echo $frombank ?></h3>
                                                            </div>
                                                            <table style="width: 100%; border-collapse: collapse;">
                                                                <thead>
                                                                    <tr>
                                                                        <th style="border: 1px solid #000; padding: 10px;">Date</th>
                                                                        <th style="border: 1px solid #000; padding: 10px;">Amount</th>
                                                                        <th style="border: 1px solid #000; padding: 10px;">Note</th>
                                                                        <th style="border: 1px solid #000; padding: 10px;">Document</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <?php
                                                                        $totalbank = 0;
                                                                        $query2 = "SELECT * FROM `payment` WHERE bookid='$bid' AND status='1' AND thro='bank'";
                                                                        $result2 = mysqli_query($con, $query2);
                                                                        while($row2 = mysqli_fetch_array($result2)) { $totalbank += $row2['pay']; ?>
                                                                            <tr>
                                                                                <td style="border: 1px solid #000; padding: 10px;"><?php echo $row2['date']; ?></td>
                                                                                <td style="border: 1px solid #000; padding: 10px;"><?php echo $row2['pay']; ?></td>
                                                                                <td style="border: 1px solid #000; padding: 10px;"><?php echo $row2['note']; ?></td>
                                                                                <td style="border: 1px solid #000; padding: 10px;">
                                                                                    <?php if($row2['doc']) { ?>
                                                                                        <a href="<?php echo $row2['doc']; ?>" download><i class="fas fa-download"></i> Download</a>
                                                                                    <?php } ?>
                                                                                </td>
                                                                            </tr>
                                                                        <?php } ?>
                                                                        <tr>
                                                                            <td colspan="2" style="border: 1px solid #000; padding: 10px; text-align: right;">
                                                                                <strong>Total Received : <?php echo $totalbank; ?></strong>
                                                                            </td>
                                                                        </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </fieldset>
            									<fieldset style="background:#f9f9f9; border:1px solid #000; padding:10px; margin-bottom:20px;">
                                                    <legend style="color:#000">Add Payments</legend>
            										<form method="post" enctype="multipart/form-data">
                                                        <div class="row">
                                                            <div class="col-md-2 form-group">
                                                                <label for="payment_date"><b>Payment Date</b></label>
                                                                <input type="date" class="form-control" id="payment_date" name="pay_date" value="<?php echo $dt1 ?>" required>
                                                            </div>
                                                            <input type="hidden" name="pro_id" value="<?php echo $sessionprojectid ?>" required>
                                                            <input type="hidden" name="pay_book" value="<?php echo $bid ?>" required>
                                                            <div class="col-md-2 form-group row" style="align-self:end;">
                            								    <input type="radio" name="payfrom" id="oc" value="oc" class="form-control">
                            									<label for="oc">O.C.</label>&nbsp;&nbsp;&nbsp;&nbsp;
                            									<input type="radio" name="payfrom" id="bank" value="bank" class="form-control">
                            									<label for="bank">Bank</label>
                            								</div>
                                                            <div class="col-md-2 form-group">
                                                                <label for="payment_amount"><b>Payment Amount</b></label>
                                                                <input type="number" class="form-control" id="payment_amount" name="pay_amount" required>
                                                            </div>
                                                            <div class="col-md-3 form-group">
                                                                <label for="note"><b>Note</b></label>
                                                                <input type="text" class="form-control" id="note" name="pay_note" required>
                                                            </div>
                                                            <div class="col-md-2 form-group">
                                                                <label for="document"><b>Upload Document</b></label>
                                                                <input type="file" class="form-control" id="document" name="pay_doc" required>
                                                            </div>
                                                            <div class="col-md-1 text-right" style="align-content:center;">
                                                                <button type="submit" name="save" value="save" class="btn btn-primary">Save</button>
                                                            </div>
                                                        </div>
                                                    </form>
            									</fieldset>
										</div>
									</div>
								</div>
							</div>
						</div>
					</section>
				</div>
            </div>
        </div>
    <!-- END: Content-->
    
    <?php include('footer.php'); ?>
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/daterange/daterangepicker.js"></script>
    <script src="../app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
    <script src="../app-assets/vendors/js/forms/extended/inputmask/jquery.inputmask.bundle.min.js"></script>
    <script src="../app-assets/js/scripts/forms/extended/form-inputmask.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/forms/icheck/icheck.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/vendors/js/extensions/jquery.steps.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js"></script>
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/vendors/js/forms/repeater/jquery.repeater.min.js"></script>
    <!-- BEGIN: Page JS-->
    
  </body>
</html>