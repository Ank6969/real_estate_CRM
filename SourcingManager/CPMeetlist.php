<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
    include("../db.php");
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $mainid3=$row1['staff_id']; }
    
    $logo="SELECT * FROM `logo`";
    $logores=mysqli_query($con,$logo);
    while($logorow=mysqli_fetch_array($logores))
    { $logoimage=$logorow['image']; }
?>

<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>CP List</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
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
    <style>
    .modal-header .close {
         padding: 0rem; 
        margin: -4rem -0.6rem -1rem -10px;
    }
    .abcd{
        font-weight: 700;
        color: #000c;
        width: 100%;
    }
    .dfgh{
        padding:5px;
        }
    .ab{
        border:none;
    }
    </style>
<style>
    /* Responsive styles for the table - Small screens */
    @media (max-width: 576px) {
        #date0{
            padding: 7px 9px!important;
        }
    }
    /* Responsive styles for the table - Extra large screens */
    @media (min-width: 993px)  and (max-width: 1024px) {
    .modal-header{
        border-bottom: 6px solid #626e82 !important;
    }
    }
    .error{
        color:red;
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
        
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                   <h4 class="card-title">Channel Partner List <span class="badge badge badge-info badge-pill mr-2">
                    <?php
                        $query3="SELECT count(id) FROM `CP_Meet` where Sourcing_ID='$mainid3' and status='1'";
                        $result3=mysqli_query($con,$query3);
                        if(mysqli_affected_rows($con))
                        {
                            $row3=mysqli_fetch_array($result3);
                            echo $row3['count(id)'];
                        }
                    ?></span></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                            
						<?php
							$query="SELECT * FROM `CP_Meet` where Sourcing_ID='$mainid3' and status='1' order by id DESC";
							$result=mysqli_query($con,$query);
    							if(mysqli_affected_rows($con))
    							{
    								echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>Delete</th>';
                                    echo'<th>Update</th>';
                                    echo'<th>SrNo</th>';
                                    echo '<th>Date</th>';
                                    echo '<th>Name</th>';
                                    echo '<th>Email</th>';
                                    echo ' <th>Mobile</th>';
                                    echo ' <th>Company</th>';
                                    echo ' <th>Rera</th>';
                                    echo ' <th>GST</th>';
                                    echo ' <th>Aadhar Number</th>';
                                    echo ' <th>Pan Number</th>';
								    
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['date'];
									   	$fname=$row['name'];
                                        $email=$row['email'];	
										$phone=$row['mobile'];
										$company=$row['company'];
										$rera=$row['rera'];
										$gst=$row['gst'];
										$aadhar=$row['aadhar_no'];
										$pan=$row['pan_no'];
										
                                       echo'<tr class="odd gradeX">';
                                       echo'<td><a href="#" onclick="delette('.$id.')" name="delette" id="delette""><i class="fa fa-trash-o" style="font-size:20px;color:red"></i> &nbsp;/</a>
                                       <a href="CP_Meet.php?id='.$id.'"> &nbsp;<i class="fa fa-edit" style="font-size:20px;color:green"></i></a></td>';
                                       echo'<td><a href="#" onclick="abc('.$id.')" data-toggle="modal" data-target="#inlineForm">
                                                    <button class="btn btn-success btn-sm round px-2">Update</button>
                                                </a></td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$company.'</td>';
                                        echo'<td>'.$rera.'</td>';
                                        echo'<td>'.$gst.'</td>';
                                        echo'<td>'.$aadhar.'</td>';
                                        echo'<td>'.$pan.'</td>';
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
      </div>
    </div>
    </div>
    <!-- END: Content-->
    
        <div class="modal fade" id="inlineForm" tabindex="-1" role="dialog" aria-labelledby="myModalLabel33" aria-hidden="true">
          <div class="modal-dialog modal-lg">
            <div class="modal-content">
              <div class="modal-header" style="background:#b9a11f;">
                <h3 class="modal-title" style="margin-right: 0px;color: #fff;font-weight: 800;" id="exampleModalLabel">Visitor Details</h3>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
                <div class="modal-body">
                  <div class="row justify-content-center">
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold">Full Name:</div>
                          <div class="col-6"><input type="text" name="name0" id="name0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <input type="hidden" name="id3" id="id3">
                    <input type="hidden" name="sourceid0" id="sourceid0" value="<?= $mainid3?>">
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold">Email:</div>
                          <div class="col-6"><input type="text" name="email0" id="email0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold">Mobile Number:</div>
                          <div class="col-6"><input type="text" name="mobile0" id="mobile0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold">Company:</div>
                          <div class="col-6"><input type="text" name="company0" id="company0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold">Rera:</div>
                          <div class="col-6"><input type="text" name="rera0" id="rera0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold;">GST No.:</div>
                          <div class="col-6"><input type="text" name="gst0" id="gst0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold;">Aadhar No.:</div>
                          <div class="col-6"><input type="text" name="aadhar0" id="aadhar0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold;">Pan No.:</div>
                          <div class="col-6"><input type="text" name="pan0" id="pan0" class="abcd ab" readonly></div>
                        </div>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold;">User Name:</div>
                          <div class="col-6"><input type ="text" id="username0" onkeyup="getvisit();checkInputs()" name="username0" class="abcd"></div>
                        </div>
                        <h6 id="error" style="color:red;font-weight:bold;display:none;text-align:center">USERNAME ALREADY EXIST</h6>
                      </div>
                    </div>
                    <div class="col-md-6">
                      <div class="dfgh card">
                        <div class="row">
                          <div class="col-6 text-right" style="font-weight:bold;">Password:</div>
                          <div class="col-6"><input type ="text" id="password0" onkeyup="checkInputs()" name="password0" class="abcd"></div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary" data-dismiss="modal" value="close">Close</button>
                    <button type="button" name="submit" id="submitButton" class="btn btn-primary" onclick="Updtethis()" disabled>Save</button>
                </div>
            </div>
          </div>
        </div>
  


<script type="text/javascript">
   function delette(id){
       var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true){
        var tablename = "CP_Meet";
            $.ajax({
            type: "POST",
            url: "delete.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="CPMeetlist.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });          
        }
    };
</script>
<script>
function Updtethis(){
       var id = document.getElementById('id3').value;
        var sourceid0=document.getElementById('sourceid0').value;
        var name0=document.getElementById('name0').value;
        var email0 = document.getElementById('email0').value;
        var mobile0=document.getElementById('mobile0').value;
        var company0=document.getElementById('company0').value;
        var rera0=document.getElementById('rera0').value;
        var gst0=document.getElementById('gst0').value;
        var aadhar0=document.getElementById('aadhar0').value;
        var pan0=document.getElementById('pan0').value;
        var username0=document.getElementById('username0').value;
        var password0=document.getElementById('password0').value;

            $.ajax({
            type: "POST",
            url: "Updatecpmeet.php",
            data:{id:id,sourceid0:sourceid0,name0:name0,email0:email0,mobile0:mobile0,company0:company0,rera0:rera0,gst0:gst0,aadhar0:aadhar0,pan0:pan0,username0:username0,password0:password0},
                    })
                    .done(function(data){
                window.location.reload();
                })
                .fail(function(){
                alert("Oops!!");
            });
        };
</script>
<script>
function abc(id2) {
    $('#id3').val(id2);
    var $id2 = id2;
        $.ajax({
      type: "POST",
      url: "getcpmeetdata.php",
      data: { id2: $id2 },
      success:function (data)
      {
        var response = $.parseJSON(data);
        console.log(response);
        
        $('#id0').val(response.id);
        $('#sourceid0').html(response.Sourcing_ID);
        $('#name0').val(response.name);
        $('#email0').val(response.email);
        $('#mobile0').val(response.mobile);
        $('#company0').val(response.company);
        $('#rera0').val(response.rera);
        $('#gst0').val(response.gst);
        $('#aadhar0').val(response.aadhar_no);
        $('#pan0').val(response.pan_no);
        }
  }); 
};    
</script>
<script>
    function checkInputs() {
      var usernameInput = document.getElementById("username0");
      var passwordInput = document.getElementById("password0");
      var submitButton = document.getElementById("submitButton");

      if (usernameInput.value && passwordInput.value) {
        submitButton.disabled = false; // Enable the button if both inputs have a value
      } else {
        submitButton.disabled = true;  // Disable the button if any input is empty
      }
    }
  </script>
  <script>
	function getvisit(){
        var usname = document.getElementById('username0').value;
        if(usname.length != ''){
            $.ajax({
			type: "POST",
			url: "getdata.php",
			data:{usname:usname},
			success:function (data)
			{
			if(data == '[]'){
			 document.getElementById('error').style.display="none";
			 document.getElementById('submitButton').disabled = false;
			 }
			 else{
			     document.getElementById('error').style.display="block";
			     document.getElementById('submitButton').disabled = true;
			    }
			}
            });
            }
            document.getElementById('error').style.display="none";
        }
	</script>
    <?php include('footer.php'); ?>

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