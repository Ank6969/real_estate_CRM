<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); } 
include("../db.php");
    require_once("encrypt.php");
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    $swalType = '';
    $swalMsg  = '';
    
    if (isset($_POST['save_meta'])) {
        
        $formid      = mysqli_real_escape_string($con, $_POST['formid']);
        $accesstoken = mysqli_real_escape_string($con, $_POST['accesstoken']);
        
        // Check if Form ID already exists
        $checkQuery = "SELECT mid FROM meta_info WHERE formid = '$formid' LIMIT 1";
        $checkRun   = mysqli_query($con, $checkQuery);
        
        if (mysqli_num_rows($checkRun) > 0) {
            // Duplicate found
            $swalType = 'warning';
            $swalMsg  = 'This Meta Form ID already exists.';
        } else {
            // Insert if not exists
            $insertQuery = "INSERT INTO meta_info (formid, accesstoken) VALUES ('$formid', '$accesstoken')";
            
            if (mysqli_query($con, $insertQuery)) {
                $swalType = 'success';
                $swalMsg  = 'Meta form data inserted successfully.';
            } else {
                $swalType = 'error';
                $swalMsg  = mysqli_error($con);
            }
        }
    }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>LEADS</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>" width="5px" height="5px";>
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/charts/jquery-jvectormap-2.0.3.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/charts/morris.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/fonts/simple-line-icons/style.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <!-- END: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
    <style>
    .table td{ padding:0.75rem; }
    #DataTables_Table_0_filter{ float:right; }
    .table td, .table th{ padding : 0.75rem 10px; }
    .btn{ padding: 0.5rem 0.75rem; }
    .btn-info{ background-color:#ffffff !important; color:#000000; }
    .btn-info:hover{ color: #000 !important; }
    </style>

  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu-modern 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
    
    <?php include('header.php'); ?> 
	
   <!-- BEGIN: Content-->
    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="content-wrapper">
            <div class="content-header row">
                <div class="content-header-left col-md-12 col-12 mb-2 breadcrumb-new">
                    <h3 class="content-header-title mb-0 d-inline-block">Leads Details 
                        <a onclick="google()" class="btn btn-info">
                            <img src="../uploads/google.webp" width="20"> Google
                        </a> | 
                        <a onclick="social()" class="btn btn-info">
                            <img src="../uploads/meta.png" width="20"> Meta
                        </a>
                    </h3>
                </div>
            </div>
            <div class="card" id="google">
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                            <button type="button" class="btn btn-primary mb-2 text-end showApiInfo" data-bs-toggle="modal" data-bs-target="#apiModal">
                                View API
                            </button>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered file-export dataTable">
                                    <thead>
                                        <tr>
                  		                    <th style="width:5%">Sr no.</th>
                                            <th style="width:10%">Lead Date</th>
                  		                    <th style="width:10%">Customer Name</th>
                                            <th style="width:10%">Mobile Number</th>
                                            <th style="width:10%">Email</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            $query1="SELECT date, name, number, email FROM `google_lead` order by id DESC";
                                            $result1=mysqli_query($con,$query1);
                                            
                                            $srno='0';
                                          	while($row1=mysqli_fetch_array($result1)){
                                                
                                                echo'<tr class="odd gradeX">';
                                  		        echo'<td>'.++$srno.'</td>';
                                                echo'<td>'.$row1['date'].'</td>';
                                                echo'<td>'.$row1['name'].'</td>';
                                                echo'<td>'.$row1['number'].'</td>';
                                  			    echo'<td>'.$row1['email'].'</td>';
                                                
                                                echo'</tr>';
                                  		    }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
            	</div>
            </div>
            
            <div class="card" id="social" style="display:none;">
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <button type="button" class="btn btn-primary mb-2 text-end" data-bs-toggle="modal" data-bs-target="#leadModal">
                            + Add Meta ID
                        </button>
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered file-export dataTable">
                                <thead>
                                    <tr>
              		                    <th style="width:5%">Sr no.</th>
                                        <th style="width:10%">Lead Date</th>
              		                    <th style="width:10%">Customer Name</th>
                                        <th style="width:10%">Mobile Number</th>
                                        <th style="width:10%">Email</th>
                                        <th style="width:15%">City</th>
                                        <th style="width:15%">Campaign Name</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                        $query1="SELECT create_time, full_name, phone_number, email, city, campaign_name FROM `f_lead` order by id DESC";
                                        $result1=mysqli_query($con,$query1);
                                        
                                        $srno='0';
                                      	while($row1=mysqli_fetch_array($result1)){
                                            $create_time=$row1['create_time'];
                                            $name=$row1['full_name'];
                                            $mobile=$row1['phone_number'];
                                            $email=$row1['email'];
                                            $city=$row1['city'];
                                            $campaign_name=$row1['campaign_name'];
                                            
                                            echo'<tr class="odd gradeX">';
                              		        echo'<td>'.++$srno.'</td>';
                                            echo'<td>'.$create_time.'</td>';
                                            echo'<td>'.$name.'</td>';
                                            echo'<td>'.$mobile.'</td>';
                              			    echo'<td>'.$email.'</td>';
                              			    echo'<td>'.$city.'</td>';
                              			    echo'<td>'.$campaign_name.'</td>';
                                            
                                            echo'</tr>';
                              		    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- // Basic form layout section end -->
<!-- Modal -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<div class="modal fade" id="leadModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Meta Info</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">X</button>
            </div>
            <form method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Meta Form ID</label>
                            <input type="text" name="formid" class="form-control" placeholder="Meta Form ID" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Access Token</label>
                            <input type="text" name="accesstoken" class="form-control" placeholder="Access Token" required>
                        </div>
                        <div class="col-md-12 text-right">
                            <button type="submit" name="save_meta" class="btn btn-success">Save</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="apiModal" tabindex="-1">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">API Info</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal">X</button>
            </div>
            <div class="modal-body" id="apiModalBody">
                <p><strong>API URL:</strong></p>
                <input type="text" class="form-control mb-3" id="apiurl" value="" readonly>
                <p><strong>Method:</strong> POST</p>
                <p><strong>POST Fields:</strong></p>
                <ul>
                    <li>name</li>
                    <li>email</li>
                    <li>number</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<?php include('footer.php'); ?>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
    document.addEventListener("click", function (e) {
        if (e.target.classList.contains("showApiInfo")) {
    
            // Base URL (https://crm.realgrow.in)
            let baseUrl = window.location.origin;
    
            // Static API file
            let apiEndpoint = "/google_lead_api.php";
    
            // Final API URL
            let apiUrl = baseUrl + apiEndpoint;
    
            // Set value in input box
            document.getElementById("apiurl").value = apiUrl;
        }
    });
    </script>

    <script>
        function google() {
            document.getElementById('google').style.display = 'block';
            document.getElementById('social').style.display = 'none';
        }
        function social() {
            document.getElementById('google').style.display = 'none';
            document.getElementById('social').style.display = 'block';
        }
    </script>
    
    <?php
    $metaForms = [];
    
    $q = mysqli_query($con, "SELECT formid, accesstoken FROM meta_info");
    while ($row = mysqli_fetch_assoc($q)) {
        $metaForms[] = $row;
    }
    ?>
    <script>
        function fetchData(url, formid) {
            fetch(url)
                .then(res => res.json())
                .then(data => {
                    if (data && data.data) {
                        sendDataToServer(data, formid);
                    }
                })
                .catch(err => console.error('Fetch error:', err));
        }
        
        function sendDataToServer(data, formid) {
            $.ajax({
                type: 'POST',
                url: 'leadsdb.php',
                contentType: 'application/json',
                data: JSON.stringify({
                    formid: formid,
                    leads: data.data
                }),
                success: function (res) {
                    console.log('Saved leads for Form:', formid);
                },
                error: function (err) {
                    console.error('Save error:', err);
                }
            });
        }
        
        document.addEventListener("DOMContentLoaded", function () {
            
            const metaForms = <?php echo json_encode($metaForms); ?>;
            
            metaForms.forEach(item => {
                const url = `https://graph.facebook.com/v19.0/${item.formid}/leads` +
                            `?access_token=${item.accesstoken}` +
                            `&fields=created_time,id,ad_id,ad_name,form_id,campaign_name,field_data&limit=1000`;
                            
                fetchData(url, item.formid);
            });
        });
    </script>
    
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <?php if (!empty($swalType)) { ?>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        Swal.fire({
            icon: '<?php echo $swalType; ?>',
            title: '<?php echo ucfirst($swalType); ?>',
            text: '<?php echo $swalMsg; ?>',
            confirmButtonText: 'OK'
        }).then(() => {
            window.location.href = window.location.pathname;
        });
    });
    </script>
    <?php } ?>
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/charts/chart.min.js"></script>
    <script src="../app-assets/vendors/js/charts/raphael-min.js"></script>
    <script src="../app-assets/vendors/js/charts/morris.min.js"></script>
    <script src="../app-assets/vendors/js/charts/jvector/jquery-jvectormap-2.0.3.min.js"></script>
    <script src="../app-assets/vendors/js/charts/jvector/jquery-jvectormap-world-mill.js"></script>
    <script src="../app-assets/data/jvector/visitor-data.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/js/scripts/pages/dashboard-sales.min.js"></script>
    <!-- END: Page JS-->
     <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/js/scripts/tables/datatables/datatable-advanced.min.js"></script>
    <!-- for datatable-->
  </body>
  <!-- END: Body-->
</html>