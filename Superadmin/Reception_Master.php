<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
$query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
?>

<!DOCTYPE html>
<?php $sphoto = "https://evisitor.live/app-assets/images/nophoto.png"; ?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Reception Master</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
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
        <div class="content-header row"></div>
        <div class="content-body"><section class="row flexbox-container">
            
			<div class="row match-height" style="width:100%">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
							<h4 class="card-title" id="basic-layout-form-center">Add New Receptionist</h4>
							<a class="heading-elements-toggle"><i class="la la-ellipsis-v font-medium-3"></i></a>
							<div class="heading-elements">
								<ul class="list-inline mb-0">
									<li><a data-action="collapse"><i class="ft-minus"></i></a></li>
									<li><a data-action="reload"><i class="ft-rotate-cw"></i></a></li>
									<li><a data-action="expand"><i class="ft-maximize"></i></a></li>
									<li><a data-action="close"><i class="ft-x"></i></a></li>
								</ul>
							</div>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							    
								<div class="card-text"><p></p></div>
								
								<form class="form">
									<div class="form-body">
										
											<div class="media mb-2">
												<a class="mr-2" href="#">
												<img src="<?php echo $sphoto ?>" alt="users avatar" id="output" name="output" class="users-avatar-shadow rounded-circle" height="64" width="64">
												</a>
										<div class="media-body">
											<h4 class="media-heading"></h4>
											<div class="col-12 px-0 d-flex">
												<label for="image" class="btn btn-sm btn-primary mr-25" style="margin-bottom: 0rem;">Upload</label><input style="display:none" class="btn btn-sm btn-primary mr-25" type="file" name="image" id="image"  accept="image/*;capture=camera" onchange="loadFile(event)">
												<input type="hidden" name="imagename" id="imagename" value="<?php echo $sphoto ?>">
												<button type="button" class="btn btn-sm btn-secondary" data-toggle="modal" data-target="#myModal" onclick="startWebCam()"><i class="fa fa-camera"> Click New</i></button>
											</div>
										</div>
										</div>
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">Full Name</label>
													<input type="text" id="fullname" class="form-control" placeholder="name" name="fullname">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number</label>
													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile">
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="email" name="email">
												</div>
											</div>		
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">City</label>
													<input type="text" id="city" class="form-control" placeholder="city" name="city">
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Login Username</label>
													<input type="text" id="username" class="form-control" name="username" placeholder="Username">
												</div>
											</div>
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput5">Password</label>
													<input type="text" id="password" class="form-control" name="password" placeholder="Password">
												</div>
											</div>
										</div>
									</div>

									<div class="form-actions text-center">
										<button type="reset" class="btn btn-warning mr-1">
											<i class="ft-x"></i> Cancel
										</button>
										<button type="submit" class="btn btn-primary">
											<i class="fa fa-check-square-o"></i> Save
										</button>
									</div>
								</form>	

							</div>
						</div>
					</div>
				</div>
			</div>	
			
			<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1"
									 aria-hidden="true" style="background: #00000054;">
										<div class="modal-dialog" role="document">
											<div class="modal-content"><form>
												<div class="modal-header">
													<h4 class="modal-title" id="myModalLabel1">Photo</h4>
													<button type="button" class="close" data-dismiss="modal" aria-label="Close">
														<span aria-hidden="true">&times;</span>
													</button>
												</div>
												<div class="modal-body">
													<video autoplay="true" width="300" height="300"></video>
													<canvas id="c"  width="300" height="300" style="display:none;"></canvas>
												</div>
												<div class="modal-footer">
													<button type="button" class="btn grey btn-outline-secondary" data-dismiss="modal">Close</button>
													<button type="button" onclick="takeSnapshot()" class="btn btn-outline-primary">Take Photo</button></form>
												</div>
											</div>
										</div>
									</div>

                                </div>
                            </div>
                        </div>
		</div>
	  </div>
	</div>	
	<script>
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

    
//    document.getElementById("lblcon")[new1].htmlFor=pname;
//   alert(new1);
    

    //image.src = URL.createObjectURL(event.target.files[0]);

</script>

<script type="text/javascript">
		var video = document.querySelector("video");
		function startWebCam() {
			if (navigator.mediaDevices.getUserMedia) {
				navigator.mediaDevices.getUserMedia({ video: true })
			    	.then(function (stream) {
			      		video.srcObject = stream;
			    	})
			    	.catch(function (error) {
			      		console.log("Something went wrong!");
			    	});
			}
		};
		 function takeSnapshot() {
      var canvas = document.getElementById("c");
			canvas.getContext("2d").drawImage(video, 0, 0, 300, 300);
			var img = canvas.toDataURL("image/jpeg");
			document.getElementById('output').src = img;
		  document.getElementById('imagename').value = img;
			//alert(img);
		
    };
		startWebCam();
	</script>
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <!-- END: Page JS-->

  </body>
</html>