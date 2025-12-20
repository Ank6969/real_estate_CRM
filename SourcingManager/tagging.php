<?php
session_start();
    if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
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
    <title>Tagging Form</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
  <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/forms/selects/select2.min.css">
  
  <style>
  	.rad-input {
      position: absolute;
      left: 0;
      top: 0;
      width: 1px;
      height: 1px;
      opacity: 0;
      z-index: -1;
    }
    .rad-design {
      width: 17px;
      height: 17px;
      border-radius: 100px;
      background: linear-gradient(to right bottom, hsl(0deg 0% 100% / 66%), hsl(352deg 100% 49%));
      position: relative;
    }
    .rad-design::before {
      content: '';
      display: inline-block;
      width: inherit;
      height: inherit;
      border-radius: inherit;
      background: hsl(0, 0%, 90%);
      transform: scale(1.1);
      transition: .3s;
    }
    .rad-input:checked+.rad-design::before {
      transform: scale(0);
    }
    html body .content .content-wrapper {
        padding: 0.1rem 0 0 29px;
    }
    .rad-text {
      margin-left: 14px;
      letter-spacing: 1px;
      font-weight: 400;
      font-size: 14px;
      overflow-wrap: anywhere;
      transition: .3s;
    }
    .rad-text2 {
    margin-left: 14px;
    letter-spacing: 1px;
    font-weight: 700;
    font-size: 14px;
    transition: .3s;
    }
    .rad-label {
      display: flex;
      align-items: center;
      cursor: pointer;
      transition: .3s;
    }
    .rad-label2 {
      display: flex;
      align-items: center;
      cursor: pointer;
      transition: .3s;
      justify-content: center;
    }
    </style>
  
  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">

    <?php include('header.php'); ?>

    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row"></div>
        <div class="content-body">
            <section class="row flexbox-container">
		    
		        <div class="row match-height" style="width:100%">
				<div class="col-md-12">
					<div class="card">
						<div class="card-header">
						    <h6 class="card-subtitle line-on-side text-muted text-center font-small-3 pt-2" style="font-size: 1.5rem!important;margin:auto;font-weight:bold"><p>CUSTOMER INFORMATION FORM</p></h6>
						</div>
						<div class="card-content collapse show">
							<div class="card-body">
							
							    <div class="form-body" style="margin-bottom:30px;">
								    <div class="row">
										<div class="col-md-6">
											<div class="form-group">
												<span style="font-weight:bold;">Select Project*: </span>
												<select name="projectid" class="form-control"  id="project" required onchange="sendprojectid(value)">
                			                        <option></option>
                			                        <?php
                                                        $query="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE FIND_IN_SET($mainid3,Sourcing_Manager) and Project.status='1'";
                                                        $result=mysqli_query($con,$query);
                                                        
                                                        while($row1=mysqli_fetch_array($result))
                                                        {   
                                                        $projectid=$row1['project_id'];
                                                        $projectname=$row1['project_name'];
                                                        
                                                        echo '<option value="'.$projectid.'">'.$projectname.'</option>';
                                                        }
                                                    ?>
 							                    </select>
											</div>
										</div>	
										<div class="col-md-6">
											<div class="form-group">
												<span style="font-weight:bold;">Mobile Number* :</span>
                                                <input type="text" name="phonenumber" id="phonenumber" oninput="this.value = this.value.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');" class="form-control" maxlength="10" onkeyup="getvisit()"></span>
             				                    
											</div>
										</div>
								    </div>
								    <h5 id="error" style="color:red;font-weight:bold;display:none;text-align:center">CUSTOMER ALREADY EXIST</h5>
								</div>
							
			 				<form class="form" id="form" action="tagging_back.php" method="post" style="display:none">
			 				<div class="row">
							    <input type="hidden" name="project_id" id="project_id" >

                			<div class="col-md-6 col-sm-6 col-12 float-sm-left text-center text-sm-left">
                			    <fieldset class="form-group position-relative has-icon-left">
                			    <span style="font-weight:bold;">Date of Visit*: </span>
                			    <input type="date" class="form-control" id="date" name="date" value="<?= date('Y-m-d') ?>" required style="display:inline-block;padding:5px;width:70%">
                			    </fieldset>
							</div>
							
                            <div class="col-md-6  float-sm-left text-center text-sm-left" style="text-align: center;"><fieldset class="form-group position-relative has-icon-left">
               					<span style="font-weight:bold;">Time of Visit* :</span>
  							<select name="time" class="form-control"  id="time" required style="display:inline-block;padding:5px;width:70%">
    							<option value="9Am-12Pm">9 AM - 12 PM</option>
    							<option value="12Pm-3Pm">12 PM - 3 PM</option>
    							<option value="3Pm-6Pm">3 PM - 6 PM</option>
    							<option value="6Pm-9Pm">6 PM - 9 PM</option>
 							</select>
							 </fieldset>
							</div>
             			 </div><br>
						  <h3><span style="background:black;color:white">Customer Details : &nbsp;</span></h3><br>
								<div class="card-text"><p></p></div>
									<div class="form-body">
										<div class="row">
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput1">First Name*</label>
													<input type="text" id="fullname" class="form-control" placeholder="name" name="fullname" required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput2">Last Name*</label>
													<input type="text" id="lastname" class="form-control" placeholder="last name" name="lastname" required>
													<!--<input type="hidden" name="mainid" id="mainid">-->
													<input type="hidden" name="mainid3" value="<?php echo $mainid3 ?>">
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Mobile Number*</label>
													<input type="text" id="mobile" class="form-control" placeholder="mobile" name="mobile" minlength="10" maxlength="10" onkeypress='validate(event)' required>
												</div>
											</div>	
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput4">Email</label>
													<input type="email" id="email" class="form-control" placeholder="email" name="email">
													<div id="emailStatus"></div>
												</div>
											</div>
											
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Location</label>
													<select class="form-control" name="resaddress">
        												<option value="virar">Virar</option>
        												<option value="nallasopara">Nallasopara</option>
        												<option value="vasai">Vasai</option>
        												<option value="naigaon">Naigaon</option>
        												<option value="bhayander">Bhayander</option>
        												<option value="borivali">Borivali</option>
        												<option value="kandivali">Kandivali</option>
        												<option value="malad">Malad</option>
        												<option value="goregaon">Goregaon</option>
        												<option value="ram mandir">Ram Mandir</option>
        												<option value="jogeshwari">Jogeshwari</option>
        												<option value="andheri">Andheri</option>
        												<option value="ville parle">Ville Parle</option>
        												<option value="santacruz">Santacruz</option>
        												<option value="khar road">Khar Road</option>
        												<option value="bandra">Bandra</option>
        												<option value="mahim">Mahim</option>
        												<option value="matunga road">Matunga Road</option>
        												<option value="dadar">Dadar</option>
        												<option value="prabhadevi">Prabhadevi</option>
        												<option value="lower parel">Lower Parel</option>
        												<option value="mahalxmi">Mahalxmi</option>
        												<option value="mumbai central">Mumbai Central</option>
        												<option value="grant road">Grant Road</option>
        												<option value="charni oad">Charni Road</option>
        												<option value="marine lines">Marine Lines</option>
        												<option value="churchgate">Churchgate</option>
													</select>
												</div>
											</div>
											
											<!--<div class="col-md-6">-->
											<!--	<div class="form-group">-->
											<!--		<label for="eventInput5">Residential Address* :</label>-->
											<!--		<input type="text" class="form-control" id="resaddress" name="resaddress" placeholder="Address" required style="display:inline-block;padding:5px">-->
											<!--	</div>-->
											<!--</div>-->
											
												<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput3">Age</label>
													<select  class="form-control" name="age">
												        <option value="0">Under 25</option>
                                                        <option value="1">25-50</option>
                                                        <option value="2">50-70</option>
                                                        <option value="3">70 and Over</option>
													</select>
												</div>
											</div>
											
											<div class="col-md-6">
												<div class="form-group">
													<label for="eventInput7">PIN Code</label>
													<input type="text" placeholder="PIN Code" minlength="6" maxlength="6" onkeypress='validate(event)' class="form-control" id="respin" name="respin" style="display:inline-block;padding:7px;">
												</div>
											</div>
										</div>	
										
										
										<h3><span style="background:black;color:white">Customer Requirements :&nbsp;</span></h3><br>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput14">Budget</label><br> &nbsp;&nbsp;	
														<label class="rad-label">
													    <input type="radio" id="25-30lakh" name="budget" value="25-30 Lakh" class="rad-input"> 
													    <div class="rad-design"></div>
    													<div class="rad-text">25-30 Lakh</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="budget" id="30-35lakh" value="30-35 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">30-35 Lakh</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="budget" id="35-40lakh" value="35-40 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">35-40 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="40-45lakh" value="40-45 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">35-40 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" id="45-50lakh" name="budget" value="45-50 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">45-50 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="50-55lakh" value="50-55 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">50-55 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="55-60lakh" value="55-60 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">55-60 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id="60-65lakh" value="60-65 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">60-65 Lakh</div>
    												</label>
    												<label class="rad-label">
													<input type="radio" name="budget" id=">65lakh" value=">65 Lakh" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">>65 Lakh</div>
    												</label>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput13">Configuration</label><br> &nbsp;&nbsp;
													<label class="rad-label">
													<input type="checkbox" name="configuration[]" id="1bhk" value="1BHK" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">1 BHK</div>
    												</label>
													<label class="rad-label">
													<input type="checkbox" name="configuration[]" id="1.5bhk" value="1.5BHK" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">1.5 BHK</div>
    												</label>
													<label class="rad-label">
													<input type="checkbox" name="configuration[]" id="2bhk" value="2BHK" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">2 BHK</div>
    												</label>
													<label class="rad-label">
													<input type="checkbox" id="3bhk" name="configuration[]" value="3BHK" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">3 BHK</div>
    												</label>
												</div>
											</div>
											
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput17">Purpose Of Buying</label><br>&nbsp;&nbsp;
													<label class="rad-label">
													<input type="radio" name="buyingpurpose" id="personal" value="Personal Use" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">Personal Use</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="investment" name="buyingpurpose" value="Investment" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">Investment</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="second" name="buyingpurpose" value="Second Home" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">Second Home</div>
    												</label>
													<label class="rad-label">
													<input type="radio" id="gift" name="buyingpurpose" value="Gift" class="rad-input">
													<div class="rad-design"></div>
    													<div class="rad-text">Gift</div>
    												</label>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
													<label for="eventInput16">Construction Status</label><br> &nbsp;&nbsp;
													<label class="rad-label">
													<input type="radio" id="under" name="construction" value="Under Construction(>1yr.)" class="rad-input">
														<div class="rad-design"></div>
    													<div class="rad-text">Under Construction(>1yr.)</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="construction" id="near" value="Near Completion(<1yr.)" class="rad-input">
														<div class="rad-design"></div>
    													<div class="rad-text">Near Completion(<1yr.)</div>
    												</label>
													<label class="rad-label">
													<input type="radio" name="construction" id="ready" value="Ready Possession" class="rad-input">
														<div class="rad-design"></div>
    													<div class="rad-text">Ready Possession</div>
    												</label>
												</div>
											</div>
										</div>
										
										<h3><span style="background:black;color:white">Source Of Visit : Channel Partner&nbsp;</span></h3><br>
										
                                            <input type="hidden" name="srcid" value="<?= $srcid ?>">
                                            <input type="hidden" name="srcemail" value="<?= $cpemail ?>">
										    <div class="row">
										        
												<div class="col-md-6" id="namemobile">
											    Name : <select class="select2 form-control" name="cpid" id="cpid" onchange="getcpdetail(this.value)">
    											        <option value=""> </option>
    											        <?php 
    											        $query="select * from CP_Details where Sourcing_ID='$mainid3' and status!='0'";
    											        $result=mysqli_query($con,$query);
                               
                                                        while($row1=mysqli_fetch_array($result))
                                                            {
                                                                $CPid=$row1['id'];
                                                                $CPname=$row1['name'];
                                                                $CPcompany=$row1['company'];
                                                                
                                                                echo '<option value="'.$CPid.'">'.$CPname.' -('.$CPcompany.')</option>';
                                                            }
                                                        ?>
                                                    </select>
              								    </div>
             							 	    <div class="col-md-6" id="companyrera">
             							 	        Mobile No. : <input type="text" readonly class="form-control" id="srcphone" name="cpphone">
              								    </div>
											</div><br>
											<div class="form-actions text-center">
										        <button type="submit" class="btn btn-primary">
											        <i class="fa fa-check-square-o"></i> Save
										        </button>
									        </div>
											</div>
										</div>
									</div>
								</form>	
								</div>
							</div>
						</div>
					</div>
				</div>
		
    <script>
    function getcpdetail(id){
        $.ajax({
            type:"POST",
            url:"Getcpdetail.php",
            data:{id:id},
            success:function(data){
                var response = $.parseJSON(data);
				console.log(response);
				$('#srcid').val(response.Sourcing_ID);
				$('#srcemail').val(response.email);
				$('#srcname').val(response.name);
				$('#srcphone').val(response.mobile);
            }
        })
    };
    
    function sendprojectid(id){
        $('#project_id').val(id);
        getvisit();
    }
    
    function getvisit(){
        var project = document.getElementById('project_id').value;
        var num = document.getElementById('phonenumber').value;
        if(num.length == '5' || num.length == '10'){
            $.ajax({
			type: "POST",
			url: "getdata.php",
			data:{num:num,project:project},
			success:function (data)
			{
			if(data == '[]'){
			    document.getElementById('form').style.display="block";
			    document.getElementById("mobile").value = num;
			} else{
			    var response = $.parseJSON(data);
				console.log(response);
			    Date.prototype.addDays = function(days) {
                var date = new Date(this.valueOf());
                date.setDate(date.getDate() + days);
                return date;
                    }
                    var date = new Date(response.visit_date);
                    var updatedate = date.addDays(3);
                    var cdate = new Date();
                    if(cdate >= updatedate){
                        document.getElementById('form').style.display="block";
                        document.getElementById('error').style.display="none";
                    }else{
			        document.getElementById('form').style.display="none";
			        document.getElementById('error').style.display="block";
                    }
			    }
			}
            });
            }
            document.getElementById('form').style.display="none";
            document.getElementById('error').style.display="none";
        }
	</script>

    <script src="../app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <script src="../app-assets/js/scripts/forms/select/form-select2.min.js"></script>
    <!-- for  mobile   validation    -->
    <script>
        function validate(evt) {
          var theEvent = evt || window.event;
          // Handle paste
          if (theEvent.type === 'paste') {
              key = event.clipboardData.getData('text/plain');
          } else {
          // Handle key press
              var key = theEvent.keyCode || theEvent.which;
              key = String.fromCharCode(key);
          }
          var regex = /[0-9]|\../;
          if( !regex.test(key) ) {
            theEvent.returnValue = false;
            if(theEvent.preventDefault) theEvent.preventDefault();
          }
        }
    </script>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
	<!-- BEGIN: Vendor JS-->
	<script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/forms/select/select2.full.min.js"></script>
    <script src="../app-assets/js/scripts/forms/select/form-select2.min.js"></script>
    <!-- BEGIN: Page Vendor JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
  </body>
</html>