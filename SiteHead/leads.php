<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
    $conn=mysqli_connect('119.18.54.70','realgblm_realgrowuser','P,iBjbHAsm;E','realgblm_RealGrow');
    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    require_once("../Superadmin/encrypt.php");
    $unique_id='avpride121';
   
    $query="SELECT * FROM landing_page WHERE unique_id='$unique_id' AND status='1'" ;
        $result=mysqli_query($conn,$query);
        while($row=mysqli_fetch_array($result)){
            $pageurl = $row['page_url'];
            $bldg = $row['building_name'];
            $fromid = $row['form_id'];
        }
    
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title> LEADS</title>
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
    .table td{
        padding:0.75rem;
    }
    #DataTables_Table_0_filter{
       float:right;
    }
    .table td, .table th{
        padding : 0.75rem 10px;
    }
    .btn{
        padding: 0.5rem 0.75rem;
    }
    </style>

  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu-modern 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
     
    <?php include('header.php'); ?> 
	
   <!-- BEGIN: Content-->
<?php
    echo '<div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
          <div class="content-header-left col-md-12 col-12 mb-2 breadcrumb-new">
            <h3 class="content-header-title mb-0 d-inline-block">' .$bldg .' - Leads Details <button onclick="google()" class="btn btn-success" style="background-color:#ffffff !important;"><img src="https://avpride.in/crm/image/google.png" width="50"></button> | <button onclick="social()" class="btn btn-success" style="background-color:#ffffff !important;"><img src="https://avpride.in/crm/image/meta.png" width="50"></button></h3>
            
          </div>
        </div>';
        ?>
            <div class="card" id="google">
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                        <?php
                              $query="SELECT * FROM `leads` where unique_id='$unique_id' AND status ='1' order by lead_id DESC";
                              $result=mysqli_query($conn,$query)or die(mysqli_error());
                              
                              if(mysqli_affected_rows($conn))
                              {
                                echo '<table class="table table-striped table-bordered file-export dataTable">';
                                echo '<thead>';
                                echo '<tr>';
          		                echo '<th style="width:5%">Sr no.</th>';
                                echo '<th style="width:10%">Lead Date</th>';
          		                echo '<th style="width:10%">Customer Name</th>';
                                echo '<th style="width:10%">Mobile Number</th>';
                                echo '<th style="width:10%">Email</th>';
                                echo '<th style="width:15%">System</th>';
                                echo '<th style="width:15%">Browser</th>';
                                echo '<th style="width:15%">IP Address</th>';
                                echo '</tr>';
                                echo '</thead>';
                                echo '<tbody>';
                            $srno='0';
                      		while($row=mysqli_fetch_array($result))
                      		{
                            $sr=$row['lead_id'];
                            $date=$row['date'];
                            $time=$row['time'];
                            $name=$row['name'];
                            $mobile=$row['mobilenumber'];
                            $system=$row['system'];
                            $browser=$row['browser'];
                            $ip=$row['ip_address'];
                            $email=$row['useremail'];
                            $decryptemail = decrypt($email,$private_secret_key);
                            $decryptmobile = decrypt($mobile,$private_secret_key);
                            
                                echo'<tr class="odd gradeX">';
                      		    echo'<td>'.++$srno.'</td>';
                                echo'<td>'.$date.' '.$time.'</td>';
                                echo'<td>'.$name.'</td>';
                                echo'<td>'.$mobile.'</td>';
                      			echo'<td>'.$email.'</td>';
                      			echo'<td>'.$system.'</td>';
                      			echo'<td>'.$browser.'</td>';
                      			echo'<td>'.$ip.'</td>';
                                
                                echo'</tr>';
                      		    }
                                echo'</tbody>';
                                echo'</table>';
                            }
                        ?>
                    </div>
                </div>
        	</div>
        </div>
        
        <div class="card" id="social" style="display:none;">
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <div class="table-responsive">
                        <?php
                              $query="SELECT * FROM `f_lead` where formid='278144175178992' order by id DESC";
                              $result=mysqli_query($conn,$query)or die(mysqli_error());
                              
                              if(mysqli_affected_rows($conn) )
                              {
                                    echo '<table class="table table-striped table-bordered file-export dataTable">';
                                    echo '<thead>';
                                    echo '<tr>';
          		                      echo '<th style="width:5%">Sr no.</th>';
                                    echo '<th style="width:10%">Lead Date</th>';
          		                      echo '<th style="width:10%">Customer Name</th>';
                                    echo '<th style="width:10%">Mobile Number</th>';
                                    echo '<th style="width:10%">Email</th>';
                                    echo '<th style="width:15%">City</th>';
                                    echo '<th style="width:15%">Campaign Name</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                $srno='0';
                              		while($row=mysqli_fetch_array($result))
                              		{
                                    $sr='1';
                                    $create_time=$row['create_time'];
                                    $name=$row['full_name'];
                                    $mobile=$row['phone_number'];
                                    $email=$row['email'];
                                    $city=$row['city'];
                                    $campaign_name=$row['campaign_name'];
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

<!-- // Basic form layout section end -->

<?php include('footer.php'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
<script>
        // Function to fetch data
        function fetchData(url) {
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    // Process the fetched data and send it to the server
                    sendDataToServer(data);
                })
                .catch(error => {
                    console.error('Error fetching data:', error);
                });
        }
        // Function to send data to server
        function sendDataToServer(data) {
            // Send data to the server using AJAX
            $.ajax({
                type: 'POST',
                url: '../Superadmin/leadsdb.php', // Replace with your server URL
                contentType: 'application/json',
                data: JSON.stringify(data),
                success: function(response) {
                    console.log('Data sent successfully:', response);
                },
                error: function(xhr, status, error) {
                    console.error('Error sending data:', error);
                }
            });
        }
        // Initial fetch
        $(function() {
            const formid ='<?= $fromid ?>';
            const accessToken = 'EAAQfgmIJPjMBO7FZAmxJc3Vtyd0OUKuEKN4MNQ4tqB9lGYZApjqrbbvjRf1WMEGc1kHLF1MHrKCdByjmZAmmvkdU4OelyeP9W15K1NI8ay2YEZCdD5PY5Ik6dLhMy1E5qeKjwUu3EEiX9ncNPvCYn6kjrtsb23GONlsggqhc1b4sfKysxMKoIeuU';// Replace with your actual access token
            const url = `https://graph.facebook.com/v19.0/${formid}/leads?access_token=${accessToken}&fields=created_time,id,ad_id,ad_name,form_id,campaign_name,field_data&limit=10000`;
            fetchData(url);
        });
    </script>
    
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