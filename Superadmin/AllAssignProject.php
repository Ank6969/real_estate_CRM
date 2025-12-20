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

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>All Assign Projects</title>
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
                    <h4 class="card-title">All Assign Project List <span class="badge badge badge-info badge-pill mr-2"><?php
                        $query3="SELECT COUNT( assign_project_id ) as namecount, a.project_name, a.default_color,a.status, b.status, b.assign_project_id, b.date,b.Sourcing_Manager,b.Closing_Manager, b.Receptionist FROM Project a INNER JOIN Assign_Project b ON a.project_id = b.project_id WHERE b.status=1 and a.status='1'";
							$result3=mysqli_query($con,$query3);
							if(mysqli_affected_rows($con))
                            {
                                $row3=mysqli_fetch_array($result3);
	                            echo $row3['namecount'];
                            }?>
                            </span></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        <div class="table-responsive">
	               
						<?php
						    $query="SELECT a.project_name, a.default_color,a.status, b.status, b.assign_project_id, b.date,b.Sourcing_Manager,b.Closing_Manager, b.Receptionist FROM Project a INNER JOIN Assign_Project b ON a.project_id = b.project_id WHERE b.status=1 and a.status='1'";
							$result=mysqli_query($con,$query);
    							if(mysqli_affected_rows($con))
    							{
								    echo '<table id="demo-list" class="table table-striped table-bordered dataex-html5-background">';
                                    echo '<thead>';
                                    echo '<tr>';
                                    echo'<th>Delete</th>';
                                    echo'<th>SrNo</th>';
                                    echo'<th>Date</th>';
                                    echo '<th>Project Name</th>';
                                    echo '<th>Sourcing Manager</th>';
                                    echo '<th>Closing Manager</th>';
                                    echo '<th>Receptionist</th>';
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $counter = 0;
									while($row=mysqli_fetch_array($result))
									{
									    $id=$row['assign_project_id'];
									    $project_id=$row['project_id'];
                                        $date=$row['date'];
                                        $date1 = date('d-m-Y', strtotime($date));
									    $project_name=$row['project_name'];
                                        $Sourcing_Manager=$row['Sourcing_Manager'];
                                        $Closing_Manager=$row['Closing_Manager'];
										$Receptionist=$row['Receptionist'];
										
										$myArray1 = explode(',', $Sourcing_Manager);
                                        $abc1 = count($myArray1);
                                        for($i=0;$i<$abc1;$i++){
                                            $query1="select * from Staff where staff_id='$myArray1[$i]'";
                                            $result1=mysqli_query($con,$query1);
                                            while($row1=mysqli_fetch_array($result1)){
                                                $source[$i] = $row1['fullname'];
                                            }
                                        }
                                        $datasource = implode(',', $source);
                                        
                                        // $myArray2 = explode(',', $site);
                                        // $abc2 = count($myArray2);
                                        // for($j=0;$j<$abc2;$j++){
                                        //     $query2="select * from Staff where staff_id='$myArray2[$j]'";
                                        //     $result2=mysqli_query($con,$query2);
                                        //     while($row2=mysqli_fetch_array($result2)){
                                        //         $siteh[$j] = $row2['fullname'];
                                        //     }
                                        // }
                                        // $datasiteh = implode(',', $siteh);
										
                                        $myArray4 = explode(',', $Closing_Manager);
                                        $abc4 = count($myArray4);
                                        for($l=0;$l<$abc4;$l++){
                                            $query4="select * from Staff where staff_id='$myArray4[$l]'";
                                            $result4=mysqli_query($con,$query4);
                                            while($row4=mysqli_fetch_array($result4)){
                                                $closeh[$l] = $row4['fullname'];
                                            }
                                        }
                                        $dataclose = implode(',', $closeh);
                                        
                                        $myArray = explode(',', $Receptionist);
                                        $abc = count($myArray);
                                        for($k=0;$k<$abc;$k++){
                                            $query3="select * from Staff where staff_id='$myArray[$k]'";
                                            $result3=mysqli_query($con,$query3);
                                            while($row3=mysqli_fetch_array($result3)){
                                                $recptname[$k] = $row3['fullname'];
                                            }
                                        }
                                        $datarecept = implode(',', $recptname);
                                        
                                        echo'<tr class="odd gradeX">';
                                        
                                        echo'<tr class="odd gradeX">';
                                        echo'<td><a href="#" onclick="delette('.$id.')" name="delette" id="delette"><button type="button" class="btn btn-sm round btn-outline-danger">Delete</button></a></td>';
                                        echo'<td>'.++$counter.'</td>';
                                        echo'<td>'.$date1.'</td>';
                                        echo'<td>'.$project_name.'</td>';
                                        echo'<td>'.$datasource.'</td>';
                                       
                                        echo'<td>'.$dataclose.'</td>';
                                        echo'<td>'.$datarecept.'</td>';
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
  
  <script type="text/javascript">
    function delette(id){
        var r=confirm("Are you sure? You want to Delete Information?");
        if (r==true){
        var tablename = "Assign_Project";
            $.ajax({
            type: "POST",
            url: "delete.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
             var response = $.parseJSON(data);
             console.log(data);
                window.location="AllAssignProject.php";
                alert("Your Details Deleted SuccessFully");
                })
                .fail(function(){
                alert("Oops!!");
            });          
        }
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