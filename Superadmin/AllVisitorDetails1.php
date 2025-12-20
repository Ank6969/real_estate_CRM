<?php
session_start();
    if(empty($_SESSION['username'])){ header("location:../index.php"); }
    include('../db.php');
    $id=$_SESSION['username'];
    $currentdate = date('Y-m-d');
?>
<!DOCTYPE html>
<html class="loading" lang="en" data-textdirection="ltr">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Todays Visitors List</title>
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
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->
    
  </head>
  <!-- BEGIN: Body-->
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
                                    <div class="card-header"><h4 class="card-title">Todays Visitor List</h4></div>
                                    <div class="card-content collapse show">
                                        <div class="card-body card-dashboard">
                                            <p class="card-text"></p>
                                            <div class="table-responsive">
                                                
						                    <?php
                                                $query="SELECT * FROM `Customer_Details` where status='1' and projectid='$_GET[pid]' order by id DESC";
                                                $result=mysqli_query($con,$query);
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
                                                    $fname=$row['fname'];
                                                    $lname=$row['lname'];   
                                                    $customervisit=$row['customervisit']; 
                                                    $phone=$row['mobile'];
                                                    $email=$row['email'];
                                                    $resaddress=$row['resaddress'];
                                                    $respin=$row['respin'];
                                                    
                                                    echo'<tr class="odd gradeX">';
                                                    echo'<td>'.++$counter.'</td>';
                                                    echo'<td>'.$date.'</td>';
                                                    echo'<td>'.$fname.' '.$lname.'</td>';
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
            <div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
				<div class="modal-dialog" role="document" style="max-width:90%!important">
					<div class="modal-content">
					    <form class="form form-horizontal" action="#" style="padding:20px">
                            <h2 style="text-align:center; background-color:#28d094; color:#fff;">Customer Information</h2>
                                <div class="row">
                                    <div class="col-lg-2 col-md-6">
                                        <div class="form-group">
				                            <h5>Visit Date</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="date">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-6">
                                        <div class="form-group">
				                            <h5>Visit Time</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="time">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>First Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="cname">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Last Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="clname">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Mobile Number</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="cmobile">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Email</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="cemail">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-6 col-md-12">
                                        <div class="form-group">
				                            <h5>Address</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="address">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Age</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="age">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Visitor Type</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="visitortype">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Configure</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="configure">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Budget</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="budget">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-3 col-md-12">
                                        <div class="form-group">
				                            <h5>Construct</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="construct">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Buying Purpose</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="buying">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Visit By</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="visitby">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Reception Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="recpname">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-4 col-md-12">
                                        <div class="form-group">
				                            <h5>Closing Manager Name</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="closename">
					                        </div>
			                            </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Interest</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="interested">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-2 col-md-12">
                                        <div class="form-group">
				                            <h5>Preference</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="preference">
					                        </div>
			                            </div>
                                    </div>
                                    <div class="col-lg-8 col-md-12">
                                        <div class="form-group">
				                            <h5>Remarks</h5>
					                        <div class="controls">
						                        <input type="text" class="form-control mb-1" id="description">
					                        </div>
			                            </div>
                                    </div>
                                </div>
	                    </form>
					 </div>
			    </div>
			</div>
		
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