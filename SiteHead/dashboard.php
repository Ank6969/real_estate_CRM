<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    $uuid=$_SESSION['uid'];
    echo $uuid;
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    { $staff_id=$row1['staff_id']; }
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    if (isset($_POST['updateSheet'])) {
        $sheet = isset($_POST['sheet']) ? $_POST['sheet'] : '';
        $updateQuery = "UPDATE teledata SET status = CASE WHEN status = 2 THEN 1 WHEN status = 4 THEN 3 ELSE status END WHERE sheet = ? AND status IN (2, 4)";
        $updateStmt = $con->prepare($updateQuery);
        if ($updateStmt) {
            $updateStmt->bind_param('s', $sheet);
            if ($updateStmt->execute()) {
                echo "Approved";
            } else {
                echo "Error: " . $updateStmt->error;
            }
        }
        exit;
    }
    
    if (isset($_POST['declineSheet'])) {
        $sheet = isset($_POST['sheet']) ? $_POST['sheet'] : '';
        $updateQuery = "UPDATE teledata SET status = ? WHERE sheet = ? AND (status='2' or status='4')";
        $updateStmt = $con->prepare($updateQuery);
        if ($updateStmt) {
            $status = 0;
            $updateStmt->bind_param('si', $status, $sheet);
            if ($updateStmt->execute()) {
                $success = "Decilned";
                header("refresh:1; url=dashboard.php");
            } else {
                $err = "Error: " . $updateStmt->error;
            }
        }
    }
?>
<?php
$cdate = date('Y-m-d');
	
	$query6="SELECT count(booking_id) FROM `Booking` WHERE close_id='$staff_id' AND project_id='$sessionprojectid'";
    $result6=mysqli_query($con,$query6);
    while($row6=mysqli_fetch_array($result6))
    { $bookinglist=$row6['count(booking_id)']; }
    
    $query4="SELECT count(id) as cpcount FROM `teledata` where (status='2' or status='4') and cpid!='' and sourceid='' and project='$sessionprojectid'";
    $result4=mysqli_query($con,$query4);
    $row4 = mysqli_fetch_assoc($result4);
    $cpCount = $row4['cpcount'];
    
    $query5="SELECT COUNT(id) AS count FROM `teledata` where (status='2' or status='4') and sourceid!='' and project='$sessionprojectid'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $sourceCount = $row5['count'];
    
    $query5="SELECT COUNT(id) AS followcount FROM `Customer_Details` where status='1' and followdate='$cdate' and projectid='$sessionprojectid'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $followcount = $row5['followcount'];
    
    $query5="SELECT COUNT(id) AS intrecount FROM `Customer_Details` where status='1' and interested='Interested' and projectid='$sessionprojectid' and visit_date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $intrecount = $row5['intrecount'];
    
    $query5="SELECT COUNT(id) AS notintrecount FROM `Customer_Details` where status='1' and interested='Not Interested' and projectid='$sessionprojectid' and visit_date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $notintrecount = $row5['notintrecount'];
    
    $query5="SELECT COUNT(booking_id) AS bookingcount FROM `Booking` where status='1' and project_id='$sessionprojectid' and date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $bookingcount = $row5['bookingcount'];
    
    $query5="SELECT COUNT(id) AS newvisicount FROM `Customer_Details` where status='1' and customervisit='new' and projectid='$sessionprojectid' and visit_date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $newvisicount = $row5['newvisicount'];
    
    $query5="SELECT COUNT(id) AS revisicount FROM `Customer_Details` where status='1' and customervisit='revisit' and projectid='$sessionprojectid' and visit_date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $revisicount = $row5['revisicount'];
    
    $query5="SELECT COUNT(id) AS cpvisicount FROM `Customer_Details` where status='1' and visit='Channel Partner' and projectid='$sessionprojectid' and visit_date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $cpvisicount = $row5['cpvisicount'];
    
    $query5="SELECT COUNT(id) AS televisicount FROM `Customer_Details` where status='1' and visit='Telecaller' and projectid='$sessionprojectid' and visit_date='$cdate'";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $televisicount = $row5['televisicount'];
    
    $query2="SELECT count(id) FROM Customer_Details where status='1' and followdate <'$cdate' and followtake='' and projectid='$sessionprojectid' and bookingstatus='Booklater'";
    $result2=mysqli_query($con,$query2);
    while($row2=mysqli_fetch_array($result2))
    { $todayfollow=$row2['count(id)']; }
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Site Head Dashboard</title>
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
    .dt-buttons {
        padding-left:16px;
    }
    .dataTables_wrapper {
        padding:10px;
    }
    .abcd{
        color: #2b335e;
        font-weight: 700;
    }
    @media only screen and (max-width:676px){
        .mobileview{
            display:block!important;
            margin-top:10px;
        }
        .fa-user-plus ,.fa-users ,.fa-male ,.fa-list{
            display:none;
        }
        .card-body{
            padding:0.4rem;
        }
    }
    @media only screen and (min-width:676px){
        .mobileview{
            display:none!important;
        }
    }
    .table-container {
        height: 500px;
        overflow-y: auto;
    }
    .text-white {
        color: rgb(50 61 81)!important;
    }
