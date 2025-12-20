<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); }
include('../db.php');
$id=$_SESSION['username'];

    $query="SELECT * FROM `Project` where status='1' and project_id='$_GET[pid]'";
        $result=mysqli_query($con,$query)or die(mysqli_error());
        while($row=mysqli_fetch_array($result))
            {
            $project_id=$row['project_id'];
            $project_name=$row['project_name'];
            }
            
    $query1="SELECT count(id) FROM `Customer_Details` where status='1' and projectid='$_GET[pid]'";
        $result1=mysqli_query($con,$query1);
        while($row1=mysqli_fetch_array($result1))
	        {
	        $project_count=$row1['count(id)'];
	        }
	        
	$query8="SELECT * FROM `logo`";
    $result8=mysqli_query($con,$query8);
        while($row8=mysqli_fetch_array($result8))
        {
        $logoimage=$row8['image'];
    }
?>
<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title><?= $project_name?>Todays Visitors List</title>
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
                                    <div class="card-header">
                                  <!--<h4 class="card-title"><?= $project_name?>Todays Visitor List -(<?= $project_count?>)-->
                                        <h4 class="card-title"> <?= $project_name?> All Visitor List <span class="badge badge badge-info badge-pill mr-2" >
                                        <?php
                                        $query3="SELECT COUNT( id ) as namecount FROM `Customer_Details` where status='1' and projectid='$_GET[pid]' and visit_date='$currentdate'";
            							$result3=mysqli_query($con,$query3);
            							if(mysqli_affected_rows($con))
                                            {
                                            $row3=mysqli_fetch_array($result3);
                                        	echo $row3['namecount'];
                                        }?></span></h4>
                                 
                                        <!--<a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>-->
                                        <!--<div class="heading-elements">-->
                                        <!--    <ul class="list-inline mb-0">-->
                                        <!--        <i class="fa fa-user" style="color:#FC0000;font-size:20px"aria-hidden="true"></i> new &nbsp;&nbsp;-->
                                        <!--        <i class="fa fa-user" style="color:blue;font-size:20px"aria-hidden="true"></i> revisit &nbsp;&nbsp;-->
                                        <!--        <i class="fa fa-user" style="color:#28d094;font-size:20px"aria-hidden="true"></i> cpvisit &nbsp;&nbsp;-->
                                        <!--        <li><a data-action="collapse"><i class="ft-minus"></i></a></li>-->
                                        <!--        <li><a  onClick="window.location.reload();"><i class="ft-rotate-cw"></i></a></li>-->
                                        <!--        <li><a data-action="expand"><i class="ft-maximize"></i></a></li>-->
                                        <!--    </ul>-->
                                        <!--</div>-->
                                    </div>
                                    <div class="card-content collapse show">
                                        <div class="card-body card-dashboard">
                                            <p class="card-text"></p>
                                            <div class="table-responsive">
	               
						                        <?php
                                                $currentdate = date('Y-m-d');
                                                $query="SELECT * FROM `Customer_Details` where status='1' and projectid='$_GET[pid]' and visit_date='$currentdate' order by id DESC";
                                                $result=mysqli_query($con,$query)or die(mysqli_error());
                                                if(mysqli_affected_rows($con))
                                                    {
                                                    echo'<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                                    echo'<thead>';
                                                    echo'<tr>';
                                                    echo'<th>SrNo</th>';
                                                    echo'<th>Date</th>';
                                                    echo'<th>Full Name</th>';
                                                    echo'<th>New / Revisit</th>';
                                                    echo'<th>Mobile Number</th>';
                                                    echo'<th>Email</th>';
                                                    echo'<th>Residential Address</th>';
                                                    echo '<th>Show All</th>';
                                                    
                                                    echo'</tr>';
                                                    echo'</thead>';
                                                    echo'<tbody>';
                                                    $counter = 0;
                                                while($row=mysqli_fetch_array($result))
                                                    {
                                                    $id=$row['id'];
                                                    $date=$row['visit_date'];
                                                    $date1 = date('d-m-Y', strtotime($date));
                                                    $fname=$row['fname'];
                                                    $lname=$row['lname'];   
                                                    $customervisit=$row['customervisit']; 
                                                    $phone=$row['mobile'];
                                                    $email=$row['email'];
                                                    $resaddress=$row['resaddress'];
                                                    $respin=$row['respin'];
                                       
                                                    echo'<tr class="odd gradeX">';
                                                    echo'<td>'.++$counter.'</td>';
                                                    echo'<td>'.$date1.'</td>';
                                                    echo'<td><a href="customerdetails.php?id='.$id.'" onclick="abc('.$id.');xyz('.$id.')">'.$fname.' '.$lname.'</a></td>';
                                                    echo'<td>'.$customervisit.'</td>';
                                                    echo'<td>'.$phone.'</td>';
                                                    echo'<td>'.$email.'</td>';
                                                    echo'<td>'.$resaddress.' ,'.$respin.'</td>';
                                                    echo'<td><a href="#" onclick="abc('.$id.');xyz('.$id.')" data-toggle="modal" data-target="#zoomIn">Show All</a></td>';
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
                            </div>
                        </div>
                    </div>
            </div>
        </div>
    
    <!--popup form-->
            <div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true" >
				<div class="modal-dialog" role="document" style="max-width:90%!important; border-radius: 10px;">
					<div class="modal-content">
					     <button type="button" class="close" data-dismiss="modal" aria-label="Close" style="position: absolute; color:#fff; top: 10px; right: 10px; font-size: 35px; padding: 10px;">
                            <span aria-hidden="true">&times;</span>
                        </button>
					    <form class="form form-horizontal" action="updatecustomer.php?id='.$id.'" method="POST" style="padding:20px;">
                            <h2 style="color:#fff; font-weight:bold; background-color:#575859; height:50px;text-align:center; height: 36px;">Customer Information</h2><br><br>
                                <div class="row">
                                    <div class="col-lg-3 col-md-6">
                                        <div class="form-group">
				                            <h5>Visit Date</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="date" name="date" style="border-radius:10px;  color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-3 col-md-6">
                                        <div class="form-group">
				                            <h5>Visit Time</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="time" name="time"  style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <hr style="border-top: 4px solid #575859; border-radius:10px;padding:5px">
                                <!-- <div class="vl"> -->
                                <input type="hidden" name="pid" id="pid" value="<?php echo $_GET['pid'] ?>">
                                <div class="row">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>First Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="cname" name="cname" style="border-radius:10px; color:#3b4781;">
						                        	<input type="hidden" id="id" name="id">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Last Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border " id="clname" name="clname"  style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Mobile Number</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="cmobile" name="cmobile" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Email</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="cemail" name="cemail" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Address</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="address" name="address"  style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Age</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="age" name="age" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Visitor Type</h5>
					                        <div class="controls">
    					                        <select class="form-control mb-1 border" id="visitortype" name="visitor" style="border-radius: 10px; color: #3b4781;">
                                                    <option value="new">New Visit</option>
                                                    <option value="revisit">Re Visit</option>
                                                    <option value="cpvisit">CP Visit</option>
                                                    <option value="televisit">Tele Visit</option>
                                                </select>
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Configure</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="configure" name="configure" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Budget</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="budget" name="budget" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-3 col-md-12">
                                        <div class="form-group">
				                            <h5>Construct</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="construct" name="construct" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-3 col-md-12">
                                        <div class="form-group">
				                            <h5>Buying Purpose</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="buying" name="buying"  style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Visit By</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="visitby" name="visitby"  style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                <!-- </div> -->
                                </div>
                                <hr style="border-top: 4px solid #575859; border-radius:10px; padding: 5sspx">
                                <!-- <div class="vl3"> -->
                                <div class="row">
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Reception Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="recpname" name="recpname" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <!-- </div> -->
                                <hr style="border-top: 4px solid #575859; border-radius:10px; padding:5px">
                                
                            <div class="row">
                                <div class="col-lg-4 col-md-12">
                                    <div class="form-group">
                                        <h5>Closing Manager Name</h5>
                                        <div class="controls">
                                            <select class="form-control mb-1 border" id="closename" name="closename" style="border-radius: 10px; color: #3b4781;">
                                               <?php
                                                    $query = "SELECT * FROM Staff WHERE role_id='4' and status = '1'";
                                                    $result = mysqli_query($con, $query);
                                                    while ($row = mysqli_fetch_array($result)) {
                                                        $id = $row['staff_id'];
                                                        $name = $row['fullname'];
                                                        echo '<option value="' . $id . '">' . $name . '</option>';
                                                    }
                                                ?>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Interest</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="interested" name="interested" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Status</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="preference" name="preference" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-8 col-md-12">
                                        <div class="form-group">
				                            <h5>Remarks</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1 border" id="description" name="description" style="border-radius:10px; color:#3b4781;">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <!--<button type="submit" class="btn btn-primary">-->
								<!--	<i class="fa fa-check-square-o"></i> Update-->
								<!--</button>-->
                           </div>
                           <div style=" background-color:#575859; height:50px;text-align:center; height: 36px;"></div>
	                    </form>
					 </div>
			    </div>
    <style>
    h5 {
      font-weight: bold;
      color: #4c4c4c;
    }
    @media screen and (max-width: 600px) {
        .header {
            height: 70px;
        }
        .header h2 {
            font-size: 24px;
            line-height: 50px;
        }
    }
    </style>
    <?php include('footer.php'); ?>
    
 <script>
    function abc(id){
     var $id=id;
        $.ajax({
      type: "POST",
      url: "Get_Alldetail.php",
      data:{id:$id},
      success:function (data)
      {
        var response = $.parseJSON(data);
        console.log(response);
        
        $('#id').val(response.id);
        $('#date').val(response.visit_date);
        $('#time').val(response.visit_time);
        $('#cname').val(response.fname);
        $('#clname').val(response.lname);
        $('#cmobile').val(response.mobile);
        $('#cemail').val(response.email);
        $('#address').val(response.resaddress);
        $('#age').val(response.age);
        $('#visitortype').val(response.customervisit);
        $('#construct').val(response.construct);
        $('#buying').val(response.buyingpurpose);
        $('#budget').val(response.budget);
        $('#visitby').val(response.visit);
        $('#configure').val(response.configur);
        $('#recpname').val(response.fullname);
        $('#preference').val(response.preference);
        $('#description').val(response.description);
        $('#interested').val(response.interested);
        }
    });
    };
    
    function xyz(id){
     var $id=id;
        $.ajax({
      type: "POST",
      url: "Get_closedetails.php",
      data:{id:$id},
      success:function (data)
      {
        var response = $.parseJSON(data);
        console.log(response);
       $('#closename').val(response.closename);
        }
    }); 
    };
</script>

    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/buttons.bootstrap4.min.js"></script>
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