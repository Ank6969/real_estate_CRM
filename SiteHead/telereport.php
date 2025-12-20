<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include("../db.php");

    $id=$_SESSION['username'];
    $sessionprojectids = $_SESSION['project_id'];
    $contacted = $_GET['contacted'];
    $descr = $_GET['descr'];
    $sessionteleid = $_GET['teleid'];
    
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
    <title>Telecaller Report</title>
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
        flex: 0 0 17.66667%;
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
    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #000000!important;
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
                            <center><h1 class="card-title">Telecaller Report <span class="badge badge badge-info badge-pill mr-2"></span></h1></center><hr><br>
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
                            <div class="col-3">
                                <label>Telecaller</label>
                                <select name="teleid" id="teleid" class="form-control" onchange="updateSessionValue(this.value)">
                                <option value="" selected>All</option>
                                <?php
                                    $sql4 = "SELECT b.staff_id, b.fullname FROM Assign_Project a INNER JOIN Staff b ON FIND_IN_SET(b.staff_id, a.Telecaller) WHERE a.project_id = '$sessionprojectids'";
                                    $result4 = mysqli_query($con, $sql4);
                                    if ($result4) {
                                        while ($row4 = mysqli_fetch_array($result4)) {
                                            $teleid = $row4['staff_id'];
                                            $telename = $row4['fullname'];
                                            if ($teleid == $sessionteleid) {
                                                echo '<option value="' . $teleid . '" selected>' . $telename . '</option>';
                                            } else {
                                                echo '<option value="' . $teleid . '">' . $telename . '</option>';
                                            }
                                        }
                                    }
                                ?>
                                </select>
                            </div>
                            <script>
                            // $(document).ready(function() {
                            //     $('#teleid').select2({
                            //         placeholder: "Search",
                            //         allowClear: true,
                            //         width: '100%',
                            //         dropdownAutoWidth: true,
                            //     });
                            // });
                            </script>
                            
                            <div class="col-3">
                                <label>Contacted</label>
                                <select name="contacted" id="contacted" class="form-control" onchange="updateSessionValue1(this.value);">
                                    <option value="">All</option>
                                    <option value="yes" <?php if($contacted == 'yes'){ echo 'selected'; } ?>>Yes</option>
                                    <option value="no" <?php if($contacted == 'no'){ echo 'selected'; } ?>>No</option>
                                    <option value="1" <?php if($contacted == '1'){ echo 'selected'; } ?>>Not Attended</option>
                                </select>
                            </div>
                            <div class="col-3">
                                <label>Disposition</label>
                                <select name="descr" class="form-control" id="descr" onchange="updateSessionValue2(this.value)">
                                    <option class="No Yes" value="">All</option>
                                     
                                    <option class="No" value="Not in Service/Wrong No" <?php if($descr == 'Not in Service/Wrong No'){ echo 'selected'; } ?>>Not in Service/Wrong No</option>
                                    <option class="No" value="Not Reachable" <?php if($descr == 'Not Reachable'){ echo 'selected'; } ?>>Not Reachable</option>
                                    <option class="No" value="Ringing/Busy" <?php if($descr == 'Ringing/Busy'){ echo 'selected'; } ?>>Ringing/Busy</option>
                                    <option class="No" value="Switched Off" <?php if($descr == 'Switched Off'){ echo 'selected'; } ?>>Switched Off</option>
                                    <hr>
                                    <option class="Yes" value="Already Applied" <?php if($descr == 'Already Applied'){ echo 'selected'; } ?>>Already Applied</option>
                                    <option class="Yes" value="Callback" <?php if($descr == 'Callback'){ echo 'selected'; } ?>>Callback</option>
                                    <option class="Yes" value="DND" <?php if($descr == 'DND'){ echo 'selected'; } ?>>DND</option>
                                    <option class="Yes" value="Lead" <?php if($descr == 'Lead'){ echo 'selected'; } ?>>Lead</option>
                                    <option class="Yes" value="Not Interested" <?php if($descr == 'Not Interested'){ echo 'selected'; } ?>>Not Interested</option>
                                    
                                </select>
                            </div>
                    
                        <p class="card-text"></p>
                        <div class="table-responsive"style="padding: 15px;">
                            <?php
                                if (!empty($_GET['date_range'])) {
                                    $date_range = $_GET['date_range'];
                                    $date_range_parts = explode(" - ", $date_range);
                                    $start_date = date('Y-m-d', strtotime($date_range_parts[0]));
                                    $end_date = date('Y-m-d', strtotime($date_range_parts[1]));
                                    $query = "SELECT * FROM `teledata` WHERE (status='1' or status='3') AND cdate BETWEEN '$start_date' AND '$end_date'";
                                } else {
                                    $query = "SELECT * FROM `teledata` WHERE (status='1' or status='3')";
                                }
                                
                                // Ensure variables are defined and check their values
                                $sessionprojectids = isset($sessionprojectids) ? $sessionprojectids : '';
                                $contacted = isset($contacted) ? $contacted : '';
                                $sessionteleid = isset($sessionteleid) ? $sessionteleid : '';
                                $descr = isset($descr) ? $descr : '';
                                
                                if (empty($sessionprojectids) && empty($contacted) && empty($sessionteleid) && empty($descr)) {
                                    $query = "SELECT * FROM `teledata` WHERE (status='1' or status='3') AND cdate BETWEEN '$start_date' AND '$end_date'";
                                }
                                if (!empty($sessionprojectids)) {
                                    $query .= " AND project='$sessionprojectids'";
                                }
                                if (!empty($sessionteleid)) {
                                    $query .= " AND tele_id='$sessionteleid'";
                                }
                                if (!empty($contacted)) {
                                    if($contacted == '1'){
                                        $query .= " AND contacted=''";
                                    } else{
                                        $query .= " AND contacted='$contacted'";
                                    }
                                }
                                if (!empty($descr)) {
                                    $query .= " AND descrip='$descr'";
                                }
                                $query .= " ORDER BY id DESC";
                                
                                $result = mysqli_query($con, $query);
                                if (mysqli_num_rows($result) > 0) {
                                    echo '<table id="salephp" class="table example table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>Name</th>';
                                    echo'<th>Number</th>';
                                    echo '<th>From</th>';
                                    echo '<th>Telecaller</th>';
                                    echo '<th>Contacted</th>';
                                    echo'<th>Call Duration</th>';
                                    echo '<th>Disposition</th>';
                                    echo'<th>Remark</th>';
                                    echo'<th>Followup Date</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                
                                    $counter = 0;
                                    while ($row = mysqli_fetch_array($result)) {
                                        $telename = '';
									    $id=$row['id'];
									    $name=$row['name'];
									    $number=$row['number'];
									    $fromex=$row['fromex'];
									    $teleid=$row['tele_id'];
									    $callduration=$row['Callduration'];
                                        $contacted=$row['contacted'];
                                        $descrip=$row['descrip'];
									   	$fdate=$row['fdate'];
									   	$remark=$row['remark'];
									   	$project_name=$row['project_name'];
										$status=$row['status'];
										
										$query1="SELECT * FROM Staff WHERE staff_id='$teleid'";
        						        $result1=mysqli_query($con,$query1);
									    while($row1=mysqli_fetch_array($result1))
									    { $telename=$row1['fullname']; }
                                
                                        echo '<tr>';
                                        echo'<td>'.$name.'</td>';
                                        echo'<td>'.$number.'</td>';
                                        echo'<td>'.$fromex.'</td>';
                                        echo'<td>'.$telename.'</td>';
                                        echo'<td>'.$contacted.'</td>';
                                        echo'<td>'.$callduration.'</td>';
                                        echo'<td>'.$descrip.'</td>';
                                        echo'<td><a data-toggle="modal" data-target="#calldet" onclick="callde('.$id.')">'.$remark.'</a></td>';
                                        echo'<td>'.$fdate.'</td>';
                                        echo '</tr>';
                                    }
                                    echo '</tbody>';
                                    echo '</table>';
                                }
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

    <div class="modal fade text-left" id="calldet" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33"aria-hidden="true">
		<div class="modal-dialog modal-xl" role="document">
			<div class="modal-content col-md-12">
				<h4 style="text-align:center;">DETAILS<hr></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true" class="abcd" style="font-size:40px; position:absolute; top:0; right:0;">&times;</span>
				</button>
				<div class="modal-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Last Call Date</th>
                                <th style="width: 15%;">Call Duration</th>
                                <th style="width: 70%;">Remark</th>
                            </tr>
                        </thead>
                        <tbody id="lastfollow">
                        </tbody>
                    </table>
                </div>
			</div>
		</div>
	</div>
    <script>
        function callde(id2) {
            $.ajax({
                type: "POST",
                url: "Telecalldata.php",
                data: { id2: id2 },
                success: function(data) {
                    var responses = $.parseJSON(data);
                    console.log(responses);
                    // Clear previous rows
                    $('#lastfollow').html('');
                    if (responses.length > 0) {
                        // Loop through each row
                        $.each(responses, function(index, response) {
                            // Create HTML markup for each row
                            var html = '<tr>';
                            html += '<td style="width:15%; padding:.5rem .5rem;">';
                            html += '<input type="text" class="form-control" value="' + response.calling_date + '" disabled>';
                            html += '</td>';
                            html += '<td style="width:15%; padding:.5rem .5rem;">';
                            html += '<input type="text" class="form-control" value="' + response.Call_duration + '" disabled>';
                            html += '</td>';
                            html += '<td style="width:70%; padding:.5rem .5rem;">';
                            html += '<input type="text" class="form-control" value="' + response.descrip + ', ' + response.remark + ', ' + response.date + '" disabled>';
                            html += '</td>';
                            html += '</tr>';
                            // Append HTML markup to the container
                            $('#lastfollow').append(html);
                        });
                    }
                }
            });
        }
    </script>
    <script>
    // $(document).ready(function() {
    //     $('#salephp').DataTable({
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
    
    <?php include('footer.php'); ?>
    
    <script>
        function updateSessionValue(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'teleid=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    <script>
        function updateSessionValue1(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'contacted=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    <script>
        function updateSessionValue2(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'descr=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    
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