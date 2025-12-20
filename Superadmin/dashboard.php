<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }

    include("../db.php");
    $id=$_SESSION['username'];
    date_default_timezone_set("Asia/Calcutta");
    $currentdate = date('Y-m-d');
    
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
        
        $updateQuery = "UPDATE teledata SET status = ? WHERE sheet = ? AND (status='2' OR status='4')";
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
    $query="SELECT count(staff_id) FROM `Staff` where status!='0' and role_id!='1' order by staff_id desc";
    $result=mysqli_query($con,$query);
    while($row=mysqli_fetch_array($result))
    	{ $allstaff=$row['count(staff_id)']; }
    	$query1="SELECT count(id) FROM `CP_Details` where status='1' order by id desc";
    $result1=mysqli_query($con,$query1);
    while($row1=mysqli_fetch_array($result1))
    	{ $allcp=$row1['count(id)']; }
    	$query2="SELECT count(project_id) FROM `Project` where status='1' order by project_id desc";
    $result2=mysqli_query($con,$query2);
    while($row2=mysqli_fetch_array($result2))
    	{ $allproject=$row2['count(project_id)']; }
    $query3="SELECT count(assign_project_id) FROM `Assign_Project` where status='1' order by assign_project_id desc";
    $result3=mysqli_query($con,$query3);
    while($row3=mysqli_fetch_array($result3))
    	{ $allassignproject=$row3['count(assign_project_id)']; }
    	
    $query4="SELECT count(id) as cpcount FROM `teledata` where (status='2' or status='4') and cpid!='' and sourceid=''";
    $result4=mysqli_query($con,$query4);
    $row4 = mysqli_fetch_assoc($result4);
    $cpCount = $row4['cpcount'];
    
    $query5="SELECT COUNT(id) AS count FROM `teledata` where (status='2' or status='4') and sourceid!=''";
    $result5=mysqli_query($con,$query5);
    $row5 = mysqli_fetch_assoc($result5);
    $sourceCount = $row5['count'];
    
    $query2="SELECT count(id) FROM Customer_Details where status='1' and followdate <'$currentdate' and followtake='' and bookingstatus='Booklater'";
    $result2=mysqli_query($con,$query2);
    while($row2=mysqli_fetch_array($result2))
    	{ $todayfollow=$row2['count(id)']; }
