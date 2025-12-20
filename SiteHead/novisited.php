<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}

include("../db.php");
$sessionprojectid = $_SESSION['project_id'];
 $id=$_SESSION['username'];
?>
<?php
    $query="SELECT * FROM `CP_Details` WHERE username='$id'";
             $result=mysqli_query($con,$query);
              while($row1=mysqli_fetch_array($result))
                  {    
                  $mainid4=$row1['id'];
                  }
        $logo="SELECT * FROM `logo`";
            $logores=mysqli_query($con,$logo);
            while($logorow=mysqli_fetch_array($logores))
            {
                $logoimage=$logorow['image'];
            }
                 $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $fname=$row1['fullname'];
        $staff_id=$row1['staff_id'];
        $staffimage=$row1['staff_image'];
        }
?>
<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Not Visited Details</title>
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
        <div class="content-body">

<div class="row">
  
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Not Visitor List :- &nbsp; &nbsp; &nbsp; <?php
                   $sql="SELECT * FROM Project where status='1'";
                    $result1=mysqli_query($con,$sql);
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
                  ?></h4>
                    <li class="dropdown dropdown-language nav-item" style="align-self:center;">
                </select>

              </li>
                    <a class="heading-elements-toggle"><i class="fa fa-ellipsis-v font-medium-3"></i></a>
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
						    $query3="SELECT b.fullname as recpname FROM Customer_Details a inner join Staff b on a.receptionid=b.staff_id where a.projectid='$sessionprojectid' AND a.status='2' AND a.cpid='$mainid4'";
                               //echo $query3;
                                $result3=mysqli_query($con,$query3)or die(mysqli_error());
                                        while($row3=mysqli_fetch_array($result3))
                                    {
                                        $recpname=$row3['recpname'];
                                    }
                            $query2="SELECT b.fullname as closingname FROM Customer_Details a inner join Staff b on a.closingid=b.staff_id where a.projectid='$sessionprojectid' AND a.status='2' AND a.cpid='$mainid4'";
                                $result2=mysqli_query($con,$query2)or die(mysqli_error());
                                        while($row2=mysqli_fetch_array($result2))
                                    {
                                        $clsmanage=$row2['closingname'];
                                    }
                            $query1="SELECT b.fullname as sourcingname FROM Customer_Details a inner join Staff b on a.sourceid=b.staff_id where a.projectid='$sessionprojectid' AND a.status='2' AND a.cpid='$mainid4'";
                                $result1=mysqli_query($con,$query1)or die(mysqli_error());
                                        while($row1=mysqli_fetch_array($result1))
                                    {
                                        $source=$row1['sourcingname'];
                                    }
							$query="SELECT * FROM `Customer_Details` where projectid='$sessionprojectid' AND status='2' AND cpid='$mainid4'";
							 $result =mysqli_query($con,$query)or die(mysqli_error());
						
							 if(mysqli_affected_rows($con))
                            {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                       echo '<tr>';
                                     
                                            echo'<th>SrNo</th>';
                                            echo   '<th>Date</th>';
                                            echo   '<th>Full Name</th>';
                                            echo ' <th>Phone</th>';
                                              echo ' <th>Email</th>';
                                              echo ' <th>Residential Address</th>';
                                              echo ' <th>Configuration</th>';
                                              echo ' <th>Budget</th>';
                                              echo ' <th>Construction Status</th>';
                                              echo ' <th>Purpose of Buying</th>';
                                              echo ' <th>Source of Visit</th>';
                                              echo ' <th>Reception Name</th>';
                                              echo  ' <th>Sales Manager</th>';
                                              echo'<th>Preferance</th>';
                                              //echo ' <th>Description</th>';
								                echo'<th>Remark</th>';
							                	echo'<th>Interested/Not Interested</th>';
								                echo'<th>Booking Status</th>';
								                echo'<th>Followup Date</th>';
							                	echo ' <th>Sourcing Manager</th>';
							                	
                                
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
                                        $resaddress=$row['resaddress'];
                                        $respin=$row['respin'];
                                        $configur=$row['configur'];
                                        $budget=$row['budget'];
                                        $construct=$row['construct'];
                                        $buying=$row['buyingpurpose'];
                                        $visitby=$row['visit'];
                                        //$recpname=$row['fullname'];
                                        $preference=$row['preference'];
                                        $description=$row['description'];
                                        $interested=$row['interested'];
                                        $bookingstatus=$row['bookingstatus'];
                                        $followdate=$row['followdate'];
                           
                                       // $salesmanage=$row['sales_manager'];
                                       
                                       echo'<tr class="odd gradeX">';
                                       
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date.'</td>';
                                        echo'<td>'.$fname.' '.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$resaddress.' ,'.$respin.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$construct.'</td>';
                                        echo'<td>'.$buying.'</td>';
                                        echo'<td>'.$visitby.'</td>';
                               
                                        echo'<td>'.$recpname.'</td>';
                                
                                        echo'<td>'.$clsmanage.'</td>';
                                    
                                        echo'<td>'.$preference.'</td>';
                                        echo'<td>'.$description.'</td>';
                                        echo'<td>'.$interested.'</td>';
                                        echo'<td>'.$bookingstatus.'</td>';
                                        echo'<td>'.$followdate.'</td>';
                                
                                        echo'<td>'.$source.'</td>';
                                    
                                        echo'</tr>';
                                    }
                                    echo'</tbody>';
                                echo'</table>';
                            }
                           
                            ?>
					</div>
					<!--/ Invoices table -->
				</div>
            </div>
        </div>
    </div>

  </div>
  

        </div>
      </div>
    </div>
    <!-- END: Content-->
 <script type="text/javascript">
   function delette(id){
       var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true)
      {
        var tablename = "Customer_Details";
        
 //alert($id);
            $.ajax({
            type: "POST",
            url: "deletevisitor.php",
        //async:false,
                data:{id:id,tablename:tablename},
                 
            })
            .done(function(data){
            
             var response = $.parseJSON(data);
             console.log(data);
            
                window.location="novisited.php";
                alert("Your Details Deleted SuccessFully");
            
                })
                .fail(function(){
                alert("Oops!!");
            });          
     }
else{}
    };
</script>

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