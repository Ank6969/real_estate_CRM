<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");
 $id=$_SESSION['username'];
    $sessionprojectid=$_SESSION['project_id'];
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $fname=$row1['fullname'];
        $staff_id=$row1['staff_id'];
        $staffimage=$row1['staff_image'];
        }
        
    $sourceid = $_GET['sourceid'];
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>All CPs</title>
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
                    <h4 class="card-title">Channel Partner List</h4>
                    <div class="row" style="margin-top:20px;">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="sourcingManager">Sourcing Manager</label>
                                <select id="sourcingManager" class="form-control" onchange="updateSessionValue(this.value)">
                                    <option value="">All</option>
                                    <?php
                                        $query="SELECT * FROM Staff a inner join Assign_Project b on FIND_IN_SET(a.staff_id,b.Sourcing_Manager) WHERE a.status='1' and b.project_id='$sessionprojectid'";
							            $result=mysqli_query($con,$query);
							            while($row=mysqli_fetch_array($result))
									    {
                                            $staffid = $row['staff_id'];
                                            $fullname = $row['fullname'];
                                            echo '<option value="'.$staffid.'" ' . ($staffid == $sourceid ? 'selected' : '') . '>'.$fullname.'</option>';
									    }
									?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                            
						<?php
						    if($sourceid != ' '){
						    $query="SELECT a.id, a.name, a.email, a.mobile, a.company, a.rera, a.gst, a.aadhar_no, a.pan_no, a.date, b.fullname FROM 
						        CP_Details a INNER JOIN Staff b ON a.Sourcing_ID = b.staff_id WHERE a.status!='0' and a.Sourcing_ID='$sourceid' order by a.id DESC";
						    }
							 $result=mysqli_query($con,$query);
							
							if(mysqli_affected_rows($con))
							    {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                        echo '<tr>';
                                        echo'<th>Delete</th>';
                                        echo'<th>SrNo</th>';
                                        echo'<th>Date</th>';
                                        echo'<th>Sourcing Manager</th>';
                                        echo '<th>Full Name</th>';
                                        echo '<th>Email</th>';
                                        echo '<th>Mobile</th>';
                                        echo'<th>Company</th>';
                                        echo '<th>Rera</th>';
                                        echo '<th>GST</th>';
                                        echo '<th>Aadhar No</th>';
                                        echo '<th>Pan No</th>';
                                        echo '<th>Image</th>';
                                    
                                        echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									 while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									    $sourcname=$row['fullname'];
									    $fname=$row['name'];
                                        $email=$row['email'];
                                        $mobile=$row['mobile'];
									   	$company=$row['company'];
									   	$rera=$row['rera'];
										$gst=$row['gst'];
									   	$aadhar_no=$row['aadhar_no'];
										$pan_no=$row['pan_no'];
										$date=$row['date'];
										$date1 = date('d-m-Y', strtotime($date));
										
                                        echo'<tr class="odd gradeX">';
                                        echo'<td><a href="ChannelPartner_Master.php?id='.$id.'" id="edit"><i class="fa fa-edit"></i></a> / 
                                              <a href="#" onclick="delette('.$id.')" name="delette" id="delette"><i class="fa fa-trash-o text-danger"></i></a></td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date1.'</td>';
                                        echo'<td>'.$sourcname.'</td>';
                                        echo'<td>'.$fname.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$mobile.'</td>';
                                        echo'<td>'.$company.'</td>';
                                        echo'<td>'.$rera.'</td>';
                                        echo'<td>'.$gst.'</td>';
                                        echo'<td>'.$aadhar_no.'</td>';
                                        echo'<td>'.$pan_no.'</td>';
                                        echo'<td><a data-toggle="modal" data-target="#zoomIn" onclick="abc('.$id.')" class="text-primary">Image</a></td>';
                                    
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
  
  	            <div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
					<div class="modal-dialog" role="document" style="max-width:50%">
						<div class="modal-content">
							<div class="modal-header">
								<h4 class="modal-title" id="myModalLabel69">Image</h4>
								<button type="button" class="close" data-dismiss="modal" aria-label="Close">
									<span aria-hidden="true">&times;</span>
								</button>
							</div>
							<div class="modal-body">
								<div class="row">
									<div class="col-md-6" style="border-bottom: 1px solid; border-right: 1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">Rera</h4><img id="rerapdf" src="" width="200">
									</div>
									<div class="col-md-6"  style="border-bottom:1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">GST</h4><img id="gstpdf" src="" width="200">
									</div>
								</div>
								<div class="row">	
									<div class="col-md-6 sdfd" style="border-right: 1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">Aadhar Card</h4><img id="aadharpdf" src="" width="200">
									</div>
									<div class="col-md-6" style="text-align-last:center;">
									    <h4 class="font-weight-bold">Pan Card</h4><img id="panpdf" src="" width="200">
									</div>
								</div>
								<div class="row">	
									<div class="col-md-12 sdfd" style="border-right: 1px solid; text-align-last:center;">
									    <h4 class="font-weight-bold">Check</h4><img id="chequepdf" src="" width="200">
									</div>
								</div>
							</div>
						</div>
					</div>
                </div>
  <!-- Modal -->
  
  <script type="text/javascript">
    function delette(id){
       var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true)
        {
        var tablename = "CP_Details";
            $.ajax({
            type: "POST",
            url: "delete.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="AllChannelPartner.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });          
        }
    else{}
    };
</script>
    <script>
        function updateSessionValue(value) {
            var currentUrl = window.location.href;
            var separator = currentUrl.includes('?') ? '&' : '?';
            var newUrl = currentUrl + separator + 'sourceid=' + encodeURIComponent(value);
            window.location.href = newUrl;
        }
    </script>
    <script>
    function abc(id) {
        $.ajax({
            type: "POST",
            url: "../SourcingManager/Getcpdetail.php",
            data: { id: id },
            success: function(data) {
                var response = $.parseJSON(data);
                console.log(response);
                $('#rerapdf').attr('src', response.rerapdf);
                $('#gstpdf').attr('src', response.gstpdf);
                $('#aadharpdf').attr('src', response.aadharpdf);
                $('#panpdf').attr('src', response.panpdf);
                $('#chequepdf').attr('src', response.chequepdf);
            }
        });
    }
    </script> 
    <?php include('footer.php'); ?>
    
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/js/scripts/tables/datatables-extensions/datatable-button/datatable-html5.min.js"></script>
    <!-- END: Page JS-->
  </body>
  <!-- END: Body-->
</html>