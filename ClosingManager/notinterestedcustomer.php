<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include('../db.php');
$currentdate = date('Y-m-d');
    
    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $mainid3=$row1['staff_id'];
        $name=$row1['fullname'];
        }
    $logo="SELECT * FROM `logo`";
        $logores=mysqli_query($con,$logo);
        while($logorow=mysqli_fetch_array($logores))
        {
            $logoimage=$logorow['image'];
        }              
?>
<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Not Interested Customers List</title>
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
                <h4 class="card-title">Not Interested Visitors List <span class="badge badge badge-info badge-pill mr-2"><?php
                    $query3="SELECT count(id) FROM `Customer_Details` where interested='Not Interested' and status='1' and projectid='$sessionprojectid' and closingid='$mainid3' ";
                    $result3=mysqli_query($con,$query3);
                    if(mysqli_affected_rows($con))
                    {
                    $row3=mysqli_fetch_array($result3);
                    echo $row3['count(id)'];
                    }?></span></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
                 
                        <?php
                            $query="SELECT * FROM `Customer_Details` where interested='Not Interested' and status='1' and projectid='$sessionprojectid' and closingid='$mainid3' order by id desc";
                            $result=mysqli_query($con,$query);
                            
                            if(mysqli_affected_rows($con))
                            {
                                echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                echo '<thead>';
                                echo '<tr>';
                                echo'<th>SrNo</th>';
                                echo   '<th>Date</th>';
                                echo   '<th>First Name</th>';
                                echo '  <th>Last Name</th>';
                                echo ' <th>Phone</th>';
                                echo ' <th>Email</th>';
                                        echo ' <th>Residential Address</th>';
                                        echo ' <th>Locality</th>';
                                        echo ' <th>Configuration</th>';
                                        echo ' <th>Budget</th>';
                                        echo ' <th>Area</th>';
                                        echo ' <th>Purpose of Buying</th>';
                                        echo ' <th>Source of Visit</th>';
                                        echo ' <th>Description</th>';
                                        
                                        echo '</tr>';
                                        echo '</thead>';
                                        echo '<tbody>';
                                        $counter = 0;
                                        while($row=mysqli_fetch_array($result))
                                        {
                                        $id=$row['id'];
                                        $date=$row['visit_date'];
                                        $date1 = date('d-m-Y', strtotime($date));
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
                                        $visit=$row['visit'];
                                        $description=$row['description'];
                                        
                                        echo'<tr class="odd gradeX">';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date1.'</td>';
                                        echo'<td>'.$fname.'</td>';
                                        echo'<td>'.$lname.'</td>';
                                        echo'<td>'.$phone.'</td>';
                                        echo'<td>'.$email.'</td>';
                                        echo'<td>'.$resaddress.'</td>';
                                        echo'<td>'.$respin.'</td>';
                                        echo'<td>'.$configur.'</td>';
                                        echo'<td>'.$budget.'</td>';
                                        echo'<td>'.$construct.'</td>';
                                        echo'<td>'.$buying.'</td>';
                                        echo'<td>'.$visit.'</td>';
                                        echo'<td>'.$description.'</td>';
                                        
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
    
    <!-- Modal -->
    
    <script type="text/javascript">
       function delette(id){
           var r=confirm("Are you sure? You want to Delete Information?");
            if (r==true)
          {
            var tablename = "staff";
                $.ajax({
                type: "POST",
                url: "delete.php",
                    data:{id:id,tablename:tablename},
                })
                .done(function(data){
                 var response = $.parseJSON(data);
                 console.log(data);
                    window.location="AllStaffList.php";
                    alert("Your Details Deleted SuccessFully");
                    })
                    .fail(function(){
                    alert("Oops!!");
                });          
                }
        else{}
        };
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