?>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Super Admin Dashboard</title>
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
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- END: Custom CSS-->
    <style>
        html body a {
            color: #ffffff;
        }
        .main-menu.menu-dark .navigation>li ul li>a {
            padding: 2px 18px 12px 54px!important;
        }
        .table-container {
            height: 500px;
            overflow-y: auto;
        }
        .text-white{
            color:black !important;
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
                    <div class="card pull-up text-white box-shadow-0" style="background:#e0e8fd;" onclick="showtable('cpexceldata')">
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
                    <div class="card pull-up text-white box-shadow-0" style="background:#e0e8fd;" onclick="showtable('sourceexceldata')">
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
							FROM teledata a inner join CP_Details b ON a.cpid=b.id inner join Project c on a.project=c.project_id WHERE (a.status='2' or a.status='4') group by a.sheet";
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
							$query1="SELECT a.id, a.cdate, b.fullname, a.sheet, c.project_name 
							FROM teledata a inner join Staff b ON a.sourceid=b.staff_id inner join Project c on a.project=c.project_id WHERE (a.status='2' or a.status='4') group by a.sheet";
							$result1=mysqli_query($con,$query1);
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
									while($row1=mysqli_fetch_array($result1))
									{
									$id=$row1['id'];
									$cpname=$row1['fullname'];
									$project_name=$row1['project_name'];
									$cdate=$row1['cdate'];
									$sheet=$row1['sheet'];
									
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
    <div class="row">  
     <div class="col-xl-3 col-lg-6 col-md-6 col-12">
        <div class="card pull-up text-white box-shadow-0" style="background:#dde0e4ef">
        <div class="card-content">
        <a href="recereport.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Receptions</h5>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
     <div class="card pull-up text-white box-shadow-0" style="background:#fff3e8">
      <div class="card-content">
        <a href="closereport.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Closing Manager</h5>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
     <div class="card pull-up text-white box-shadow-0" style="background:#f3f3e9">
      <div class="card-content">
        <a href="cpreport.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
                <!--<i class="fa-solid fa-user-tie"></i>-->
                <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Channel Partner</h5>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  <div class="col-xl-3 col-lg-6 col-md-6 col-12">
     <div class="card pull-up text-white box-shadow-0" style="background:#e0e8fd">
      <div class="card-content">
        <a href="telereport.php">
        <div class="card-body">
          <div class="media d-flex">
            <div class="align-self-center">
              <h3 class="text-white text-bold-600" id="Tvisitcount"></h3>
            </div>
            <div class="media-body text-right">
              <h5 class="text-white text-bold-500">Telecaller</h5>
            </div>
          </div>
        </div></a>
      </div>
    </div>
  </div>
  <!--<div class="col-xl-3 col-lg-6 col-md-6 col-12">-->
  <!--   <div class="card pull-up text-white box-shadow-0 bg-gradient-y-warning">-->
  <!--    <div class="card-content"><a href="AllClientList.php">-->
  <!--      <div class="card-body">-->
  <!--        <div class="media d-flex">-->
  <!--          <div class="align-self-center">-->
  <!--            <i class="fa fa-users font-large-2 text-white"></i>-->
  <!--          </div>-->
  <!--          <div class="media-body text-right">-->
  <!--            <h5 class="text-white text-bold-500">All Clients</h5>-->
  <!--            <h3 class="text-white text-bold-600" id="Tvisitcount"><?php echo $allcp ?></h3>-->
  <!--          </div>-->
  <!--        </div>-->
  <!--      </div></a>-->
  <!--    </div>-->
  <!--  </div>-->
  <!--</div>-->
  <?php 
    $query6="SELECT * FROM `Project` where status='1' order by project_id desc";
    $result6=mysqli_query($con,$query6);
    while($row6=mysqli_fetch_array($result6))
    	{
	    $pid=$row6['project_id'];
	    $pname=$row6['project_name'];
	    $pcolor=$row6['default_color'];
	    if($pcolor==''){
	        $pcolor = '#0c84d1';
	    }
    $newquery2 = "select count(*) id,customervisit from Customer_Details where status='1' and projectid='$pid' group by customervisit";
    $newresult2=mysqli_query($con,$newquery2);
    $usedcode2 = mysqli_num_rows($newresult2);
    if(mysqli_affected_rows($con))
    {
    ${'visitedcount' . $pid} = array();
    ${'visitedtype' . $pid} = array();
    //echo $todays;
    while ($newrow2=mysqli_fetch_array($newresult2)) {
        ${'visitedcount' . $pid}[] = $newrow2['id'];
        ${'visitedtype' . $pid}[] = '"'.$newrow2['customervisit'].'"';
        //print_r(${'visitedcount' . $pid});
    }
    }else{
     ${'visitedcount' . $pid}[]='0';
     ${'visitedcount' . $pid}[]='0';${'visitedcount' . $pid}[]='0';
     ${'visitedtype' . $pid}[]= '"new"';${'visitedtype' . $pid}[]= '"revisit"';${'visitedtype' . $pid}[]= '"cpvisit"';
    }

    $newquery3 = "select  count(*) id ,customervisit from Customer_Details where status='1' and visit_date='$currentdate' and projectid='$pid' group by customervisit";
    $newresult3=mysqli_query($con,$newquery3);
    $usedcode3 = mysqli_num_rows($newresult3);
    if(mysqli_affected_rows($con))
    {
        ${'todays' . $pid} = array();
        ${'todaystype' . $pid} = array();
        // echo ${'todaystype' . $pid};
    while ($newrow3=mysqli_fetch_array($newresult3)) {
        ${'todays' . $pid}[] = $newrow3['id'];
        ${'todaystype' . $pid}[] = '"'.$newrow3['customervisit'].'"';
        }
    }else{
        ${'todays' . $pid}[]='0';${'todays' . $pid}[]='0';${'todays' . $pid}[]='0';
        ${'todaystype' . $pid}[]= '"new"';${'todaystype' . $pid}[]= '"revisit"';${'todaystype' . $pid}[]= '"cpvisit"';
    }
  ?>
    <?php 
   	    $query4="SELECT count(id) FROM `Customer_Details` where  status='1' and projectid='$pid' and visit_date='$currentdate' order by id DESC";
        $result4=mysqli_query($con,$query4);
        while($row4=mysqli_fetch_array($result4))
	        { $alltodayvisitor=$row4['count(id)']; }
	        $query5="SELECT count(id) FROM `Customer_Details` where status='1' and projectid='$pid' order by id DESC";
        $result5=mysqli_query($con,$query5);
        while($row5=mysqli_fetch_array($result5))
	        { $allvisitor=$row5['count(id)']; }
    ?>
    <div class="col-xl-12 col-lg-12 col-12">
        <div class="card default-collapse collapse-icon accordion-icon-rotate">
			<a id="headingCollapse31" class="card-header collapsed" data-toggle="collapse" href="#collapse<?= $pid ?>" aria-expanded="false" aria-controls="collapse<?= $pid ?>" style="border-radius:8px!important;background-color: <?= $pcolor ?>!important;">
				<div class="card-title lead black"><?= $pname ?></div>
            </a>
			<div id="collapse<?= $pid ?>" role="tabpanel" aria-labelledby="headingCollapse<?= $pid ?>" class="card-collapse collapse" aria-expanded="true" style="">
				<div class="card-content">
					<div class="card-body">
                        <div class="row">
                            
    					    <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="card"  style="box-shadow: 0 2px 18px 1px rgb(49 53 72 / 10%)!important;">
                                    <div class="card-header">
                                        <h4 class="card-title">Todays Visited -(<?= $alltodayvisitor ?>)</h4>
                                    </div>
                                    <div class="card-content collapse show">
                                        <a href="Todaysvisitor.php?pid=<?php echo $pid ?>">
                                        <div class="card-body">
                                            <canvas id="yourChart_<?= $pid ?>" style="width:100%;max-width:600px"></canvas>
                                        </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
    					    <div class="col-xl-6 col-lg-12 col-md-12">
                                <div class="card"  style="box-shadow: 0 2px 18px 1px rgb(49 53 72 / 10%)!important;">
                                    <div class="card-header">
                                        <h4 class="card-title">Total Visited -(<?= $allvisitor ?>)</h4>
                                    </div>
                                    <div class="card-content collapse show">
                                        <a href="AllVisitorDetails.php?pid=<?php echo $pid ?>">
                                        <div class="card-body">
                                            <canvas id="myChart_<?= $pid ?>" style="width:100%;max-width:600px"></canvas>
                                        </div>
                                         </a>
                                    </div>
                                </div>
                            </div>
                           
                        </div>
					</div>
				</div>
			</div>	
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.js"></script>
    <script>
        var xValues = [<?php echo implode(',', array_slice(${'visitedtype' . $pid}, 0, 3)); ?>];
        var yValues = [<?php echo implode(',', array_slice(${'visitedcount' . $pid}, 0, 3)); ?>];
        var zValues = [<?php echo implode(',', array_slice(${'todays' . $pid}, 0, 3)); ?>];
        var tdytype = [<?php echo implode(',', array_slice(${'todaystype' . $pid}, 0, 3)); ?>];
        var barColors = [
          "#b91d47",
          "#00aba9",
          "#2b5797",
          "#e8c3b9",
          "#1e7145"
        ];
        
        new Chart("myChart_<?= $pid ?>", {
          type: "doughnut",
          data: {
            labels: xValues,
            datasets: [{
              backgroundColor: barColors,
              data: yValues
            }]
          },
          options: {
            title: {
              display: false,
              text: "All"
            }
          }
        });
        
        //if(today != ''){
        new Chart("yourChart_<?= $pid ?>", {
          type: "doughnut",
          data: {
            labels: tdytype,
            datasets: [{
              backgroundColor: barColors,
              data: zValues
            }]
          },
          options: {
            title: {
              display: false,
              text: "Todays"
            }
          }
        });
        //}
    </script>
        <?php } ?>
        </div>
        
        </div>
      </div>
    </div>
    <!-- END: Content-->
        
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
    <?php include('footer.php'); ?>
    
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
                                // $query4="SELECT * FROM `Staff` where status='1' AND role_id='8'";
                                //     $result4=mysqli_query($con,$query4);
                                //     while($row4=mysqli_fetch_array($result4))
                            	   //     {
                            	   //         $staff_id=$row4['staff_id'];
                            	   //         $fullname=$row4['fullname'];
                            	            
                            	   //        echo '<option value="'.$staff_id.'">'.$fullname.'</option>'; 
                            	   //     }
                            	?>
                            <!--</select>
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
                url: "fetchexceldata.php",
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
        
        // function submitForm() {
        //     if (confirm("Are you sure you want to approve this sheet?")) {
        //         var form = document.getElementById('approveForm');
        //         var formData = new FormData(form);
        //         var xhr = new XMLHttpRequest();
        //         xhr.open("POST", "dashboard.php", true);
        //         xhr.onreadystatechange = function() {
        //             if (xhr.readyState === 4 && xhr.status === 200) {
        //                 var response = xhr.responseText;
        //                 if (response.indexOf("Approved") !== -1) {
        //                     alert("Sheet Approved");
        //                     location.reload(); // Refresh the page
        //                 } else {
        //                     alert("Error: " + response);
        //                 }
        //             }
        //         };
        //         xhr.send(new URLSearchParams(formData).toString());
        //     }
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
                            alert("Sheet Declined");
                            location.reload();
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