<?php
session_start();
$sessionprojectid = $_SESSION['project_id'];
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
error_reporting(0); 

include("../db.php");

// echo $_SESSION['project_id'];
 $id=$_SESSION['username'];

$query="SELECT * FROM `Staff` WHERE username='$id'";
//echo $query;
             $result=mysqli_query($con,$query);
                            
              while($row1=mysqli_fetch_array($result))
                  {    
                  $fname=$row1['fullname'];
                  $staff_id=$row1['staff_id'];
                  //echo $role_id;
                  }       

$query="SELECT * FROM `CP_Details` WHERE username='$id'";
             $result=mysqli_query($con,$query);
                            
              while($row1=mysqli_fetch_array($result))
                  {    
                  $mainid4=$row1['id'];
                  
                  }
                         
?>

<!DOCTYPE html>

<!-- <?php include('../db.php');
$currentdate = date('Y-m-d');
?> -->

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <title>MY Visitor Details</title>
    <link rel="apple-touch-icon" href="../app-assets/jsb-fav.png">
    <link rel="shortcut icon" type="image/x-icon" href="../app-assets/jsb-fav.png">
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
<style>
.modal-header .close {
     padding: 0rem; 
    margin: -4rem -0.6rem -1rem -10px;
}
.abcd{
    font-weight: 700;
    color: #000c;
}
</style>
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns   fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <script type="text/javascript">

