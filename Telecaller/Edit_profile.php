<?php
error_reporting(0);

session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

 $id=$_SESSION['username'];
 $staff_id=$_SESSION['staff_id']
?>
<?php
$query="SELECT * FROM `Telecaller` WHERE username='$id'";
                    $result=mysqli_query($con,$query);
                      
                        while($row1=mysqli_fetch_array($result))
                            {
                            $teleid=$row1['tele_id'];
                            $fullname=$row1['name'];
                            $image=$row1['image'];
                            $mobile=$row1['mobile'];
                            $email=$row1['email'];
                            $company=$row1['company'];
                            $rera=$row1['rera'];
                            $gst=$row1['gst'];
                            $aadharno=$row1['aadhar_no'];
                            $password=$row1['password'];
                            $panno=$row1['pan_no'];
                              
                          }
                           if($image == ''){
                              $image = '../uploads/nophoto.png';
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
    <title>My Profile</title>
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

        <section id="horizontal-form-layouts">
	<div class="row">
	    <div class="col-md-12">
	        <div class="card">
	            
	            <div class="card-content collpase show">
	                <div class="card-body">
						<div class="card-text">
							
						</div>
                        <!-- action="resetpassword.php" -->
						<form method="POST" action="Edit_profileDB.php" enctype="multipart/form-data">
	                    <!--<form class="form form-horizontal" form action="resetpassword.php" enctype="multipart/form-data" method="POST">-->
	                    <div class="form-body">
	                    		<h4 class="form-section"><i class="ft-user"></i>Your Profile</h4>
	                    			<div class="row">
										    <div class="col-md-6">
												<div class="form-group row">
												     <label class="col-md-3 label-control" for="profile logo">Profile Picture<span class="xyz"></span></label>
												<div class="col-md-2">
												<img src="<?php echo $image ?>" alt="users avatar" id="logoimage" name="output" class="users-avatar-shadow rounded-circle" height="80" width="80">
												</div>
												<div class="col-md-4 ">
												    <label for="image" class="btn btn-sm btn-primary mr-25" style="margin-bottom: 0rem;">Upload</label>
												    <input style="display:none" class="btn btn-sm btn-primary mr-25" value="<?php echo $image ?>" type="file" name="image" id="image"  accept="image/*;capture=camera" onchange="Showlogoimage(event)">
												</div>
												 </div>
											</div>
										    </div>

                        <div class="form-group row ">
                          <label class="col-md-2 label-control" for="name">Your Name
                          </label>
                          <div class="col-md-4">
                             <input type="text" class="form-control" placeholder="Your Name" name="fullname" id="fullname" value="<?php echo $fullname ?>" required>
                          </div>
                          <label class="col-md-2 label-control" for="email">E-mail</label>
                            
                             <!-- <span class="tooltiptext">Tooltip text</span> -->
                            <div class="col-md-4">
                              <input type="email" id="email" class="form-control" placeholder="User Email" name="email" value="<?php echo $email ?>" required readonly>
                                </div>
                            </div>
                        </div>   

                            <div class="form-group row" >
                             <label class="col-md-2 label-control" for="mobilenumber">Mobile No.
                            </label>
                              <div class="col-md-4">
                                
                                <input type="text" id="mobile" maxlength="10" pattern=".{10,10}" class="form-control"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  placeholder="Mobile Number" name="mobile" value="<?php echo $mobile ?>" required>
                              </div>
                             <label class="col-md-2 label-control" for="Contact Number">Designation
                              
                              </label>
                              <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="Designation" name="company"  value="<?php echo $company ?>" />
                              </div> 
                            </div>
                            <div class="form-group row" >
                             <label class="col-md-2 label-control" for="mobilenumber">GST No.
                            </label>
                              <div class="col-md-4">
                                
                                <input type="text" id="gst" maxlength="15" pattern=".{15,15}" class="form-control"   placeholder="GST Number" name="gst" value="<?php echo $gst ?>" style="text-transform: uppercase;">
                              </div>
                             <label class="col-md-2 label-control" for="Contact Number">Rera No.
                              
                              </label>
                              <div class="col-md-4">
                                <input type="text" class="form-control" placeholder="Designation" name="rera"  value="<?php echo $rera ?>" />
                              </div> 
                            </div>
                            <div class="form-group row" >
                             <label class="col-md-2 label-control" for="mobilenumber">Aadhar No.
                            </label>
                              <div class="col-md-4">
                                
                                <input type="text" id="aadhar" maxlength="12" pattern=".{12,12}" class="form-control"  oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');"  placeholder="Aadhar Number" name="aadhar" value="<?php echo $aadharno ?>" required>
                              </div>
                             <label class="col-md-2 label-control" for="Contact Number">Pan No
                              
                              </label>
                              <div class="col-md-4">
                                <input type="text" class="form-control" maxlength="10" pattern=".{10,10}" placeholder="Pan No" name="pan"  value="<?php echo $panno ?>" style="text-transform: uppercase;" required/>
                              </div> 
                            </div>

                             <div class="form-group row" >
                              <label class="col-md-2 label-control" for="state">User Name
                              </label>
                              <div class="col-md-4">
                               <input type="text" class="form-control" placeholder="username" name="username" value="<?php echo $id ?>" readonly>
                              </div>
                              <label class="col-md-2 label-control" for="password">New Password
                              
                              </label>
                              <div class="col-md-4">
                               	<input type="password" class="form-control" placeholder="Password" name="password" id="password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                              <i class="fa fa-eye-slash" id="faicon" onclick="myFunction()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
                              </div>
                            </div>
                            <div class="form-group row" >
                             
                              <label class="col-md-2 label-control" for="password">Confirm New Password
                              
                              </label>
                              <div class="col-md-4">
                               	<input type="password" class="form-control" placeholder="Password" id="confirm_password" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Must contain at least one number and one uppercase and lowercase letter, and at least 8 or more characters">
                               	  <i class="fa fa-eye-slash" id="faicon1" onclick="myFunction1()" style="position:sticky;float:right; margin-top:-28px; margin-right:15px; cursor:pointer"></i>
                               	  <span id='message'></span>
                              </div>
                            </div>
                           
							
	                        <div class="form-actions">

                            <!-- onclick="matchPassword()" -->
	                            <button type="submit" name="submit"	id="submit" style="float:right" class="btn btn-primary" >
	                                <i class="fa fa-check-square-o"></i> Update Profile
	                            </button>
	                        </div>
	                    </form>  
	                </div>
</div>
	        </div>
	    </div>
	</div>

	
</section>



  

						

        </div>
      </div>
    </div>
    <!-- END: Content-->

<script>
	var Showlogoimage = function(event) {
    var output = document.getElementById('logoimage');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() {
      URL.revokeObjectURL(output.src)
      output.style.display = "block"// free memory
    }
  };
	
	
var loadFile = function(event) {

        var image = document.getElementById('output');
    image.src = URL.createObjectURL(event.target.files[0]);

  var files = document.getElementById('image').files;
  if (files.length > 0) {
    getBase64(files[0]);
  }

};
function getBase64(file) {
   var reader = new FileReader();
   reader.readAsDataURL(file);
   reader.onload = function () {
     console.log(reader.result);
     document.getElementById('imagename').value = reader.result;
   };
   reader.onerror = function (error) {
     console.log('Error: ', error);
   };
}

</script>

    <!-- Buynow Button-->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
    

      function myFunction() {
  var x = document.getElementById("password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
  $('#faicon').toggleClass('fa-eye fa-eye-slash');
}

function myFunction1() {
  var x = document.getElementById("confirm_password");
  if (x.type === "password") {
    x.type = "text";
  } else {
    x.type = "password";
  }
  $('#faicon1').toggleClass('fa-eye fa-eye-slash');
}
  
    
    var Showlogoimage = function(event) {
    var output = document.getElementById('logoimage');
    output.src = URL.createObjectURL(event.target.files[0]);
    output.onload = function() {
      URL.revokeObjectURL(output.src)
      output.style.display = "block"// free memory
    }
  };
    $('#password, #confirm_password').on('keyup', function () {
  if ($('#password').val() == $('#confirm_password').val()) {
    $('#message').html('Matching').css('color', 'green');
    document.getElementById("submit").disabled = false;

  } else {
    $('#message').html('Not Matching').css('color', 'red');
    document.getElementById("submit").disabled = true;
  }
});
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
        
        function abc(id){
         var r=confirm("Are you sure you want to Update ?");
if (r==true)
  {
            $.ajax({
            type: "POST",
            url: "Updatevisitor.php",
            data:{id:id},
                    })
            .done(function(data){
alert("Details Updated....");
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