<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
error_reporting(0); 
include("../db.php");
$sessionprojectid = $_SESSION['project_id'];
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
                    <h4 class="card-title">Confirm List :- &nbsp; &nbsp; &nbsp;<?php
                   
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
							 $query="SELECT * FROM `Customer_Details` where projectid='$sessionprojectid' AND interested='interested' AND status='1' AND cpid='$mainid4'";
							 $result=mysqli_query($con,$query)or die(mysqli_error());
							
							 if(mysqli_affected_rows($con))
							{
								
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                       echo '<tr>';
                                       echo'<th>Delete</th>';
                                            echo'<th>SrNo</th>';
                                        	echo   '<th>Date</th>';
                                        	echo'<th>Time</th>';
                                         echo '<th>First Name</th>';
                                           echo '  <th>Last Name</th>';
                                            echo ' <th>Phone</th>';
                                              echo ' <th>Email</th>';
                                              echo ' <th>Residential Address</th>';
                                              echo ' <th>Residential Pincode</th>';
                                             
                                              echo ' <th>Configuration</th>';
                                              echo ' <th>Budget</th>';
                                             // echo ' <th>Area</th>';
                                              echo ' <th>Construction Status</th>';
                                              echo ' <th>Purpose of Buying</th>';
                                              echo ' <th>Source of Visit</th>';
                                              echo ' <th>Description</th>';
                                              echo ' <th>Name </th>';
                                              echo ' <th>Company Name</th>';
                                              echo ' <th>Mobile No.</th>';
                                              echo ' <th>Rera No.</th>';
                                             echo ' <th>Sourcing Manager</th>';
                                             echo  ' <th>Sales Manager</th>';
								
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
										// $nation=$row['nationality'];
										// $age=$row['age'];
										 $resaddress=$row['resaddress'];
										// $rescity=$row['rescity'];
										 //$reslocal=$row['reslocal'];
										 $respin=$row['respin'];
									
										 $configur=$row['configur'];
										 $budget=$row['budget'];
										// $area=$row['area'];
										 $construct=$row['construct'];
										 $buying=$row['buyingpurpose'];
										 $visit=$row['visit'];
										 $desc=$row['visitdesc'];
										 $visitname=$row['visitname'];
										 $visitmobile=$row['visitmobile'];
										 $visitcompany=$row['visitcompany'];
										 $visitrera=$row['visitrera'];
										 $srcmanage=$row['src_manager'];
										 $salesmanage=$row['sales_manager'];
										//list($yy,$mm,$dd) = explode('-', $expire);
                                       echo'<tr class="odd gradeX">';
                                       echo'<td><a href="#" onclick="dellete('.$id.')">Delete</a></td>';
                                           echo'<td>'.++$counter.'</td>';
                                            echo'<td>'.$date.'</td>';
                                            echo'<td>'.$time.'</td>';
                                            echo'<td>'.$fname.'</td>';
                                            // <a href="#" onclick="abc('.$id.')" data-toggle="modal" data-target="#zoomIn">
                                             echo'<td>'.$lname.'</td>';
                                             echo'<td>'.$phone.'</td>';
                                         echo'<td>'.$email.'</td>';
                                         // echo'<td>'.$nation.'</td>';
                                          //echo'<td>'.$age.'</td>';
                                          echo'<td>'.$resaddress.'</td>';
                                          //echo'<td>'.$rescity.'</td>';
                                         // echo'<td>'.$reslocal.'</td>';
                                          echo'<td>'.$respin.'</td>';
                                         // echo'<td>'.$emptype.'</td>';
                                        // echo'<td>'.$company.'</td>';
                                        // echo'<td>'.$offlocal.'</td>';
                                         // echo'<td>'.$offpin.'</td>';
                                         // echo'<td>'.$industry.'</td>';
                                          echo'<td>'.$configur.'</td>';
                                          echo'<td>'.$budget.'</td>';
                                         //echo'<td>'.$area.'</td>';
                                         echo'<td>'.$construct.'</td>';
                                          echo'<td>'.$buying.'</td>';
                                          echo'<td>'.$visit.'</td>';
                                          echo'<td>'.$desc.'</td>';
                                          echo'<td>'.$visitname.'</td>';
                                          echo'<td>'.$visitcompany.'</td>';
                                          echo'<td>'.$visitmobile.'</td>';
                                          echo'<td>'.$visitrera.'</td>';
								 		 echo'<td>'.$srcmanage.'</td>';
											  echo'<td>'.$salesmanage.'</td>';
											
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
									<div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69"
									 aria-hidden="true">
										<div class="modal-dialog" role="document" style="max-width:90%!important">
											<div class="modal-content">
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel69">VISITOR DETAILS <input type="text" id="date" ></h4>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												<div class="modal-body">
												    <div class="row">
												        <div class="col-md-4" style="text-align:center"><img id="photo1" src="" alt="Visitor image" class="users-avatar-shadow rounded-circle" height="200" width="200"></div>
												        <div class="col-md-4" style="text-align:center"><img id="photo2" src="" alt="Visitor image" class="users-avatar-shadow rounded-circle" height="200" width="200"></div>
												        <div class="col-md-4" style="text-align:center"><img id="photo3" src="" alt="Visitor image" class="users-avatar-shadow rounded-circle" height="200" width="200"></div>
												        
												    </div>
												    <hr>
												    <div class="row">
												        <div class="col-md-3" style="border-right:2px solid rgba(0,0,0,.1)">
												            <h5 style="text-align:center;text-decoration: underline;">Customer Details</h5>
												            <p>First Name : <input type="text" id="fname" class="form-control"></p>
												            <p>Last Name : <input type="text" id="lname" class="form-control"></p>
												            <p>Mobile No. : <input type="text" id="mobile" class="form-control"></p>
												            <p>Email : <input type="text" id="email" class="form-control"></p>
												            <p>Nationality : <input type="text" id="nationality" class="form-control"></p>
												            <p>Age : <input type="text" id="age" class="form-control"></p>
												            <p>Residential Address : <input type="text" id="resaddress" class="form-control"></p>
												            <p>City : <input type="text" id="rescity" class="form-control"></p>
												            <p>Locality : <input type="text" id="reslocal" class="form-control"></p>
												            <p>Pincode : <input type="text" id="respin" class="form-control"></p>
												            </div>
												        <div class="col-md-3" style="border-right:2px solid rgba(0,0,0,.1)">
												            <h5 style="text-align:center;text-decoration: underline;">Employement Details</h5>
												            <p>Employement Type : <input type="text" id="emptype" class="form-control"></p>
												            <p>Company Name : <input type="text" id="companyname" class="form-control"></p>
												            <p>Office Location : <input type="text" id="offlocal" class="form-control"></p>
												            <p>Pincode : <input type="text" id="offpin" class="form-control"></p>
												            <p>Industry : <input type="text" id="industry" class="form-control"></p>
												            </div>
												        <div class="col-md-3" style="border-right:2px solid rgba(0,0,0,.1)">
												            <h5 style="text-align:center;text-decoration: underline;">Requirements</h5>
												            <p>Configuration : <input type="text" id="configure" class="form-control"></p>
												            <p>Budget : <input type="text" id="budget" class="form-control"></p>
												            <p>Area (Sq Ft) : <input type="text" id="area" class="form-control"></p>
												            <p>Construction Status : <input type="text" id="construction" class="form-control"></p>
												            <p>Purpose of Buying : <input type="text" id="purpose" class="form-control"></p>
												            </div>
												        <div class="col-md-3">
												            <h5 style="text-align:center;text-decoration: underline;">Source of Visit</h5>
												            <p>Source : <input type="text" id="source" class="form-control"></p>
												            <p>Specification : <input type="text" id="specification" class="form-control"></p>
												            <p>Company Name : <input type="text" id="company2" class="form-control"></p>
												            <p>Mobile No. : <input type="text" id="mobile2" class="form-control"></p>
												            <p>Channel Partner Name : <input type="text" id="channel" class="form-control"></p>
												            <p>Rera No. : <input type="text" id="rera" class="form-control"></p>
												            <p>Visitor Type : <input type="text" id="visittype" class="form-control"></p>
												            </div>
												    </div>
												    <div class="row">
												        <div class="col-md-6" style="border-right:2px solid rgba(0,0,0,.1)">Sourcing Manager : <input type="text"  class="form-control" id="srcmanager" value="" name="srcmanager"></div>
												        <div class="col-md-6">Sales Manager : <input type="text" class="form-control" id="salesmanager" name="salesmanager" value=""></div>
												        </div>
												    
                           
										<input type="hidden" id="visitid" name="visitid">
												</div>
												<div class="modal-footer">
													<button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button>
													<button type="button" class="btn btn-outline-success" onclick="Updtethis()">Update</button>
												</div>
											</div>
										</div>
									</div>

        </div>
      </div>
    </div>
    <!-- END: Content-->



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
<script>
function abc(id){
     var $id=id;
        $.ajax({
      type: "POST",
      url: "getvisitor.php",
      data:{id:$id},
      success:function (data)
      {
        var response = $.parseJSON(data);
        console.log(response);
        $('#visitid').val(response.id);
        $('#date').val(response.visit_date);
        $('#age').val(response.age);
        $('#fname').val(response.fname);
        $('#lname').val(response.lname);
        $('#mobile').val(response.mobile);
        $('#resaddress').val(response.resaddress);
        $('#email').val(response.email);
        $('#nationality').val(response.nationality);
        $('#rescity').val(response.rescity);
        $('#reslocal').val(response.reslocal);
        $('#respin').val(response.respin);
        $('#emptype').val(response.emptype);
        $('#companyname').val(response.cmpname);
        $('#offlocal').val(response.offlocal);
        $('#offpin').val(response.offpin);
        $('#industry').val(response.industry);
        $('#configure').val(response.configur);
        $('#budget').val(response.budget);
        $('#area').val(response.area);
        $('#construction').val(response.construct);
        $('#purpose').val(response.buyingpurpose);
        $('#source').val(response.visit);
        $('#specification').val(response.visitdesc);
        $('#company2').val(response.visitcompany);
        $('#mobile2').val(response.visitmobile);
        $('#channel').val(response.visitname);
        $('#rera').val(response.visitrera);
        $('#srcmanager').val(response.src_manager);
        $('#photo1').attr('src', response.image1);
        $('#photo2').attr('src', response.image2);
        $('#photo3').attr('src', response.image3);
        $('#salesmanager').val(response.sales_manager);
        $('#visittype').val(response.customervisit);
        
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