</script>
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
                    <h4 class="card-title">Booking List :- &nbsp; &nbsp; &nbsp;<?php
                    
                    $sql="SELECT * FROM Project where status='1'";
                    $result1=mysqli_query($con,$sql);
                   // echo $sql;
                ?>
                <select name="project" id="project"  style="padding:5px 15px; border-radius:10px;"  onchange="update_session_value(this.value)">
                <?php
                    while($row2=mysqli_fetch_array($result1))
                  {
                  $project_id=$row2['project_id'];
                   $project_name=$row2['project_name'];
                   if($project_id == $sessionprojectid){
                       echo '<option value="'.$project_id.'" selected>'.$project_name.'</option>';
                   }else{
                  echo '<option value="'.$project_id.'" >'.$project_name.'</option>';}
                  }
                  ?> </span></h4>
                    <li class="dropdown dropdown-language nav-item" style="align-self:center;">

                
                </select>

              </li>
                    <a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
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
						$cdate = date('Y-m-d');
							 $query="SELECT * FROM `Booking` where project_id='$sessionprojectid' AND status='1' AND cp_id='$mainid4'";
							
							 $result=mysqli_query($con,$query)or die(mysqli_error());
				// 		echo $query;
							if(mysqli_affected_rows($con))
							{
								
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                        echo '<tr>';
                                        // echo'<th>Delete</th>';
                                        echo'<th>SrNo</th>';
                                        echo'<th>Date</th>';
                                        // echo'<th>Sourcing Manager</th>';
                                        echo '<th>Flat No.(Area)</th>';
                                        echo '<th>Wing</th>';
                                        echo '<th>Full Name</th>';
                                        echo'<th>Mobile No.</th>';
                                        echo '<th>Email</th>';
                                        echo '<th>Aadhar / Pan No.</th>';
                                        echo '<th>Address</th>';
                                         echo '<th>Show All</th>';
                                     
                                        echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									 while($row=mysqli_fetch_array($result))
									{
									    $id2=$row['booking_id']; 
									     $date=$row['date'];
									     $time=$row['time'];
                                         $custid=$row['customer_id'];
                                         $cpid=$row['cp_id'];
									   	 $projectid=$row['project_id'];
									   	 $srcid=$row['src_id'];	
										 $closeid=$row['close_id'];
									   	 $flatno=$row['flat_no'];	
										 $wing=$row['wing'];
										 $areause=$row['area_use'];
										 $fname1=$row['fname1'];
										 $lname1=$row['lname1'];
										 $mobile1=$row['mobile1'];
									     $mobile2=$row['mobile2'];
                                         $email1=$row['email1'];
                                         $aadhar1=$row['aadhar1'];
									   	 $pan1=$row['pan1'];
									   	 $address1=$row['address1'];	
										 $fname2=$row['fname2'];
									   	 $lname2=$row['lname2'];	
										 $mobile3=$row['mobile3'];
										 $mobile4=$row['mobile4'];
										 $email2=$row['email2'];
										 $aadhar2=$row['aadhar2'];
										 $pan2=$row['pan2'];
									   	 $address2=$row['address2'];
									   	 $loan=$row['loan'];
									   	 $tokenamt=$row['token_amt'];	
										 $tokenpay=$row['token_pay'];
										 $cpname=$row['cp_name'];
										 $cpmobile=$row['cp_mobile'];
										 $cpemail=$row['cp_email'];
										 $cpcompany=$row['cp_company'];
									   	 $cprera=$row['cp_rera'];


                                        echo'<tr class="odd gradeX">';
                                        // echo'<td><a href="#" onclick="delette('.$id.')" name="delette" id="delette">Delete</a></td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$flatno.' &nbsp;('.$areause.')</td>';
                                        echo'<td>'.$wing.'</td>';
                                        echo'<td>'.$fname1.' '.$lname1.'</td>';
                                        echo'<td>'.$mobile1.' / '.$mobile2.'</td>';
                                        echo'<td>'.$email1.'</td>';
                                        echo'<td>'.$aadhar1.' / '.$pan1.'</td>';
                                        echo'<td>'.$address1.'</td>';
                                        echo'<td><a href="#" onclick="abc('.$id2.')" data-toggle="modal" data-target="#zoomIn">Show All</a></td>';
                                        // echo'<td>'.$pan_no.'</td>';
                                    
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
  
  <!-- Modal -->
				<div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
				<div class="modal-dialog" role="document" style="max-width:90%!important">
					<div class="modal-content">
					     <h4 style="text-align:center; margin-top:11px;">BOOKED DETAILS<br><label id="projectname" class="abcd"></h4>
						<div class="modal-header">
							   
							<h4 class="modal-title" id="myModalLabel69">
							<div style="display:flex; gap:32px;">
							<p><span class="abcd">Date</span> : <label id="date0"></p>
							<p><span class="abcd">Time</span> : <label id="time0"></p>
							<p><span class="abcd">Flat No.</span> : <label id="flatno0"></p>
							<p><span class="abcd">Wing</span> : <label id="wing0"></p>
							<p><span class="abcd">Area</span> : <label id="areause0"></p>
							</div>
							</h4>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true" class="abcd" style="font-size:40px;">&times;</span>
							</button>
						</div>
						<div class="modal-body">
							<hr>
							<div class="row">
								<div class="col-md-3" style="border-right:2px solid rgba(0,0,0,.1)">
									<h4 style="text-align:center; text-decoration:underline; margin-bottom:20px;">1st Applicant</h4>
									<!--<label for="invoiceno">First Name :</label><label id="1fname0"></label>-->
									<p><span class="abcd">First Name</span> : <label id="1fname0"></label></p>
									<p><span class="abcd">Last Name</span> : <label id="1lname0"></label></p>
									<p><span class="abcd">1st Mobile No.</span> : <label id="1mobile0"></label></p>
									<p><span class="abcd">2nd Mobile No.</span> : <label id="2mobile0"></label></p>
									<p><span class="abcd">Email</span> : <label id="1email0"></label></p>
									<p><span class="abcd">Aadhar No.</span> : <label id="1aadhar0"></label></p>
									<p><span class="abcd">Pan No.</span> : <label id="1pan0"></label></p>
									<p><span class="abcd">Address</span> : <label id="1address0"></label></p>
								</div>
								<div class="col-md-3" style="border-right:2px solid rgba(0,0,0,.1)">
									<h4 style="text-align:center; text-decoration:underline; margin-bottom:20px;">2nd Applicant</h4>
									<p><span class="abcd">First Name</span> : <label id="2fname0"></label></p>
									<p><span class="abcd">Last Name</span> : <label id="2lname0"></label></p>
									<p><span class="abcd">1st Mobile No.</span> : <label id="3mobile0"></label></p>
									<p><span class="abcd">2nd Mobile No.</span> : <label id="4mobile0"></label></p>
									<p><span class="abcd">Email</span> : <label id="2email0"></label></p>
									<p><span class="abcd">Aadhar No.</span> : <label id="2aadhar0"></label></p>
									<p><span class="abcd">Pan No.</span> : <label id="2pan0"></label></p>
									<p><span class="abcd">Address</span> : <label id="2address0"></label></p>
								</div>
								<div class="col-md-3" style="border-right:2px solid rgba(0,0,0,.1)">
									<h4 style="text-align:center; text-decoration:underline; margin-bottom:20px;">Channel Partner</h4>
									<p><span class="abcd">Full Name</span> : <label id="cp_name0"></label></p>
									<p><span class="abcd">Mobile No.</span> : <label id="cp_mobile0"></label></p>
									<p><span class="abcd">Email</span> : <label id="cp_email0"></label></p>
									<p><span class="abcd">Company Name</span> : <label id="cp_company0"></label></p>
									<p><span class="abcd">Rera No.</span> : <label id="cp_rera0"></label></p>
								</div>
								<div class="col-md-3">
									<h4 style="text-align:center; text-decoration:underline; margin-bottom:20px;">Loan & Amount</h4>
									 <p><span class="abcd">Loan / Self</span> : <label id="loan0"></label></p>
									 <p><span class="abcd">Token By</span> : <label id="token_pay0"></label></p>
									 <p><span class="abcd">Token Amount</span> : <label id="token_amt0"></label></p>
									 <h4 style="text-align:center; text-decoration:underline; margin-bottom:20px;">Sourcing Manager</h4>
									 <p><span class="abcd">Name</span> : <label id="srcmanager"></label></p>
								</div>
							</div>
												    <!--<div class="row">-->
												    <!--    <div class="col-md-6" style="border-right:2px solid rgba(0,0,0,.1)">Sourcing Manager : <input type="text"  class="form-control" id="srcmanager" value="" name="srcmanager"></div>-->
												    <!--    <div class="col-md-6">Sales Manager : <input type="text" class="form-control" id="salesmanager" name="salesmanager" value=""></div>-->
												    <!--    </div>-->
												    
                           
										<!--<input type="hidden" id="visitid" name="visitid">-->
            <!--                            <div class="modal-footer">-->
													<!-- <button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button> -->
												<!--	<button type="button" class="btn btn-outline-success" onclick="Updtethis()">Update</button>-->
												<!--</div>-->
												</div>
												
											</div>
										</div>
									</div>
    <!-- END: Content-->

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

    <!-- Buynow Button-->
<script>
function abc(id2){
     var $id2=id2;
        $.ajax({
      type: "POST",
      url: "GetBooking_Details.php",
      data:{id2:$id2},
      success:function (data)
      {
        var response = $.parseJSON(data);
        console.log(response);
        
        $('#bookingid0').val(response.booking_id);
        $('#date0').html(response.date);
        $('#time0').html(response.time);
        $('#flatno0').html(response.flat_no);
        $('#wing0').html(response.wing);
        $('#areause0').html(response.area_use);
        $('#1fname0').html(response.fname1);
        $('#1lname0').html(response.lname1);
        $('#1mobile0').html(response.mobile1);
        $('#2mobile0').html(response.mobile2);
        $('#1email0').html(response.email1);
        $('#1aadhar0').html(response.aadhar1);
        $('#1pan0').html(response.pan1);
        $('#1address0').html(response.address1);
        $('#2fname0').html(response.fname2);
        $('#2lname0').html(response.lname2);
        $('#3mobile0').html(response.mobile3);
        $('#4mobile0').html(response.mobile4);
        $('#2email0').html(response.email2);
        $('#2aadhar0').html(response.aadhar2);
        $('#2pan0').html(response.pan2);
        $('#2address0').html(response.address2);
        $('#loan0').html(response.loan);
        $('#token_amt0').html(response.token_amt);
        $('#token_pay0').html(response.token_pay);
        $('#cp_name0').html(response.cp_name);
        $('#cp_mobile0').html(response.cp_mobile);
        $('#cp_email0').html(response.cp_email);
        $('#cp_company0').html(response.cp_company);
        $('#cp_rera0').html(response.cp_rera);
        $('#srcmanager').html(response.fullname);
        $('#projectname').html(response.project_name);
        // $('#srcmanager').val(response.src_manager);
        // $('#photo1').attr('src', response.image1);
        // $('#photo2').attr('src', response.image2);
        // $('#photo3').attr('src', response.image3);
        // $('#salesmanager').val(response.sales_manager);
        // $('#visittype').val(response.customervisit);
        
        }
  }); 
};

function Updtethis(){
       
       var $id = document.getElementById('visitid').value;
        var date=document.getElementById('date').value;
        var age=document.getElementById('age').value;
        var fname = document.getElementById('fname').value;
        var lname=document.getElementById('lname').value;
        var mobile=document.getElementById('mobile').value;
        var resaddress = document.getElementById('resaddress').value;
        var email=document.getElementById('email').value;
        var nationality=document.getElementById('nationality').value;
        var rescity = document.getElementById('rescity').value;
        var reslocal=document.getElementById('reslocal').value;
        var respin=document.getElementById('respin').value;
        var emptype = document.getElementById('emptype').value;
        var companyname=document.getElementById('companyname').value;
        var offlocal=document.getElementById('offlocal').value;
        var offpin = document.getElementById('offpin').value;
        var industry=document.getElementById('industry').value;
        var configure=document.getElementById('configure').value;
        var budget = document.getElementById('budget').value;
        var area=document.getElementById('area').value;
        var construction=document.getElementById('construction').value;
        var purpose = document.getElementById('purpose').value;
        var source=document.getElementById('source').value;
        var specification=document.getElementById('specification').value;
        var company2 = document.getElementById('company2').value;
        var mobile2=document.getElementById('mobile2').value;
        var channel=document.getElementById('channel').value;
        var rera = document.getElementById('rera').value;
        var src=document.getElementById('srcmanager').value;
        var sales=document.getElementById('salesmanager').value;
        var type=document.getElementById('visittype').value;
    
            $.ajax({
            type: "POST",
            url: "updatevisitor.php",
            data:{id:$id,src:src,sales:sales,date:date,age:age,fname:fname,lname:lname,mobile:mobile,resaddress:resaddress,email:email,nationality:nationality,
                rescity:rescity,reslocal:reslocal,respin:respin,emptype:emptype,companyname:companyname,offlocal:offlocal,offpin:offpin,industry:industry,
                configure:configure,budget:budget,area:area,construction:construction,purpose:purpose,source:source,specification:specification,
                company2:company2,mobile2:mobile2,channel:channel,rera:rera,type:type
            },
                    })
            .done(function(data){
alert("Details Updated.....");
            window.location="newvisitor.php";
                })
                .fail(function(){
               alert("Details Updated.....");
            window.location="newvisitor.php";
            });
        };
        
        function dellete(id){
         var r=confirm("Are you sure you want to Delete ?");
if (r==true)
  {
            $.ajax({
            type: "POST",
            url: "deletevisitor.php",
            data:{id:id},
                    })
            .done(function(data){
alert("Details Deleted....");
            window.location="newvisitor.php";
                })
                .fail(function(){
               alert("oops");
           // window.location="newvisitor.php";
            });
        }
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