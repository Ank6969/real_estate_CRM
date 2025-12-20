<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

    $id=$_SESSION['username'];
    $getconfigur = $_GET['configur'];
    //  $sessionprojectid = $_SESSION['project_id'];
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
    <title>Details Report</title>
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
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- BEGIN: Custom CSS-->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
        <!-- END: Page CSS-->
    <style>
    .table-hover tbody tr:hover, .table-striped tbody tr:nth-of-type(odd) {
        background-color: transparent;
    }
    div.dataTables_wrapper {
        width: 98%;
        margin: 0 auto;
    }
    .table-responsive {
        display: block;
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-right: 0px;
        margin-left: -15px;
    }
    .table {
        width: 100%;
        margin-bottom: 1rem;
        color: #000000!important;
    }
    .btn-secondary {
        border-color: #00acd6!important;
        /* color: #FFF; */
    }
    .btn-secondary, .color-info.secondary {
        background-color: #dda620!important;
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
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <center><h1 class="card-title">Detail Report </h1></center><br>
                    <div class="card-content collapse show">
							<div style="text-align:center;font-weight:bold;">
							    <div class="col-md-12 row">
							        <div class="col-md-3">
                  			            <input type="radio" name="visitdetaill" <?php if($_GET['config']!=''){ echo 'checked'; } ?>	id="customer" value="new" onchange="getvisitdetail1(); changeTitle('Customer Report')">
                  			            <label for="customer">Customer Report </label>
                  			        </div>
                                    <div class="col-md-3">
                                        <input type="radio" name="visitdetaill" id="CP" onchange="getvisitdetail2(); changeTitle3('CP Report')">
                                        <label for="CP">CP Rport </label>
                                    </div>
                                    <div class="col-md-3">
                                        <input type="radio" name="visitdetaill" <?php if($_GET['config1']!=''){ echo 'checked '; } ?>id="Sales" onchange="getvisitdetail4(); changeTitle4('Sales Report')">
                                        <label for="Sales">Sales Report</label>
                                    </div>
                                </div>
                                <hr>
			 				    <form class="form" id="form" style="display:none;">
                                    <div class="card-content collapse show">
                                        <div class="card-dashboard">
                                            <p class="card-text"></p>
                                            <div class="table-responsive" >
                                                <div name="flat" id="flat" onclick="update_session_value3(this.value)">
                                                    <button type="button" class="btn btn-info" style="width: 70px;" onclick="updateQuery1('All')">All</button>
                                                    <button type="button" class="btn btn-primary" onclick="updateQuery('1BHK')">1 BHK</button>
                                                    <button type="button" class="btn btn-success" onclick="updateQuery('1.5BHK')">1.5 BHK</button>
                                                    <button type="button" class="btn btn-danger" onclick="updateQuery('2BHK')">2 BHK</button>
                                                    <button type="button" class="btn btn-warning" onclick="updateQuery('3BHK')">3 BHK</button>
	                                            </div>
						                        <?php
                                                    $cdate = date('Y-m-d');
                                                    $bedroom_config = isset($_GET['config']) ? $_GET['config'] : '';
                                                        if($bedroom_config=='All'){
                                                            $query = "SELECT * FROM `Customer_Details` WHERE status = '1'";
                                                        }
                                                        else if($bedroom_config==''){
                                                            $query = "SELECT * FROM `Customer_Details` WHERE status = '1'";
                                                        }else{
                                                            $query = "SELECT * FROM `Customer_Details` WHERE configur like '%$bedroom_config%' AND status = '1'";
                                                        }
                                                        $result = mysqli_query($con, $query);
                                                        
                            							if(mysqli_affected_rows($con))
                            							{
                                                            echo '<table id="public" class="table channel table-striped table-bordered" style="border-left-color: #bcbec2;border-left-width: thick;border-radius: 7px;font-weight: 400;border-right-color:#bcbec2;border-right-width: thick;">';
                                                            echo'<div class="row" style="justify-content: center;"></div>';
                                                            echo'<thead>';
                                                            echo'<tr style="background-color: #bcbec2;">';
                                                            echo'<th>SrNo</th>';
                                                            echo'<th>Visit Date</th>';
                                                            echo'<th>Customer Visit</th>';
                                                            echo'<th>Full Name</th>';
                                                            echo'<th>Phone</th>';
                                                            echo'<th>Flat Type</th>';
                                                            echo'<th>Location</th>';
                                                            echo'<th>Source of Visit</th>';
                                                             
                                                            echo '</tr>';
                                                            echo '</thead>';
                                                            echo '<tbody class="customer">';
                                                            $counter = 0;
                        									while($row=mysqli_fetch_array($result))
                        									{
                        									    
                    									    $id=$row['id'];
                    									   	$date=$row['visit_date'];
                                                            $cvisit=$row['customervisit'];
                    									   	$fname=$row['fname'];
                    									   	$lname=$row['lname'];
                    										$phone=$row['mobile'];
                    										$email=$row['email'];
                    										$configur=$row['configur'];
                    										$resaddress=$row['resaddress'];
                    										$visit=$row['visit'];
                    										
                                                            echo'<tr class="odd gradeX" >';
                                                            echo'<td >'.++$counter.'</td>';
                                                            echo'<td>'.$date.'</td>';
                                                            echo'<td>'.$cvisit.'</td>';
                                                            echo'<td>'.$fname.' '.$lname.'</td>';
                                                            echo'<td>'.$phone.'</td>';
                                                            if ($bedroom_config =='All'){
                                                                echo'<td  style="color:grey;font-weight:600;">'.$configur.'</td>';
                                                            }elseif($bedroom_config =='1 BHK'){
                                                                echo'<td  style="color:#666ee8;font-weight:600;">'.$configur.'</td>';
                                                            }elseif($bedroom_config =='1.5 BHK'){
                                                                echo'<td style="color:#28d094;font-weight:600;">'.$configur.'</td>';
                                                            }elseif($bedroom_config =='2 BHK'){
                                                                echo'<td  style="color:#ff4961;font-weight:600;">'.$configur.'</td>';
                                                            }elseif($bedroom_config =='3 BHK'){
                                                                echo'<td  style="color:#ff9149;font-weight:600;">'.$configur.'</td>';
                                                            }else{
                                                                echo'<td style="color:#7600bc;font-weight:600;">'.$configur.'</td>';
                                                            }
                                                            echo'<td>'.$resaddress.'</td>';
                    										echo'<td>'.$visit.'</td>';
                                                            echo'</tr>';
									                        }
                                                            echo'</tbody>';
                                                            echo'</table>';
							                            }
							                    ?>
					                        </div>
					                        <!--/ Invoices table -->
				                        </div>
                                    </div>
                                </form>
                                <script>
                                    function updateQuery(config) {
                                        window.location = "DetailsReport.php?config="+config;
                                    }
                                    function updateQuery1() {
                                        window.location = "DetailsReport.php?config=All";
                                    }
                                </script>
                                    
                                <form class="form2" id="form2" style="display:none;">
                                    <div class="card-content collapse show">
                                        <div class="card-dashboard">
                                            <p class="card-text"></p>
                                            <div class="table-responsive" >
                                                <div name="flat" id="flat" onclick="update_session_value3(this.value)">
                                                    <button type="button" class="btn btn-info" style="width:70px" onclick="updateQuery3()">All</button>
                                                    <button type="button" class="btn btn-primary" onclick="updateQuery2('1BHK')">1 BHK</button>
                                                    <button type="button" class="btn btn-success" onclick="updateQuery2('1.5BHK')">1.5 BHK</button>
                                                    <button type="button" class="btn btn-danger" onclick="updateQuery2('2BHK')">2 BHK</button>
                                                    <button type="button" class="btn btn-warning" onclick="updateQuery2('3BHK')">3 BHK</button>
	                                            </div>
						                        <?php
                                                    $cdate = date('Y-m-d');
                                                    $sales_config = isset($_GET['config1']) ? $_GET['config1'] : '';
                                                    if($sales_config=='All'){
                                                        $query1 = "SELECT * FROM `Booking` a inner join Project b on a.project_id=b.project_id inner join Customer_Details c on a.customer_id=c.id WHERE a.status='1'";
                                                    }
                                                    else if($sales_config==''){
                                                         $query1 = "SELECT * FROM `Booking` a inner join Project b on a.project_id=b.project_id inner join Customer_Details c on a.customer_id=c.id WHERE a.status='1'";
                                                    }else{
                                                     $query1 = "SELECT * FROM `Booking` a inner join Project b on a.project_id=b.project_id inner join Customer_Details c on a.customer_id=c.id WHERE c.configur like '%$sales_config%' and a.status='1'";
                                                    }
                                                    $result1 = mysqli_query($con, $query1);
							                        if(mysqli_affected_rows($con))
							                        {
                                                        echo '<table id="counter" class="table channel table-striped table-bordered " style="border-left-color: #bcbec2;border-left-width: thick;border-radius: 7px;font-weight: 400;border-right-color:#bcbec2;border-right-width: thick;">';
                                                        echo'<div class="row" style="justify-content: center;"></div>';
                                                        echo'<thead>';
                                                        echo'<tr style="background-color: #bcbec2;">';
                                                        echo'<th>SrNo</th>';
                                                        echo'<th>Visit Date</th>';
                                                        echo'<th>Project</th>';
                                                        echo'<th>Customer Visit</th>';
                                                        echo'<th>Full Name</th>';
                                                        echo'<th>Phone No</th>';
                                                        echo'<th>Flat Type</th>';
                                                        echo'<th>Flat NO</th>';
                                                        echo'<th>Wing</th>';
                                                        echo'<th>Area</th>';
                                                        echo'<th>Token Amount</th>';
                                                        echo'<th>Location</th>';
                                                        echo '</tr>';
                                                        echo '</thead>';
                                                        echo '<tbody>';
                                                        $counter = 0;
                    									while($row=mysqli_fetch_array($result1))
                    									{
                									   	$date=$row['date'];
                                                        $project=$row['project_name'];
                                                        $cvisit=$row['visit_by'];
                									   	$fname=$row['fname1'];
                									   	$lname=$row['lname1'];
                										$phone1=$row['mobile1'];
                                                        $phone2=$row['mobile2'];
                										$configur=$row['configur'];
                										$flat=$row['flat_no'];
                										$wing=$row['wing'];
                                                        $Area=$row['area_use'];
                                                        $token=$row['token_amt'];
                										$resaddress=$row['address1'];
                										$cpname=$row['cp_name'];
										
                                                        echo'<tr class="odd gradeX">';
                                                        echo'<td>'.++$counter.'</td>';
                                                        echo'<td>'.$date.'</td>';
                                                        echo'<td>'.$project.'</td>';
                                                        echo'<td>'.$cvisit.'</td>';
                                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                                        echo'<td>'.$phone1.' '.$phone2.'</td>';
                                                         if ($sales_config =='All'){
                                                            echo'<td  style="color:grey;font-weight:600;">'.$configur.'</td>';
                                                        }
                                                        elseif ($sales_config =='1 BHK'){
                                                            echo'<td  style="color:#666ee8;font-weight:600;">'.$configur.'</td>';
                                                        }elseif($sales_config =='1.5 BHK'){
                                                            echo'<td style="color:#28d094;font-weight:600;">'.$configur.'</td>';
                                                        }elseif($sales_config =='2 BHK'){
                                                            echo'<td  style="color:#ff4961;font-weight:600;">'.$configur.'</td>';
                                                        }elseif($sales_config =='3 BHK'){
                                                            echo'<td  style="color:#ff9149;font-weight:600;">'.$configur.'</td>';
                                                        }else{
                                                            echo'<td style="color:#7600bc;font-weight:600;">'.$configur.'</td>';
                                                        }
                                                        echo'<td>'.$flat.'</td>';
                                                        echo'<td>'.$wing.'</td>';
                                                        echo'<td>'.$Area.'</td>';
                                                        echo'<td>'.$token.'</td>';
                                                        echo'<td>'.$resaddress.'</td>';
                                                        echo'</tr>';
                                                        }
                                                        echo'</tbody>';
                                                        echo'</table>';
							                        }
							                    ?>
					                        </div>
					                        <!--/ Invoices table -->
				                        </div>
                                    </div>
                                </form>
                                <script>
                                    function updateQuery2(config) {
                                        window.location = "DetailsReport.php?config1="+config;
                                    }
                                    function updateQuery3() {
                                        window.location = "DetailsReport.php?config1=All";
                                    }
                                </script>
                                <form class="form3" id="form3" style="display:none;">
                                    <div class="card-content collapse show">
                                        <div class="card-dashboard">
                                            <p class="card-text"></p>
                                            <div class="table-responsive">
                    						<?php
                                            $query2 = "SELECT a.id ,a.visit_date ,a.customervisit ,a.fname ,a.lname ,a.mobile ,b.fullname ,c.name ,a.bookingstatus FROM `Customer_Details` a inner join Staff b on a.sourceid=b.staff_id inner join CP_Details c on a.cpid=c.id WHERE a.customervisit='cpvisit' AND a.status='1'";
                    							$result2=mysqli_query($con,$query2)or die(mysqli_error());
                    							if(mysqli_affected_rows($con))
                    							{
								
                                                echo '<table id="visual" class="table customer table-striped table-bordered" style="border-left-color:#bcbec2;border-left-width: thick;border-radius: 7px;font-weight:400;border-right-color: #bcbec2;border-right-width: thick;">';
                                                echo'<thead>';
                                                echo'<tr style="background-color: #bcbec2;">';
                                                echo'<th>SrNo</th>';
                                                echo'<th>Visit Date</th>';
                                                echo'<th>Customer Visit</th>';
                                                echo'<th>Full Name</th>';
                                                echo'<th>Phone</th>';
                                                echo'<th>Sourcing Manager</th>';
                                                echo'<th>Channel Partner</th>';
                                                echo'<th>Book Status</th>';
                                                echo '</tr>';
                                                echo '</thead>';
                                                echo '<tbody>';
                                                $counter = 0;
        									    while($row=mysqli_fetch_array($result2))
        									    {
        									    $id=$row['id'];
        									   	$date=$row['visit_date'];
                                                $cvisit=$row['customervisit'];
        									   	$fname=$row['fname'];
        									   	$lname=$row['lname'];
        										$phone=$row['mobile'];
        										$source=$row['fullname'];
                                                $channel=$row['name'];
                                                $book=$row['bookingstatus'];
                                                echo'<tr class="odd gradeX">';
                                                echo'<td>'.++$counter.'</td>';
                                                echo'<td>'.$date.'</td>';
                                                echo'<td>'.$cvisit.'</td>';
                                                echo'<td>'.$fname.' '.$lname.'</td>';
                                                echo'<td>'.$phone.'</td>';
                                                echo'<td>'.$source.'</td>';
                                                echo'<td>'.$channel.'</td>';
                                                echo'<td>'.$book.'</td>';
                                                echo'</tr>';
        									    }
                                                echo'</tbody>';
                                                echo'</table>';
        							            }
        							        ?>
					                    </div>
					                    <!--/ Invoices table -->
				                    </div>
                                </div>
                            </form>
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
        $('#visual').DataTable({
            destroy:true,
            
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
                message: '',
                orientation: 'portrait',
                text: '<i class="fa fa-file-pdf-o"></i> PDF',
                 download: 'open',
                exportOptions: {
                     columns: ':visible'
                },
                customize: function (doc) {
                    doc.pageMargins = [35,35,35,35];
                    doc.defaultStyle.fontSize = 8;
                    doc.styles.tableHeader.fontSize = 8;
                    doc.styles.title.fontSize = 13;
                    // Remove spaces around page title
                    doc.content[0].text = doc.content[0].text.trim();
                    // Create a footer
                    doc['footer']=(function(page, pages) {
                         var currentDate = new Date().toLocaleString();
                        return {
                            columns: [
                                'demo.cafecreamycool.com' , '  ' + currentDate,
                                {
                                    // This is the right column
                                    alignment: 'right',
                                    text: ['page ', { text: page.toString() },  ' of ', { text: pages.toString() }]
                                }
                            ],
                            margin: [25,0],
                            fontSize:[10]
                        }
                    });
                    // Styling the table: create style object
                    var objLayout = {};
                    // Horizontal line thickness
                    objLayout['hLineWidth'] = function(i) { return .5; };
                    // Vertikal line thickness
                    objLayout['vLineWidth'] = function(i) { return .5; };
                    // Horizontal line color
                    objLayout['hLineColor'] = function(i) { return '#aaa'; };
                    // Vertical line color
                    objLayout['vLineColor'] = function(i) { return '#aaa'; };
                    // Left padding of the cell
                    objLayout['paddingLeft'] = function(i) { return 4; };
                    // Right padding of the cell
                    objLayout['paddingRight'] = function(i) { return 4; };
                    // Inject the object in the document
                    doc.content[1].layout = objLayout;
                }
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
        
        $('#counter').DataTable({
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
                message: '',
                orientation: 'portrait',
                text: '<i class="fa fa-file-pdf-o"></i> PDF',
                 download: 'open',
                exportOptions: {
                    columns: ':visible'
                },
                customize: function (doc) {
                    doc.pageMargins = [35,35,35,35];
                    doc.defaultStyle.fontSize = 8;
                    doc.styles.tableHeader.fontSize = 8;
                    doc.styles.title.fontSize = 13;
                    // Remove spaces around page title
                    doc.content[0].text = doc.content[0].text.trim();
                    // Create a footer
                    doc['footer']=(function(page, pages) {
                         var currentDate = new Date().toLocaleString();
                        return {
                            columns: [
                                'demo.cafecreamycool.com' , '  ' + currentDate,
                                {
                                    // This is the right column
                                    alignment: 'right',
                                    text: ['page ', { text: page.toString() },  ' of ', { text: pages.toString() }]
                                }
                            ],
                            margin: [25,0],
                            fontSize:[10]
                        }
                    });
                    // Styling the table: create style object
                    var objLayout = {};
                    // Horizontal line thickness
                    objLayout['hLineWidth'] = function(i) { return .5; };
                    // Vertikal line thickness
                    objLayout['vLineWidth'] = function(i) { return .5; };
                    // Horizontal line color
                    objLayout['hLineColor'] = function(i) { return '#aaa'; };
                    // Vertical line color
                    objLayout['vLineColor'] = function(i) { return '#aaa'; };
                    // Left padding of the cell
                    objLayout['paddingLeft'] = function(i) { return 4; };
                    // Right padding of the cell
                    objLayout['paddingRight'] = function(i) { return 4; };
                    // Inject the object in the document
                    doc.content[1].layout = objLayout;
                }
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
       
        $('#public').DataTable({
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
                message: '',
                orientation: 'portrait',
                download: 'open',
                text: '<i class="fa fa-file-pdf-o"></i> PDF',
                exportOptions: {
                columns: ':visible'
                },
                customize: function (doc) {
                    doc.pageMargins = [35,35,35,35];
                    doc.defaultStyle.fontSize = 8;
                    doc.styles.tableHeader.fontSize = 8;
                    doc.styles.title.fontSize = 13;
                    // Remove spaces around page title
                    doc.content[0].text = doc.content[0].text.trim();
                    // Create a footer
                    doc['footer']=(function(page, pages) {
                         var currentDate = new Date().toLocaleString();
                        return {
                            columns: [
                                'demo.cafecreamycool.com' , '  ' + currentDate,
                                {
                                    // This is the right column
                                    alignment: 'right',
                                    text: ['page ', { text: page.toString() },  ' of ', { text: pages.toString() }]
                                }
                            ],
                            margin: [25,0],
                            fontSize:[10]
                        }
                    });
                    // Styling the table: create style object
                    var objLayout = {};
                    // Horizontal line thickness
                    objLayout['hLineWidth'] = function(i) { return .5; };
                    // Vertikal line thickness
                    objLayout['vLineWidth'] = function(i) { return .5; };
                    // Horizontal line color
                    objLayout['hLineColor'] = function(i) { return '#aaa'; };
                    // Vertical line color
                    objLayout['vLineColor'] = function(i) { return '#aaa'; };
                    // Left padding of the cell
                    objLayout['paddingLeft'] = function(i) { return 4; };
                    // Right padding of the cell
                    objLayout['paddingRight'] = function(i) { return 4; };
                    // Inject the object in the document
                    doc.content[1].layout = objLayout;
                }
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

    <script>
    function changeTitle(title) {
    document.title='Customer Report';
    }
    function changeTitle2(title) {
      document.title='Inventory Report';
    }
    function changeTitle3(title) {
      document.title='CP Report';
    }
    function changeTitle4(title) {
      document.title='Sales Report';
    }
	function getvisitdetail1(){
        
		document.getElementById("form").style.display = "block";
        document.getElementById("form2").style.display = "none";
        document.getElementById("form3").style.display = "none";
    };
	function getvisitdetail2(){
        document.getElementById("form").style.display = "none";
		document.getElementById("form3").style.display = "block"
        document.getElementById("form2").style.display = "none";
	};
    function getvisitdetail3(){
		// document.getElementById("form2").style.display = "none";
        document.getElementById("form").style.display = "none";
		document.getElementById("mobilespan").style.display = "block";
	};

    function getvisitdetail4(){
        document.getElementById("form").style.display = "none";
        document.getElementById("form3").style.display = "none";
		document.getElementById("form2").style.display = "block";
	};
</script>
    <?php
        if($_GET['config']!=""){
            echo '<script type="text/javascript">getvisitdetail1()</script>';
        }
        if($_GET['config1']!=""){
            echo '<script type="text/javascript">getvisitdetail4()</script>';
        }
    ?>
    <?php include('footer.php'); ?>

    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/tables/jszip.min.js"></script>
    <!--<script src="../app-assets/vendors/js/tables/pdfmake.min.js"></script>-->
    <!--<script src="../app-assets/vendors/js/tables/vfs_fonts.js"></script>-->
    <script src="../app-assets/vendors/js/tables/buttons.html5.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.print.min.js"></script>
    <script src="../app-assets/vendors/js/tables/buttons.colVis.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- END: Theme JS-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.32/vfs_fonts.js"></script>
    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>