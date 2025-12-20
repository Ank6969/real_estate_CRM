<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
    
    $id=$_SESSION['username'];
    $sessionprojectids = $_GET['project1'] ?? '';
    $sessionvisit = $_GET['visit'] ?? '';
    $sessioncp = $_GET['cp'] ?? '';
    $sessionsource = $_GET['sourcemanager'] ?? '';
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Sourcing Report</title>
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
        @media (min-width: 768px){
    .col-md-2 {
        flex: 0 0 15.66667%;
        max-width: 14.66667%;
    }}
    @media (min-width: 1200px) and (max-width:1500px){
    .col-md-2 {
        flex: 0 0 16.66667%;
        max-width: 20.66667%;
    }
    }
    @media (min-width: 768px) and (max-width:1200px){
    .col-md-2 {
        flex: 0 0 25.66667%;
        max-width: 26.66667%;
    }
    }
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
        color: #000000!important;
    }
    .border-right-warning {
        border-right: 1px solid #d3ac2b;
    }
    .border-left-warning {
        border-left: 1px solid #d3ac2b;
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
                            <center><h1 class="card-title">Sourcing Manager Report</h1></center><hr><br>
                            <div class="dropdown dropdown-language nav-item" style="align-self:center;">
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label>Select Project</label>
                                            <select name="project1" id="project1" class="form-control">
                                            <option value="">Select</option>
                                            <?php
                                                $sql1="SELECT * FROM Project WHERE status='1'";
                                                $result1=mysqli_query($con,$sql1);
                                                while($row1=mysqli_fetch_array($result1))
                                                {
                                                    $project_id1=$row1['project_id'];
                                                    $project_name=$row1['project_name'];
                                                    if($project_id1 == $sessionprojectids){
                                                        echo '<option value="'.$project_id1.'" selected>'.$project_name.'</option>';
                                                    }else{
                                                        echo '<option value="'.$project_id1.'" >'.$project_name.'</option>';}
                                                }
                                              ?>
                                            </select>
                                        </div>
                                    </div>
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
                                        <button class="btn btn-primary" id="submit" type="submit">Show report</button>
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
                                
                                    <div class="col-md-4">
                                        <label>Select Sourcing Manager</label>
                                        <select name="sourcemanager" id="sourcemanager" class="form-control" onchange="updateSessionValue1(this.value)">
                                        <option value="" selected>All</option>
                                        <?php
                                            $sql5="SELECT * FROM Staff a inner join Assign_Project b on FIND_IN_SET(a.staff_id, b.Sourcing_Manager) where a.role_id='3' and a.status='1' and b.project_id='$sessionprojectids'";
                                            
                                            $result5=mysqli_query($con,$sql5);
                                            while($row5 = mysqli_fetch_array($result5)) {
                                                $source = $row5['fullname'];
                                                $sourceid = $row5['staff_id'];
                                                if($sourceid ==$sessionsource ) {
                                                    echo '<option value="'.$sourceid.'" selected>'.$source.'</option>';
                                                } else {
                                                    echo '<option value="'.$sourceid.'">'.$source.'</option>';
                                                }
                                            }
                                        ?>
                                        </select>
                                    </div>
                                
                                    <div class="col-md-4">
                                        <label>Select Channel Partner</label>
                                        <select name="cp" id="cp" class="form-control" onchange="updateSessionValue2(this.value)">
                                        <option value="" selected>All</option>
                                        <?php
                                            if($sessionsource == ' '){
                                                $sql5="SELECT * FROM `CP_Details` where status='1'";
                                            }else{
                                                $sql5="SELECT * FROM CP_Details WHERE Sourcing_ID = '$sessionsource' AND status = '1'";
                                            }
                                            $result5=mysqli_query($con,$sql5);
                                            while($row3=mysqli_fetch_array($result5)){
                                                $cpvalue = $row3['name'];
                                                $cpid = $row3['id'];
                                                if($cpid == $sessioncp ) {
                                                echo '<option value="'.$cpid.'" selected>'.$cpvalue.'</option>';
                                            }else{
                                                echo '<option value="'.$cpid.'">'.$cpvalue.'</option>';
                                            }
                                        }
                                        ?>
                                        </select>
                                    </div><br>
                                    <script>
                                        // $(document).ready(function() {
                                        //     $('#cp').select2({
                                        //         placeholder: "Search",
                                        //         allowClear: true,
                                        //         width: '100%',
                                        //         dropdownAutoWidth: true,
                                        //     });
                                        // });
                                    </script>
                                        
                                        <p class="card-text"></p>
                                        <div class="table-responsive"style="padding: 15px;">
                                       
                                        <div class="row" style="float: right;">
                                            <ol><i class="fa fa-user" style="color:lightgreen;font-size:20px"aria-hidden="true"></i> Hot &nbsp;&nbsp;
                                                <i class="fa fa-user" style="color:lightblue;font-size:20px"aria-hidden="true"></i>Cold &nbsp;&nbsp;
                                                <i class="fa fa-user" style="color:#f4a1ffbf;font-size:20px"aria-hidden="true"></i> Warm &nbsp;&nbsp;
                                                <i class="fa fa-user" style="color:lightpink;font-size:20px"aria-hidden="true"></i> Dead &nbsp;&nbsp;
                                            </ol>
                                        </div>
                                        <?php
                                            $query = "SELECT * FROM `Customer_Details` WHERE status='1' AND cpid!=''";
                                            // Check if date range is provided and append to the query
                                            if (!empty($_GET['date_range'])) {
                                                $date_range = $_GET['date_range'];
                                                $date_range_parts = explode(" - ", $date_range);
                                                $start_date = date('Y-m-d', strtotime($date_range_parts[0]));
                                                $end_date = date('Y-m-d', strtotime($date_range_parts[1]));
                                                
                                                $query .= " AND visit_date BETWEEN '$start_date' and '$end_date'";
                                            }
                                            // Check if other session variables are not empty and append to the query
                                            if (!empty($sessionprojectids)) {
                                                $query .= " AND projectid='$sessionprojectids'";
                                            }
                                            if (!empty($sessionvisit)) {
                                                $query .= " AND customervisit='$sessionvisit'";
                                            }
                                            if (!empty($sessionsource)) {
                                                $query .= " AND sourceid='$sessionsource'";
                                            }
                                            if (!empty($sessioncp)) {
                                                $query .= " AND cpid='$sessioncp'";
                                            }
                                            
                							$result=mysqli_query($con,$query);
                							if(mysqli_affected_rows($con))
                							    {
                                                echo '<table id="cpreport" class="table table-striped table-bordered dataex-html5-background">';
                                                        echo'<thead>';
                                                        echo'<tr>';
                                                        echo'<th>SrNo</th>';
                                                        echo'<th>Visit Date</th>';
                                                        echo'<th>Full Name</th>';
                                                        echo'<th>Phone</th>';
                                                        echo'<th>Sourcing</th>';
                                                        echo'<th>Channel Partner</th>';   
                                                        echo'<th>Flat Type</th>';
                                                        echo'<th>Location</th>';
                                                        echo'<th>Status</th>';
                                                       
                                                        echo '</tr>';
                                                        echo '</thead>';
                                                        echo '<tbody>';
                                                        $counter = 0;
                									    while($row=mysqli_fetch_array($result))
                									    {
                									    
                									    $id=$row['id'];
                									   	$date=$row['visit_date'];
                                                        $cvisit=$row['customervisit'];
                									   	$fname=$row['fname'];
                									   	$lname=$row['lname'];
                										$phone=$row['mobile'];
                										$respin=$row['respin'];
                										$configur=$row['configur'];
                										$resaddress=$row['resaddress'];
                                                        $preference=$row['preference'];
                                                        $book=$row['bookingstatus'];
                                                        $sourceid=$row['sourceid'];
                                                        $cpid=$row['cpid'];
                								// 		list($yy,$mm,$dd) = explode('-', $expire);
                                                        if($preference == 'Dead') {
                                                            echo '<tr style="background-color:lightpink" class="odd gradeX" title="Dead">';
                                                        } elseif($preference == 'Hot') {
                                                            echo '<tr style="background-color:lightgreen" class="odd gradeX" title="Hot">';
                                                        } elseif($preference == 'Cold') {
                                                            echo '<tr style="background-color:lightblue" class="odd gradeX" title="Cold">';
                                                        } elseif($preference == 'Warm') {
                                                            echo '<tr style="background-color:#f4a1ffbf" class="odd gradeX" title="Warm">';
                                                        } else {
                                                            echo '<tr class="odd gradeX">';
                                                        }
                                                    
                                                    $query11 = "SELECT * FROM `Staff` WHERE status='1' AND Staff_id='$sourceid'";
                                                    $result11=mysqli_query($con,$query11);
                                                    while($row11=mysqli_fetch_array($result11))
            									    { $sourcename=$row11['fullname']; }
                                                    $query1 = "SELECT * FROM `CP_Details` WHERE status='1' AND id='$cpid'";
                                                    $result1=mysqli_query($con,$query1);
                                                    while($row1=mysqli_fetch_array($result1))
                									    { $fullname=$row1['name']; }
                                                        
                                                        echo'<td>'.++$counter.'</td>';                                    
                                                        echo'<td>'.$date.'</td>';
                                                        echo'<td>'.$fname.'&nbsp;&nbsp;'.$lname.'</td>';
                                                        echo'<td>'.$phone.'</td>';
                                                        echo'<td>'.$sourcename.'</td>';
                                                        echo'<td>'.$fullname.'</td>';
                                                        echo'<td>'.$configur.'</td>';
                                                        echo'<td>'.$resaddress.'</td>';
                                                        echo'<td>'.$book.'</td>';
                                                        echo'</tr>';
                									}
                                                    echo'</tbody>';
                                                echo'</table>';
                							}
                							// mysqli_close($con);
                							?>
                					</div>
                					<!--/ Invoices table -->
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
    // $(document).ready(function() {
    //     $('#cpreport').DataTable({
    //         dom: 'Bfrtip',
    //         buttons: [{
    //             extend: 'collection',
    //             text: '<i class="fa fa-download"></i> Download',
    //             className: 'btn-icon',
    //             buttons: [{
    //                 extend: 'excelHtml5',
    //                 autoFilter: true,
    //                 sheetName: 'Exported data',
    //                 text: '<i class="fa fa-file-excel-o"></i> Excel',
    //                 className: 'btn-icon',
    //             },
    //             {
    //                 extend: 'pdfHtml5',
    //                 orientation: 'landscape',
    //                 download: 'open',
    //                 text: '<i class="fa fa-file-pdf-o"></i> PDF',
    //                 className: 'btn-icon',
    //             },
    //             {
    //                 extend: 'copy',
    //                 text: '<i class="fa fa-copy"></i> Copy',
    //                 className: 'btn-icon',
    //             },
    //             {
    //                 extend: 'print',
    //                 text: '<i class="fa fa-print"></i> Print',
    //                 className: 'btn-icon',
    //             }]
    //         }]
    //     });
    // });
    </script>
    <script>
        function updateSessionValue(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'visit=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    <script>
        function updateSessionValue1(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'sourcemanager=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    <script>
        function updateSessionValue2(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'cp=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    <?php include('footer.php'); ?>
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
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