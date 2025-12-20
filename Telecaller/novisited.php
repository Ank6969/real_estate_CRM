<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");
$sessionprojectid = $_SESSION['project_id'];
 $id=$_SESSION['username'];
?>
<?php
$query="SELECT * FROM `Telecaller` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
        {
        $mainid4=$row1['id'];
        }
?>
<!DOCTYPE html>

<?php include('../db.php');
$currentdate = date('Y-m-d');
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <title>Not Visited Details</title>
    <link rel="apple-touch-icon" href="../app-assets/logo.png">
    <link rel="shortcut icon" type="image/x-icon" href="../app-assets/logo.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/extensions/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/buttons.bootstrap4.min.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->

  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns   fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body"><!-- Hospital Info cards -->

<div class="row">
  
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Not Visitor List :- &nbsp; &nbsp; &nbsp;
                <select name="project" id="project"  style="padding:5px 15px; border-radius:10px;"  onchange="update_session_value(this.value)">
                <?php
                   $sql="SELECT * FROM Project where status='1'";
                    $result1=mysqli_query($con,$sql);
                    while($row2=mysqli_fetch_array($result1))
                  {
                  $project_id=$row2['project_id'];
                   $project_name=$row2['project_name'];
                   if($project_id == $sessionprojectid){
                       echo '<option value="'.$project_id.'" selected>'.$project_name.'</option>';
                   }else{
                  echo '<option value="'.$project_id.'" >'.$project_name.'</option>';}
                  }
                  ?></h4>
                    <li class="dropdown dropdown-language nav-item" style="align-self:center;">
                </select>

              </li>
                    <!--<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>-->
                    <div class="heading-elements">
                        <ul class="list-inline mb-0">
                            <li><a data-action="collapse"><i class="ft-minus"></i></a></li>
                            <li><a  onClick="window.location.reload();"><i class="ft-rotate-cw"></i></a></li>
                            <li><a data-action="expand"><i class="ft-maximize"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
					 <!--<form action="excel_import.php?id=demo-list" method="POST">
	                <button type="submit" name="export" class="btn btn-info">Download Data</button>
					</form>-->
                        <p class="card-text"></p>
                        <div class="table-responsive">
	               
						<?php
				
						 
							// $query="SELECT * FROM `Customer_Details` where visit_date < '$cdate' and status='2'";
							  $query="SELECT * FROM `Customer_Details` where projectid='$sessionprojectid' AND visit_date <= '$currentdate' AND status='2' AND teleid='$mainid4'";
							 //echo $query;
							 $result =mysqli_query($con,$query)or die(mysqli_error());
						
							 if(mysqli_affected_rows($con))
							{
								
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                       echo '<tr>';
                                       echo'<th>Delete</th>';
                                            echo'<th>SrNo</th>';
                                        	echo'<th>Date</th>';
                                        	echo'<th>Time</th>';
                                            echo'<th>Full Name</th>';
                                            echo'<th>Phone</th>';
                                            echo'<th>Email</th>';
                                            echo'<th>Residential Address</th>';
                                            echo'<th>Configuration</th>';
                                            echo'<th>Budget</th>';
								
                                        echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									 while($row=mysqli_fetch_array($result))
									{
									    
									     $id=$row['id'];
									   	 $date=$row['visit_date'];
									   	 $time=$row['visit_time'];
									   	 $fname=$row['fname'];
									   	 $lname=$row['lname'];	
										 $phone=$row['mobile'];
										 $email=$row['email'];
										 $resaddress=$row['resaddress'];
										 $respin=$row['respin'];
										 $configur=$row['configur'];
										 $budget=$row['budget'];
										 
										//list($yy,$mm,$dd) = explode('-', $expire);
                                        echo'<tr class="odd gradeX">';
                                        echo'<td><a href="#" onclick="delette('.$id.')" name="delette" id="delette"><button type="button" class="btn btn-sm round btn-outline-danger">Delete</button></a></td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$time.'</td>';
                                        echo'<td class="danger">'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$resaddress.' ,'.$respin.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
											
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
    <!-- END: Content-->
 <script type="text/javascript">
   function delette(id){
       var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true)
      {
        var tablename = "Customer_Details";
        
 //alert($id);
            $.ajax({
            type: "POST",
            url: "deletevisitor.php",
        //async:false,
                data:{id:id,tablename:tablename},
                 
            })
            .done(function(data){
            
             var response = $.parseJSON(data);
             console.log(data);
            
                window.location="novisited.php";
                alert("Your Details Deleted SuccessFully");
            
                })
                .fail(function(){
                alert("Oops!!");
            });          
     }
else{}
    };
</script>

    <!-- Buynow Button-->
    
    <script>
    function update_session_value(value) {
        $.ajax({
            type: "POST",
            url: '../changesession.php', // change url as your 
            data: 'project=' + value,
            dataType: 'json',
            success: function (data) {
                
            }
        });
        window.location.reload();
    }

</script>
   
    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    <?php include('footer.php'); ?>


    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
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

    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->

  </body>
  <!-- END: Body-->
</html>