</style>
  </head>
  <!-- END: Head-->
  <body class="vertical-layout vertical-menu 2-columns fixed-navbar" data-open="click" data-menu="vertical-menu" data-col="2-columns">
    
    <?php include('header.php'); ?>
    
    <!-- BEGIN: Content-->
    <div class="app-content content">
        <div style="text-align:center;" class="mobileview"> <img src="<?= $project_image ?>" style="width:64px; height=64px;"></div>
            <div class="content-overlay"></div>
            <div class="content-wrapper" style="padding: 1rem 1.6rem 0;">
                <div class="content-header row"></div>
                <div class="content-body">
                    
                    <div class="row">
                        <?php if($todayfollow!='0'){ ?>
                            <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                            <div class="card pull-up text-white box-shadow-0 bg-gradient-y-success">
                              <div class="card-content"><a href="Todayfollowupvisitor.php">
                                <div class="card-body" style="padding:6px; background:#fff3e8; border-radius:10px;">
                                  <div class="media d-flex">
                                    <div class="media-body text-center">
                                      <h5 class="text-white text-bold-500">Pending Follow Up </h5>
                                    </div>
                                  </div>
                                </div></a>
                              </div>
                            </div>
                          </div>
                          <?php } ?>
                        <?php if($cpCount != 0){ ?>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                            <div class="card pull-up text-white box-shadow-0" style="background-color: aliceblue;" onclick="showtable('cpexceldata')">
                                <div class="card-content">
                                    <div class="card-body" style="padding: 10px;">
                                      <div class="media d-flex">
                                        <div class="media-body text-center">
                                          <h5 class="text-white text-bold-500">CP uploaded data</h5>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php if($sourceCount != 0){ ?>
                        <div class="col-xl-6 col-lg-6 col-md-6 col-12">
                            <div class="card pull-up text-white box-shadow-0" style="background-color: aliceblue;" onclick="showtable('sourceexceldata')">
                                <div class="card-content">
                                    <div class="card-body" style="padding: 10px;">
                                      <div class="media d-flex">
                                        <div class="media-body text-center">
                                          <h5 class="text-white text-bold-500">Sourcing manager uploaded data</h5>
                                        </div>
                                      </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php } ?>
                    </div>
                    <div id="cpexceldata" style="display:none;">
                        <div class="card-content collapse show">
                            <div class="card-body card-dashboard">
                                <div class="table-responsive">
        						<?php
        							$query="SELECT a.id, a.cdate, b.name, a.sheet, c.project_name 
        							FROM teledata a inner join CP_Details b ON a.cpid=b.id inner join Project c on a.project=c.project_id WHERE (a.status='2' or a.status='4') and a.project='$sessionprojectid' group by a.sheet";
        							$result=mysqli_query($con,$query);
        							if(mysqli_affected_rows($con))
        							    {
                                        echo '<table id="demo-list" class="table table-striped table-bordered">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo'<th>Approve</th>';
                                            echo'<th>Date</th>';
                                            echo'<th>Proect Name</th>';
                                            echo'<th>Cp name</th>';
                                            echo'<th>View data</th>';
                                            
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            $counter = 0;
        									while($row=mysqli_fetch_array($result))
        									{
        									$id=$row['id'];
        									$cpname=$row['name'];
        									$project_name=$row['project_name'];
        									$cdate=$row['cdate'];
        									$sheet=$row['sheet'];
        									
                                            echo'<tr class="odd gradeX">';
                                            echo'<td><button class="btn btn-success" style="padding:5px 10px;" onclick="submitForm('.$sheet.')">Approve</button>
                                                    <button class="btn btn-danger" style="padding:5px 10px;" onclick="decline('.$sheet.')">decline</button></td>';
                                            echo'<td>'.$cdate.'</td>';
                                            echo'<td>'.$project_name.'</td>';
                                            echo'<td>'.$cpname.'</td>';
                                            echo'<td><a data-toggle="modal" data-target="#zoomIn" onclick="abc('.$sheet.')" class="text-primary">View</a></td>';
                                            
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
                    <div id="sourceexceldata" style="display:none;">
                        <div class="card-content collapse show">
                            <div class="card-body card-dashboard">
                                <div class="table-responsive">
                                
        						<?php
        							$query="SELECT a.id, a.cdate, b.fullname, a.sheet, c.project_name 
        							FROM teledata a inner join Staff b ON a.sourceid=b.staff_id inner join Project c on a.project=c.project_id WHERE (a.status='2' or a.status='4') and a.project='$sessionprojectid' group by a.sheet";
        							$result=mysqli_query($con,$query);
        							if(mysqli_affected_rows($con))
        							    {
                                        echo '<table id="demo-list" class="table table-striped table-bordered">';
                                            echo '<thead>';
                                            echo '<tr>';
                                            echo'<th>Approve</th>';
                                            echo'<th>Date</th>';
                                            echo'<th>Project Name</th>';
                                            echo'<th>Sourcing manager name</th>';
                                            echo'<th>View data</th>';
                                            
                                            echo '</tr>';
                                            echo '</thead>';
                                            echo '<tbody>';
                                            $counter = 0;
        									while($row=mysqli_fetch_array($result))
        									{
        									$id=$row['id'];
        									$cpname=$row['fullname'];
        									$project_name=$row['project_name'];
        									$cdate=$row['cdate'];
        									$sheet=$row['sheet'];
        									
                                            echo'<tr class="odd gradeX">';
                                            echo'<td><button class="btn btn-success" style="padding:5px 10px;" onclick="submitForm('.$sheet.')">Approve</button>
                                                    <button class="btn btn-danger" style="padding:5px 10px;" onclick="decline('.$sheet.')">decline</button></td>';
                                            echo'<td>'.$cdate.'</td>';
                                            echo'<td>'.$project_name.'</td>';
                                            echo'<td>'.$cpname.'</td>';
                                            echo'<td><a data-toggle="modal" data-target="#zoomIn" onclick="abc('.$sheet.')" class="text-primary">View</a></td>';
                                            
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
                    
                    <?php if($project_id!=''){  ?>
                    <div class="row">
                      <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background:#dde0e4ef">
                          <div class="card-content"  onclick="showfollowupvisitor()">
                              <!--<a href="followupvisitor.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                  <h3 class="text-white text-bold-600"><?= $followcount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">Follow Up Visitors</h5>
                                  
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background: #f3f3e9">
                          <div class="card-content" onclick="showintrested()">
                              <!--<a href="interestedcustomer.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                <h3 class="text-white text-bold-600"><?= $intrecount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">Interested Visitors</h5>
                                  
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div> 
                     <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background:  #fff3e8">
                          <div class="card-content" onclick="shownotintrested()">
                              <!--<a href="notinterestedcustomer.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                  <h3 class="text-white text-bold-600"><?= $notintrecount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">Not Interested</h5>
                                 
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                      <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background:#e0e8fd"> 
                          <div class="card-content" onclick="showbookinglist()">
                              <!--<a href="BookingList.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                 <h3 class="text-white text-bold-600"><?= $bookingcount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">Booking List</h5>
                                 
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                      
                      <!---------------------------------------new ----------------------------------->
                      
                        <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background:#dde0e4ef">
                          <div class="card-content" onclick="shownewvisitor()">
                              <!--<a href="BookingList.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                <h3 class="text-white text-bold-600"><?= $newvisicount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">New Visitors</h5>
                                  
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                         <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background: #f3f3e9">
                          <div class="card-content" onclick="showrevisitor()">
                              <!--<a href="BookingList.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                   <h3 class="text-white text-bold-600"><?= $revisicount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">Re-Visitors</h5>
                                
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                       <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background:  #fff3e8">
                          <div class="card-content" onclick="showcpvisitor()">
                              <!--<a href="BookingList.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                 <h3 class="text-white text-bold-600"><?= $cpvisicount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">CP-Visitors</h5>
                                  
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                        <div class="col-xl-3 col-lg-6 col-md-6 col-6">
                        <div class="card pull-up text-white box-shadow-0" style="background:#e0e8fd">
                          <div class="card-content" onclick="showtelevisitor()">
                              <!--<a href="BookingList.php">-->
                            <div class="card-body">
                              <div class="media d-flex">
                                <div class="align-self-center">
                                   <h3 class="text-white text-bold-600"><?= $televisicount ?></h3>
                                </div>
                                <div class="media-body text-right">
                                  <h5 class="text-white text-bold-500">Telecaller Visitors</h5>
                                
                                </div>
                              </div>
                            </div>
                            <!--</a>-->
                          </div>
                        </div>
                      </div>
                      
                        <div id="createhidden" style="display:none"></div>
                        <div id="telecreatehidden" style="display:none"></div>
            <div class="col-lg-12 col-xl-12" id="followup" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading32" class="card-header bg-gradient-y-success danger" data-toggle="collapse" href="#accordion32" aria-expanded="false" aria-controls="accordion32" style="background:#dde0e4ef">
						<div class="card-title lead white collapsed"><span style="color:black;">Follow-Up Visitors List</span></div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="followupvisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion32" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading32" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                            <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and followdate='$cdate' and projectid='$sessionprojectid' order by id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Followup Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$followdate.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
		
		      <div class="col-lg-12 col-xl-12" id="interested" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading33" class="card-header bg-info info" data-toggle="collapse" href="#accordion33" aria-expanded="false" aria-controls="accordion33" style="background-color: #f3f3e9 !important;">
						<div class="card-title lead white collapsed"  style="color: black !important;">Interested Visitors List</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="intrestedvisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion33" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading33" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                    <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and interested='Interested' and projectid='$sessionprojectid' and visit_date='$cdate' order by id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
		
			<div class="col-lg-12 col-xl-12" id="notintrested" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading34" class="card-header" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33" style="background-color:  #fff3e8">
						<div class="card-title lead white collapsed" style="color:black !important;">Not Interested List</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="notintrestedvisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                  <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and interested='Not Interested' and projectid='$sessionprojectid' and visit_date='$cdate' order by id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
			<div class="col-lg-12 col-xl-12" id="bookinglist" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading34" class="card-header" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33" style="background:#e0e8fd">
						<div class="card-title lead white collapsed" style="color:black !important">Booking List</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="bookinglist.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Booking` where status='1' and project_id='$sessionprojectid' and date='$cdate' order by booking_id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                    echo'<thead>';
                                    echo'<tr>';
                                    echo'<th>Date</th>';
                                    echo'<th>Name</th>';
                                    echo'<th>Mobile</th>';
                                    echo'<th>Flat No</th>';
                                    echo'<th>Wing</th>';
                                    echo'<th>Flat Type</th>';
                                    echo'<th>Visit</th>';
								    
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									$id=$row['booking_id'];
									$date=$row['date'];
									$fname=$row['fname1'];
									$lname=$row['lname1'];	
									$phone=$row['mobile1'];
									$wing=$row['wing'];
									$flat_no=$row['flat_no'];
									$flat_type=$row['flat_type'];
									$visit_by=$row['visit_by'];
									
                                    echo'<tr class="odd gradeX">';
                                       
                                    echo'<td>'.$date.'</td>';
                                    echo'<td>'.$fname.' '.$lname.'</td>';
                                    echo'<td>'.$phone.'</td>';
                                    echo'<td>'.$flat_no.'</td>';
                                    echo'<td>'.$wing.'</td>';
                                    echo'<td>'.$flat_type.'</td>';
                                    echo'<td>'.$visit_by.'</td>';
										
                                    echo'</tr>';
									}
                                    echo'</tbody>';
                                echo'</table>';
							}
							// mysqli_close($con);
							?>
                                    
                                </div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
			<div class="col-lg-12 col-xl-12" id="newvisitor" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading34" class="card-header" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33" style="background:#dde0e4ef">
						<div class="card-title lead white collapsed" style="color:black!important;">New Visitors</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="newvisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                   <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and customervisit='new' and projectid='$sessionprojectid' and visit_date='$cdate' order by id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
			<div class="col-lg-12 col-xl-12" id="revisitor" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading34" class="card-header" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33" style="background: #f3f3e9;">
						<div class="card-title lead white collapsed" style="color:black!important">Re-Visitors List</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="revisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                     <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and customervisit='revisit' and projectid='$sessionprojectid' and visit_date='$cdate' order by id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
			<div class="col-lg-12 col-xl-12" id="cpvisitor" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading34" class="card-header" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33" style="background:#fff3e8">
						<div class="card-title lead white collapsed" style="color:black!important;">CP-Visitors List</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="cpvisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and visit='Channel Partner' and projectid='$sessionprojectid' and visit_date='$cdate' order by id desc";
							    $result=mysqli_query($con,$query);
							
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
			<div class="col-lg-12 col-xl-12" id="televisit" style="display:none;">
			<div id="accordionWrap3" role="tablist" aria-multiselectable="true">
				<div class="card accordion collapse-icon accordion-icon-rotate">
					<a id="heading34" class="card-header" data-toggle="collapse" href="#accordion34" aria-expanded="false" aria-controls="accordion33" style="background:#e0e8fd">
						<div class="card-title lead white collapsed" style="color:black!important;">Telecaller Visitors List</div>
                    </a>
                    <div class="white" style="text-align-last:end;margin-top:-53px!important;">
                        <a href="telecallervisitor.php">
                            <button class="btn btn-success" style="z-index:10; position:relative; margin-right:13px; color:#fff">See all</button>
                        </a>
                    </div>
					<div id="accordion34" role="tabpanel" data-parent="#accordionWrap3" aria-labelledby="heading34" class="card-collapse collapse show" aria-expanded="false">
						<div class="card-content">
							<div class="card-body card-dashboard" style="padding-top:0px;">
								<div class="table-responsive mt-1">
                                <?php
						        $cdate = date('Y-m-d');
							    $query="SELECT * FROM `Customer_Details` where status='1' and visit='Telecaller' and projectid='$sessionprojectid' and visit_date='$cdate' order by id desc";
							    $result=mysqli_query($con,$query);
						        if(mysqli_affected_rows($con))
							        {
                                    echo '<table class="table table-xs table-bordered dataex-html5-background">';
                                        echo'<thead>';
                                        echo'<tr>';
                                        echo'<th>Date</th>';
                                        echo'<th>Name</th>';
                                        echo'<th>Mobile</th>';
                                        echo'<th>Location</th>';
                                        echo'<th>Configur</th>';
                                        echo'<th>Budget</th>';
                                        echo'<th>Visit</th>';
								        
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['id'];
									   	$date=$row['visit_date'];
									   	$fname=$row['fname'];
									   	$lname=$row['lname'];	
										$phone=$row['mobile'];
										$email=$row['email'];
										$followdate=$row['followdate'];
										$resaddress=$row['resaddress'];
										$configur=$row['configur'];
										$budget=$row['budget'];
										$visit=$row['visit'];
									
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$visit.'</td>';
											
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
                    
                <?php } ?>
                
            </div>
        </div>
    </div>
    
    
    <script>
    function showfollowupvisitor() {
        document.getElementById('followup').style.display = 'block';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'none';
    }
    function showintrested() {
       document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'block';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'none';
    }
    function shownotintrested() {
        document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'block';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'none';
    }
    function showbookinglist() {
        document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'block';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'none';
    }
    function shownewvisitor() {
        document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'block';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'none';
    }
    function showrevisitor() {
        document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'block';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'none';
    }
      function showcpvisitor() {
        document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'block';
        document.getElementById('televisit').style.display = 'none';
    }
     function showtelevisitor() {
        document.getElementById('followup').style.display = 'none';
        document.getElementById('interested').style.display = 'none';
        document.getElementById('notintrested').style.display = 'none';
        document.getElementById('bookinglist').style.display = 'none';
        document.getElementById('newvisitor').style.display = 'none';
        document.getElementById('revisitor').style.display = 'none';
        document.getElementById('cpvisitor').style.display = 'none';
        document.getElementById('televisit').style.display = 'block';
    }
</script>
    <?php include('footer.php'); ?>
    
    <div class="modal animated zoomIn text-left" id="zoomIn" tabindex="-1" role="dialog" aria-labelledby="myModalLabel69" aria-hidden="true">
		<div class="modal-dialog" role="document" style="max-width:50%">
			<div class="modal-content">
			    <div class="modal-header">
					<h4 class="modal-title" id="myModalLabel69">Excel Data</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="table-container">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Sr No.</th>
                                    <th>Name</th>
                                    <th>Number</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody id="prosersec"></tbody>
                        </table>
                    </div>
				</div>
			</div>
		</div>
    </div>
    
    <!--<div class="modal" id="approveModal" tabindex="-1" role="dialog" aria-labelledby="approveModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="approveModalLabel">Approve Sheet</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form id="approveForm">
                        <div class="form-group">
                            <label for="teleid">Select Telecaller:</label>
                            <select class="form-control" id="teleid" name="teleid">
                                <option value=" ">All</option>-->
                                <?php
                                //     $query4="SELECT * FROM `Staff` where status='1' AND role_id='8'";
                                //     $result4=mysqli_query($con,$query4);
                                //     while($row4=mysqli_fetch_array($result4))
                            	   // {
                            	   // $staff_id=$row4['staff_id'];
                            	   // $fullname=$row4['fullname'];
                            	            
                            	   // echo '<option value="'.$staff_id.'">'.$fullname.'</option>'; 
                            	   // }
                            	?>
                           <!-- </select>
                        </div>
                        <input type="hidden" id="sheet" name="sheet" value="">
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" onclick="submitForm()">Submit</button>
                </div>
            </div>
        </div>
    </div>-->
    
    <script>
        function abc(id2) {
            $.ajax({
                type: "POST",
                url: "../Superadmin/fetchexceldata.php",
                data: { id2: id2 },
                success: function(data) {
                    var responses = $.parseJSON(data);
                    console.log(responses);
                    // Clear previous rows
                    $('#prosersec').html('');
                    if (responses.length > 0) {
                        // Loop through each row
                        $.each(responses, function(index, response) {
                            // Create HTML markup for each row
                            var html = '<tr>';
                            html += '<td>' + (index + 1) + '</td>';
                            html += '<td>' + response.name + '</td>';
                            html += '<td>' + response.number + '</td>';
                            html += '<td>' + response.email + '</td>';
                            html += '</tr>';
                            $('#prosersec').append(html);
                        });
                    }
                }
            });
        }
    </script>
    <script>
        // function change(sheet) {
        //     document.getElementById('sheet').value = sheet;
        //     $('#approveModal').modal('show');
        // }
        function submitForm(sheet) {
            if (confirm("Are you sure you want to approve this sheet?")) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "dashboard.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = xhr.responseText;
                        if (response.trim() === "Approved") { // Adjust to match PHP response
                            alert("Sheet Approved");
                            location.reload(); // Refresh the page
                        } else {
                            alert("Error: " + response);
                        }
                    }
                };
                xhr.send("updateSheet=1&sheet=" + encodeURIComponent(sheet)); // Properly encode the data
            }
        }
        
        function decline(sheet) {
            if (confirm("Are you sure you want to decline this sheet?")) {
                var xhr = new XMLHttpRequest();
                xhr.open("POST", "dashboard.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        var response = xhr.responseText;
                        if (response.indexOf("Approved") !== -1) {
                            alert("Sheet Decline");
                            location.reload(); // Refresh the page
                        } else {
                            alert("Error: " + response);
                        }
                    }
                };
                xhr.send("declineSheet=1&sheet=" + sheet);
            }
        }
    </script>
    <script>
    function showtable(tableId) {
        var table = document.getElementById(tableId);
        if (table.style.display === 'none' || table.style.display === '') {
            table.style.display = 'block';
        } else {
            table.style.display = 'none';
        }
    }
    </script>
    <?php
        if ($_GET['id'] == "1") {
            echo '<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
              <script>
                  function login() {
                      const now = new Date();
                      const hours = now.getHours();
                      console.log("Current hour:", hours); // Debugging statement
                      let message = "";
                      if (hours >= 0 && hours < 12) {
                          message = "Good Morning!";
                      } else if (hours >= 12 && hours < 16) {
                          message = "Good Afternoon!";
                      } else {
                          message = "Good Evening!";
                      }
                      Swal.fire({
                          title: message,
                          text: "Welcome to the Dashboard!",
                          confirmButtonText: "Proceed",
                          timer: 2000,
                          timerProgressBar: true,
                      })
                  }
                  // Call login function when window loads
                  window.onload = function() {
                      login();
                  };
              </script>';
        }
    ?>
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