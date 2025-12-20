<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include('../db.php');

    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
        $tdate = date('Y-m-d');
        
		$logo="SELECT * FROM `logo`";
        $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        { $logoimage=$logorow['image'];}
        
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
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <!--<link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!--<link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css">-->
    <!--<link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">-->
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
    <!-- END: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
    <link href="../app-assets/vendors/css/forms/selects/select2.min.css" rel="stylesheet"/>
    <style>
    .invoice {
      width: min(800px,90vw);
      font: 100 1rem 'Times New Romar';
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }
    .invoice-wrapper {
      display: flex;
      justify-content: space-between;
    }
    .invoice-company { text-align: right; }
    .invoice-company-name {
      font-size: 1.4rem;
      margin: 1.25rem;
    }
    .invoice-company-address {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .invoice-logo {
      width: 5rem;
      height: 5rem;
    }
    .invoice-billing-company {
      font-size: 0.65rem;
      margin-bottom: 0.25rem;
    }
    .invoice-billing-address {
      display: flex;
      flex-direction: column;
      gap: 0.25rem;
    }
    .invoice-info {
      display: flex;
      justify-content: space-between;
      gap: 2rem;
      margin: 0.1rem 0;
    }
    .invoicetable { width: 100%; }
    .invoice-table, th, td { border-collapse: collapse; }
    th, td {
      width: calc((600px - 3rem) / 4);
      text-align: center;
      padding: 0.75rem;
    }
    tr:nth-of-type(1) { background-color: rgba(0,0,0,0.2); }
    tr:nth-of-type(2), tr:nth-of-type(3) { border-bottom: 0.5px solid rgba(0,0,0,0.25); }
    .invoice-total { font-weight: 900; }
    .invoice-print {
      font-size: 1.25rem;
      margin: 0 auto;
      cursor: pointer;
      border: 1.25px solid black;
      border-radius: 50%;
      padding: 0.6rem;
    }
    .invoice-print:active {
      background-color: black;
      color: white;
    }
    </style>
  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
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
            						<div class="card-content collapse show">
            							<div class="card-body">
                              			    <form class="form">
                              			        <div class="row">
                                  			        <div class="col-md-3">
                    									<label for="bank">Date</label>
                    									<input type="date" id="date" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    								</div>
                                  			        <div class="col-md-3">
                    									<label for="bank">Add percentage</label>
                    									<input type="number" id="percen" class="form-control" onkeyup="getdata()" required>
                    								</div>
                    								<div class="col-md-3">
                    									<label for="bookid">Select Flat</label>
                    									<select id="bookid" class="bookid select2-tags form-control" onchange="getdata()" required>
                                                            <option value="" selected> </option>
                                                            <?php
                                                                $query2 = "SELECT i.flat, i.wing, i.book_id, b.fname1, b.lname1 FROM inventery i inner join Booking b ON i.book_id=b.booking_id where i.status='1' and i.building='$sessionprojectid' and i.availability!=''";
                                                                $result2 = mysqli_query($con, $query2);
                                                                while ($row2 = mysqli_fetch_array($result2)) {
                                                                    $flat1 = $row2['flat'];
                                                                    $wing1 = $row2['wing'];
                                                                    $bookid1 = $row2['book_id'];
                                                                    $fname1 = $row2['fname1'];
                                                                    $lname1 = $row2['lname1'];
                                                                    echo '<option value="'.$bookid1.'">'.$wing1.'-'.$flat1.' - '.$fname1.' '.$lname1.'</option>';
                                                                }
                                                            ?>
                                                        </select>
                    								</div>
									            </div>
						                    </form>
										</div>
									</div>
								</div>
							</div>
							
							<div class="card">
						        <div class="card-header">
            						<div class="card-content collapse show">
            							<div class="card-body">
                              			    <form class="form" action="doc/demanddraft.php" method="POST" enctype="multipart/form-data">
                              			        <div class="row">
                                  			        <div class="col-md-3 p-1">
                    									<label>Applicant name</label>
                    									<input type="text" name="applicantname" class="form-control" id="applicantname0">
                    								</div>
                    								<input type="hidden" name="bookid" id="bookid0">
                    								<input type="hidden" name="percen" id="percen0">
                    								<input type="hidden" name="date" id="date0">
                    								<div class="col-md-3 p-1">
                    									<label>Co-Applicant name</label>
                    									<input type="text" name="coapplicantname" class="form-control" id="coapplicantname0">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>Flat No.</label>
                    									<input type="text" name="flatno" class="form-control" id="flatno0">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>Wing</label>
                    									<input type="text" name="wing" class="form-control" id="wing0">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>Usable area</label>
                    									<input type="text" name="areause" class="form-control" id="areause0">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>Agreement Value</label>
                    									<input type="text" name="pack2" class="form-control" id="agrval20">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>% value</label>
                    									<input type="number" name="perprice" class="form-control" id="perprice0">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>Less Paid of</label>
                    									<input type="text" name="ddamt" class="form-control" id="ddamt0">
                    								</div>
                    								<div class="col-md-2 p-1">
                    									<label>Remaining Amount</label>
                    									<input type="text" name="remaingamt" class="form-control" id="remaining0">
                    								</div>
        								            <div class="col-md-2 p-1 text-center" style="align-content:end;">
        										        <button type="submit" name="submit" class="btn btn-primary">Preview</button>
    									            </div>
									            </div>
						                    </form>
										</div>
									</div>
								</div>
							</div>
							
						</div>
					</div>
				</section>
			</div>
		</div>
	</div>
	
    <?php include('footer.php'); ?>
    
    <script>
        function getdata() {
            var bookid = $('#bookid').val();
            var percen = $('#percen').val();
            var date = $('#date').val();
            
            $('#bookid0').val(bookid);
            $('#percen0').val(percen);
            $('#date0').val(date);
            
            $.ajax({
                type: "POST",
                url: "get_details.php",
                data: { bookid: bookid, percen: percen },
                success: function (data) {
                    try {
                        var response = JSON.parse(data);  // Parsing the JSON response
                        
                        if (response.booking_data) {
                            // Populate form fields with booking data
                            $('#applicantname0').val((response.booking_data.fname1 || '') + ' ' + (response.booking_data.lname1 || ''));
                            $('#coapplicantname0').val((response.booking_data.fname2 || '') + ' ' + (response.booking_data.lname2 || ''));
                            $('#flatno0').val(response.booking_data.flat_no || '');
                            $('#wing0').val(response.booking_data.wing || '');
                            $('#areause0').val(response.booking_data.area_use || '');
                            $('#agrval20').val(response.booking_data.agreementvalue || '');
                        }
                        
                        if (response.total_payment !== undefined) { $('#ddamt0').val(response.total_payment); }
                        
                        var pack2 = parseFloat($('#agrval20').val()) || 0;
                        var ddamt = parseFloat($('#ddamt0').val()) || 0;
                        
                        if (pack2 && percen) {
                            var remaining121 = parseFloat(pack2);
                            var perprice = (remaining121 * parseFloat(percen)) / 100;
                            $('#perprice0').val(perprice);
                        }
                        
                        var remaining = perprice - ddamt;
                        $('#remaining0').val(remaining);
                        
                        // Calculate the perprice if total_payment and percentage are provided
                        
                    } catch (error) {
                        console.error("Error parsing JSON response: ", error);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error: " + status + " - " + error);
                }
            });
        }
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