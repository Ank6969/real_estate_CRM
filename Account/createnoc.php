<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include('../db.php');

    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
        
		$logo="SELECT * FROM `logo`";
        $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        { $logoimage=$logorow['image'];}
         
        if (isset($_POST['submit'])) {
            // Get form values
            $date = $_POST['date'];
            $bank = $_POST['bank'];
            $flat = $_POST['flat'];
            
            if ($bank == "HDFC") {
                header("Location: doc/hdfc_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "Tata Capital") {
                header("Location: doc/tata_capital_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "IDBI") {
                header("Location: doc/idbi_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "ICICI") {
                header("Location: doc/icici_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "AAVAS Financiers Ltd") {
                header("Location: doc/aavas_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "GIC Housing Finance Ltd") {
                header("Location: doc/gic_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "Bandhan Bank Ltd") {
                header("Location: doc/bandhan_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "Bajaj Housing Finance Ltd") {
                header("Location: doc/bajaj_page.php?date=$date&bookid=$flat");
            } elseif ($bank == "Axis Bank") {
                header("Location: doc/axis_page.php?date=$date&bookid=$flat");
            }
            
            exit();
        }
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
                              			    <form class="form" id="form" method="POST">
                              			        <div class="row">
                                  			        <div class="col-md-3">
                    									<label for="bank">Date</label>
                    									<input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>">
                    								</div>
                                  			        <div class="col-md-3">
                    									<label for="bank">Choose Bank</label>
                    									<select name="bank" id="bank" class="form-control" required>
                                                            <option value="HDFC" selected>HDFC</option>
                                                            <option value="Tata Capital" selected>Tata Capital</option>
                                                            <option value="IDBI" selected>IDBI</option>
                                                            <option value="ICICI" selected>ICICI</option>
                                                            <option value="AAVAS Financiers Ltd" selected>AAVAS Financiers Ltd</option>
                                                            <option value="GIC Housing Finance Ltd" selected>GIC Housing Finance Ltd</option>
                                                            <option value="Bandhan Bank Ltd" selected>Bandhan Bank Ltd</option>
                                                            <option value="Bajaj Housing Finance Ltd" selected>Bajaj Housing Finance Ltd</option>
                                                            <option value="Axis Bank" selected>Axis Bank</option>
                                                        </select>
                    								</div>
                    								<div class="col-md-3">
                    									<label for="flat">Select Flat</label>
                    									<select name="flat" id="flat" class="flat select2-tags form-control" required>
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
        								            <div class="col-md-3" style="align-self:end; text-align-last:center;">
        										        <button type="submit" name="submit" class="btn btn-primary">
        											        <i class="fa fa-check-square-o"></i> Create
        										        </button>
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