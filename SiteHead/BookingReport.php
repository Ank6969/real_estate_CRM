<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectids = $_SESSION['project_id'];
    $sessionvisit = $_GET['visit'];
    $sessioncp = $_GET['cp'];
    $sessionsource = $_GET['sourcemanager'];
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Booking Report</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: 0px;
        margin-left: 0px;
    }
    .dropdown-toggle::after {
        font-size: .8rem;
        font-family:FontAwesome;
        content: "\f105"!important;
        border: none!important;
        position: relative;
        top: 0;
        right: 0;
        padding: 0 2px 0 6px;
        margin: 0 0.3em 0 0;
        vertical-align: 0;
    }
    dataTables_wrapper thead, .dataTables_wrapper thead th, .dataTables_wrapper.no-footer, .dataTables_wrapper.no-footer th, table.dataTable thead, table.dataTable thead th, table.dataTable.no-footer, table.dataTable.no-footer th {
        border-bottom: transparent;
        font-size: small;
    }
    .btn-secondary {
        border-color: #00acd6!important;
        /* color: #FFF; */
    }
    .btn-secondary, .color-info.secondary {
        background-color: #dda620!important;
    }
    .select2-selection__clear{
        display: none;
        background: #00c0ef;
    }
    table.dataTable thead th, table.dataTable thead td {
        padding: 9px 13px!important;
        border-bottom: 1px solid #111;
    }
    .main-menu.menu-dark .navigation>li>a {
        padding: 7px 0px 7px 17px!important;
    }
    .main-menu.menu-native-scroll .main-menu-content {
        overflow-y: hidden!important;
    }
    .table {
        /* width: 100%; */
        /* margin-bottom: 1rem; */
        color: #000000!important;
    }
    </style>
    <style>
    .abcd{
        font-weight: 700;
        color: #000c;
    }
    /* Default styles for the table */
    .table1 {
        height: 50%;
        width: 50%;
        border-spacing: 10px;
    }
    .table1 th,
    .table1 td {
        padding: 7px 78px;
        text-align: center;
    }
    .table1 th:last-child,
    .table1 td:last-child {
        padding-right: 80px;
    }
    /* Responsive styles for the table - Small screens */
    @media (max-width: 576px) {
        .table1 {
            width: 100%;
            font-size: 10px;
        }
        #date0{
            padding: 7px 9px!important;
        }
        .table1 th,
        .table1 td {
            padding: 7px 9px;
        }
        .table1 th:last-child,
        .table1 td:last-child {
            padding-right: 5px;
        }
    }
    /* Responsive styles for the table - Medium screens */
    @media (min-width: 577px) and (max-width: 768px) {
        .table1 {
            width: 100%;
            font-size: 14px;
        }
        .table1 th,
        .table1 td {
            padding: 7px 45px;
        }
        .table1 th:last-child,
        .table1 td:last-child {
            padding-right: 10px;
        }
    }
    /* Responsive styles for the table - Large screens */
    @media (min-width: 769px) and (max-width: 1024px) {
        .table1 {
            width: 80%;
            font-size: 16px;
        }
        .table1 th,
        .table1 td {
            padding: 7px 20px;
        }
        .table1 th:last-child,
        .table1 td:last-child {
            padding-right: 20px;
        }
    }
    /* Responsive styles for the table - Extra large screens */
    @media (min-width: 993px)  and (max-width: 1024px) {
        .table1 {
            width: 50%;
            font-size: 18px;
        }
        .table1 th,
        .table1 td {
            padding: 7px 65px;
        }
        .table1 th:last-child,
        .table1 td:last-child {
            padding-right: 80px;
        }
    }
    .modal-header{
        border-bottom: 6px solid #626e82 !important;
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
            <div class="row">
                <div class="col-md-12">
                    <form method="GET">
                    <div class="card border-left-warning border-left-3 border-right-warning border-right-3">
                        <div class="card-header">
                            <center><h1 class="card-title">Booking Report</h1></center><hr><br>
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
                    </div>
                </div>
                </form>
                
        <div class="card border-left-warning border-left-3 border-right-warning border-right-3">
            <div class="card-content collapse show">
                <div class="card-body card-dashboard">	
                    
                    <div class="row">
                        
                        <p class="card-text"></p>
                        <div class="table-responsive"style="padding: 15px;">
                        <div class="row" style="float: right;">
                            <ol><i class="fa fa-user" style="color:lightgreen;font-size:20px"aria-hidden="true"></i> Booked &nbsp;&nbsp;
                                <i class="fa fa-user" style="color:#d3ac2b;font-size:20px"aria-hidden="true"></i>Hold &nbsp;&nbsp;
                            </ol>
                        </div>
                        <?php
                        if (!empty($_GET['date_range'])) {
                            $date_range = $_GET['date_range'];
                            $date_range_parts = explode(" - ", $date_range);
                            $start_date = date('Y-m-d', strtotime($date_range_parts[0]));
                            $end_date = date('Y-m-d', strtotime($date_range_parts[1]));
                            
                            $query = "SELECT * FROM `Booking` WHERE status='1' AND date BETWEEN '$start_date' and '$end_date'";
                            } else{ $query = "SELECT * FROM `Booking` WHERE status='1'";}
                            
                            // if($sessionvisit == ' ' and $sessionsource == ' ' and $sessioncp == ' '){
                            //     $query = "SELECT * FROM `Booking` WHERE status='1' AND date BETWEEN '$start_date' and '$end_date'";
                            // }
                            if ($sessionprojectids !== ' ') {
                              $query .= " AND project_id='$sessionprojectids'";
                            }
							$result=mysqli_query($con,$query);
							if (mysqli_affected_rows($con)) {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                echo '<thead>';
                                echo '<tr>';
                                echo '<th>SrNo</th>';
                                echo '<th>Date</th>';
                                echo '<th>Flat No.(Area)</th>';
                                echo '<th>Wing</th>';
                                echo '<th>Full Name</th>';
                                echo '<th>Mobile No.</th>';
                                echo '<th>Email</th>';
                                echo '<th>Aadhar / Pan No.</th>';
                                echo '<th>Location</th>';
                                echo '<th>Show All</th>';
                                echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                                $counter = 0;
                                while ($row = mysqli_fetch_array($result)) {
                                    $id2 = $row['booking_id'];
                                    $date = $row['date'];
                                    $date1 = date('d-m-Y', strtotime($date));
                                    $time = $row['time'];
                                    $custid = $row['customer_id'];
                                    $cpid = $row['cp_id'];
                                    $projectid = $row['project_id'];
                                    $srcid = $row['src_id'];
                                    $closeid = $row['close_id'];
                                    $flatno = $row['flat_no'];
                                    $wing = $row['wing'];
                                    $areause = $row['area_use'];
                                    $fname1 = $row['fname1'];
                                    $lname1 = $row['lname1'];
                                    $mobile1 = $row['mobile1'];
                                    $mobile2 = $row['mobile2'];
                                    $email1 = $row['email1'];
                                    $aadhar1 = $row['aadhar1'];
                                    $pan1 = $row['pan1'];
                                    $address1 = $row['address1'];
                                    $status = $row['status'];
                                    $booked = $row['booked'];
                                    
                                    $bgColor = '';
                                    if ($booked == 'Booked') {
                                        $bgColor = 'background-color: lightgreen;';
                                    } elseif ($booked == 'Hold') {
                                        $bgColor = 'background-color: #FAE388;';
                                    }
                                    
                                    echo '<tr class="odd gradeX" style="' . $bgColor . '">';
                                    echo '<td>' . ++$counter . '</td>';
                                    echo '<td>' . $date1 . '</td>';
                                    echo '<td>' . $flatno . ' &nbsp;(' . $areause . ')</td>';
                                    echo '<td>' . $wing . '</td>';
                                    echo '<td><a href="BookingFormPrint.php?bookid=' . $id2 . '">' . $fname1 . ' ' . $lname1 . '</a></td>';
                                    echo '<td>' . $mobile1 . ' / ' . $mobile2 . '</td>';
                                    echo '<td>' . $email1 . '</td>';
                                    echo '<td>' . $aadhar1 . ' / ' . $pan1 . '</td>';
                                    echo '<td>' . $address1 . '</td>';
                                    echo '<td><a href="#" onclick="abc('.$id2.')" data-toggle="modal" data-target="#zoomIn">Show All</a></td>';
                                    echo '</tr>';
                                }
                                echo '</tbody>';
                                echo '</table>';
                            }
							// mysqli_close($con);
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
</div>
	
    <script>
    $(document).ready(function() {
        $('#cpreport').DataTable({
            
            dom: 'Bfrtip',
            buttons: [{
                extend: 'collection',
                text: '<i class="fa fa-download"></i> Download',
                className: 'btn-icon',
                buttons: [{
                    extend: 'excelHtml5',
                    autoFilter: true,
                    sheetName: 'Exported data',
                    text: '<i class="fa fa-file-excel-o"></i> Excel',
                    className: 'btn-icon',
                },
                {
                    extend: 'pdfHtml5',
                    orientation: 'landscape',
                    download: 'open',
                    text: '<i class="fa fa-file-pdf-o"></i> PDF',
                    className: 'btn-icon',
                },
                {
                    extend: 'copy',
                    text: '<i class="fa fa-copy"></i> Copy',
                    className: 'btn-icon',
                },
                {
                    extend: 'print',
                    text: '<i class="fa fa-print"></i> Print',
                    className: 'btn-icon',
                }]
            }]
        });
    });
    </script>
    
    <?php include('footer.php'); ?>
    <?php include('../popups/showbookdata.php') ?>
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