<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

 $id=$_SESSION['username'];
 $sessionprojectid = $_SESSION['project_id'];
 
 $receptiongetid = $_GET['reception'];
?>
<?php
		$query="SELECT * FROM `Assign_Project` WHERE project_id='$sessionprojectid'";
            $result=mysqli_query($con,$query);
            while($row1=mysqli_fetch_array($result))
            {
            $closid=$row1['Closing_Manager'];
            }	
            $perclose = explode(',' , $closid);
        
        $logo="SELECT * FROM `logo`";
            $logores=mysqli_query($con,$logo);
            while($logorow=mysqli_fetch_array($logores))
            {
                $logoimage=$logorow['image'];
            }
            
        $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $fname=$row1['fullname'];
        $staff_id=$row1['staff_id'];
        $staffimage=$row1['staff_image'];
        }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Booking List</title>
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
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        
        <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="padding-bottom:0;">
                    <h4 class="card-title">Booking List</h4>
                    <form method="GET">
                        <div class="dropdown dropdown-language nav-item" style="align-self:center;">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="reportrange">Date Range:</label>
                                        <input placeholder="Select a date range" class="form-control" id="reportrange" name="date_range" type="text">
                                        <span></span>
                                    </div>  
                                </div>
                                
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="product_pr_date_filter">&nbsp;</label><br>
                                        <button class="btn btn-primary" id="submit" name="submit">Show report</button>
                                    </div>  
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                            
						<?php
							if (!empty($_GET['date_range'])) {
                            $date_range = $_GET['date_range'];
                            $date_range_parts = explode(" - ", $date_range);
                            $start_date = date('Y-m-d', strtotime($date_range_parts[0]));
                            $end_date = date('Y-m-d', strtotime($date_range_parts[1]));
                            
                            $query = "SELECT * FROM `Booking` where status='1' and project_id='$sessionprojectid' and date BETWEEN '$start_date' and '$end_date'";
                            } else{ $query = "SELECT * FROM `Booking` where status='1' and project_id='$sessionprojectid'";}
                            
							$result=mysqli_query($con,$query);
							if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                    echo'<thead>';
                                    echo'<tr>';
                                    echo'<th>Date</th>';
                                    echo'<th>Name</th>';
                                    echo'<th>Mobile</th>';
                                    echo'<th>Flat No</th>';
                                    echo'<th>Wing</th>';
                                    echo'<th>Flat Type</th>';
                                    echo'<th>Visit</th>';
                                    echo'<th>Booking Status</th>';
								    
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									$id=$row['booking_id'];
									$date=$row['date'];
									$fname=$row['fname1'];
									$lname=$row['lname1'];	
									$phone=$row['mobile1'];
									$wing=$row['wing'];
									$flat_no=$row['flat_no'];
									$flat_type=$row['flat_type'];
									$visit_by=$row['visit_by'];
									$booked=$row['booked'];
									
                                    echo'<tr class="odd gradeX">';
                                       
                                    echo'<td>'.$date.'</td>';
                                    echo'<td>'.$fname.' '.$lname.'</td>';
                                    echo'<td>'.$phone.'</td>';
                                    echo'<td>'.$flat_no.'</td>';
                                    echo'<td>'.$wing.'</td>';
                                    echo'<td>'.$flat_type.'</td>';
                                    echo'<td>'.$visit_by.'</td>';
                                    echo'<td>'.$booked.'</td>';
									
                                    echo'</tr>';
									}
                                    echo'</tbody>';
                                echo'</table>';
							}
							mysqli_close($con);
						?>
					</div>
					
				</div>
            </div>
        </div>
    </div>
    
  </div>
                    </div>
                </div>
            </div>
    <!-- END: Content-->
    
    <?php include('footer.php'); ?>
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/tables/jszip.min.js"></script>
    <script src="../app-assets/vendors/js/tables/pdfmake.min.js"></script>
    <script src="../app-assets/vendors/js/tables/vfs_fonts.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.html5.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.print.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.colVis.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    
    <script>
        $(function() {
            var start = moment(<?php if(!empty($start_date)){ echo '"'.$start_date.'"'; }?>);
            var end = moment(<?php if(!empty($end_date)){  echo '"'.$end_date.'"' ;}?>);
            function cb(start, end) {
                // Update start based on selected range
                if (end.isSame(moment(), 'day')) {
                    // If the selected range is "Today"
                    start = moment().subtract(1, 'days');
                } else if (end.isSame(moment().subtract(29, 'days'), 'day')) {
                    // If the selected range is "Last 30 Days"
                    start = moment().subtract(29, 'days');
                } else if (end.isSame(moment().subtract(6, 'days'), 'day')) {
                    // If the selected range is "Last 7 Days"
                    start = moment().subtract(6, 'days');
                } else {
                    // Custom range selection
                    start = start.clone();
                }
            }
            $('#reportrange').daterangepicker({
                startDate: start.format('YYYY/MM/DD') ,
                endDate: end.format('YYYY/MM/DD') ,
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                    'Last 7 Days': [moment().subtract(6, 'days'), moment()],
                    'Last 30 Days': [moment().subtract(29, 'days'), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [
                        moment().subtract(1, 'month').startOf('month'),
                        moment().subtract(1, 'month').endOf('month')
                    ]
                },
                locale: {
            format: "YYYY/MM/DD"
            }
            }, cb);
            cb(start, end);
        });
    </script>
    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->

  </body>
  <!-- END: Body-->
</html>