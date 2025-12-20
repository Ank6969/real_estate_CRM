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

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <title>Inventery</title>
    <link rel="apple-touch-icon" href="<?= $logoimage ?>">
    <link rel="shortcut icon" type="image/x-icon" href="<?= $logoimage ?>">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
   <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/tables/datatable/datatables.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/pickers/daterange/daterangepicker.css">
    <!-- END: Vendor CSS-->
    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../assets/css/style.css">
    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/hospital.min.css">
	<!-- END: Page CSS-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
	<style>
	.invoice-style {
    	border: none;
        text-align: right;
        color: #6b6f82;
        font-family: "Open Sans",-apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif;
        font-size: 1rem;
        font-weight: 400;
        line-height: 1.45;
    	padding: 0px;
        letter-spacing: .5px;
	}
    .qr-code {
      max-width: 200px;
      margin: 10px;
    }
    .col-md-2 {
    	align-self: self-end;
    }
    .multiselect {
        width: 200px;
        border: 6px solid transparent;
    }
    .selectBox {
      position: relative;
    }
    .selectBox select {
      width: 100%;
      font-weight: bold;
       border-top-color: #000;
    }
    .overSelect {
      position: absolute;
      left: 0;
      right: 0;
      top: 0;
      bottom: 0;
    }
    #checkboxes {
      display: none;
      border: 1px #dadada solid;
    }
    #checkboxes label {
      display: block;
    }
    #checkboxes label:hover {
      background-color: #1e90ff;
    }
    .form-control {
      font-size: 1.4rem;
      line-height: 1.1;
    }
  </style>
  </head>
  
  <body  class="vertical-layout vertical-menu-modern 2-columns fixed-navbar" onload="btntxt()" data-open="click" data-menu="vertical-menu-modern" data-col="2-columns">
      
    <?php include('header.php'); ?> 
	
<!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
          <div class="content-header-left col-md-6 col-12 mb-2 breadcrumb-new">
            <h3 class="content-header-title mb-0 d-inline-block">Project Name</h3>
          </div>
        </div>
        <div class="content-body">
            <div class="row" style="text-align-last: center;">
                <div class="col-12 form-control" style="font-family: monospace;">
            <form>
                <tr>
                <td>  <input type="checkbox" id="check1" name="p1" value="building">:Building </td> | 
                <td><input type="checkbox" id="check2" name="p2" value="wing"> :Wing </td>  | 
                </tr> <tr>  
                <td><input type="checkbox" id="check3" name="p3" value="floor"> :Floor </td>  |
                <td><input type="checkbox" id="check4" name="p4" value="flat"> :Flat  </td>  |
                </tr> <tr>  
                <td> <input type="checkbox" id="check5" name="p5" value="flat_area">:Flat Area </td> | 
                <td><input type="checkbox" id="check6" name="p6" value="flat_facing">:Flat Facing</td> |</tr>
                <tr>  
                <td><input type="checkbox" id="check5" name="p7" value="availability">:Availability </td>  
                </tr> <br><br>
                <button id="btn" class="btn btn-success btn-min-width mr-1 mb-1">Submit</button> 
                <h4 style="color:green" id="result"></h4>  <br>
            
            </form>
        </div>
    </div>
    <br><br><br>

    <?php
        $p1 = $_GET['p1'];
        $p2 = $_GET['p2'];
        $p3 = $_GET['p3'];
        $p4 = $_GET['p4'];
        $p5 = $_GET['p5'];
        $p6 = $_GET['p6'];
        $p7 = $_GET['p7'];
        
        echo '<table class="table table-striped table-bordered file-export"><thead><tr>';
        if ($p1!='') {
           echo '<th>'.$p1.'</th>';
        }
        if ($p2!='') {
           echo '<th>'.$p2.'</th>';
        }
        if ($p3!='') {
           echo '<th>'.$p3.'</th>';
        }
        if ($p4!='') {
           echo '<th>'.$p4.'</th>';
        }
        if ($p5!='') {
           echo '<th>'.$p5.'</th>';
        }
        if ($p6!='') {
           echo '<th>'.$p6.'</th>';
        }
        if ($p7!='') {
           echo '<th>'.$p7.'</th>';
        }
        echo '</tr></thead></table>';
        ?>
    <br>
        
    <form action="InventeryDB.php" method="POST" enctype="multipart/form-data">
      <label for="excel-file">Select an Excel file to upload:</label>
      <input type="file" id="excel-file" name="excel-file">
      <br>
      <button type="submit"  name="submit" value="submit" class="btn btn-success btn-min-width mr-1 mb-1">Upload</button>
    </form>

    <section id="building">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title"></h4>
                </div>
                <div class="card-content collapse show">
                    <div class="card-body card-dashboard">
                        <p class="card-text"></p>
                        
                    <div class="table-responsive">
						
						<?php
							$query="SELECT * from inventery where status='1'";
                            $result=mysqli_query($con,$query);
							if(mysqli_affected_rows($con))
							{
								echo '<table class="table table-striped table-bordered file-export">';
                                   echo '<thead>';
                                   echo '<tr>';
                                   echo '<th>Edit</th>';
                                   echo '<th>Sr.No.</th>';
                                   echo'<th>Building</th>';
                                   echo'<th>Wing</th>';
                                   echo'<th>Floor</th>';
                                   echo'<th>Flat</th>';
                                   echo'<th>Flat Area</th>';
                                   echo'<th>Flat Facing</th>';
                                   echo'<th>Availablity</th>';
                                  
                                    echo '</tr>';
                                    echo '</thead>';
                                    echo '<tbody>';
                                    $ap='0';
                                    while($row=mysqli_fetch_array($result))
                                    {
                                    	$bid=$row['id'];
                                    	$build=$row['building'];
                                    	$win=$row['wing'];
                                    	$floo=$row['floor'];
                                    	$fla=$row['flat'];
                                        $flat=$row['flat_area'];
                                        $flatfa=$row['flat_facing'];
                                        $availa=$row['availability'];
                                    	$status=$row['status'];
										
                                    echo'<tr class="odd gradeX">';
                                    echo'<td class="center"><a href="#" style="color:red" onclick="delette('.$bid.')" name="delette" id="delette"><i class="fa fa-trash"></i></a></td>';
                                    echo'<td>'.++$ap.'</td>';
                                    echo'<td>'.$build.'</td>';
                                    echo'<td>'.$win.'</td>';
                                    echo'<td>'.$floo.'</td>';
                                    echo'<td>'.$fla.'</td>';
                                    echo'<td>'.$flat.'</td>';
                                    echo'<td>'.$flatfa.'</td>';
                                    echo'<td>'.$availa.'</td>';
                                    echo'</tr>';
									}
                                    echo'</tbody>';
                                echo'</table>';
							}
							mysqli_close($con);
							?>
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
    
    <!-- Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
          	<h3 id="modalheading"></h3>
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
          </div>
          <div class="modal-body" style="text-align: center">
            <img id="modalimage" src="" class="qr-code img-thumbnail img-responsive specific"/>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            <button type="button" id="target" onclick="saveimage();" class="btn btn-primary">Save</button>
          </div>
        </div>
      </div>
    </div>
    
    <?php include('footer.php'); ?> 
    
    <script>  
        document.getElementById('btn').onclick = function() {  
          var markedCheckbox = document.getElementsByName('pl');  
          for (var checkbox of markedCheckbox) {  
            if (checkbox.checked)  
              document.body.append(checkbox.value + ' ');  
          }  
        }  
    </script>
    
    <script type="text/javascript">
        function delette(id){
           var r=confirm("Are you sure? You want to Delete Information?");
            if (r==true) {
            var tablename = "inventery";
                $.ajax({
                type: "POST",
                url: "delete.php",
                    data:{id:id,tablename:tablename},
                })
                .done(function(data){
                 var response = $.parseJSON(data);
                 console.log(data);
                    window.location="Inventery.php";
                    alert("Your Details Deleted SuccessFully");
                    })
                    .fail(function(){
                    alert("Oops!!");
                });          
             }
        };
    </script>
    <script>
        var expanded = false;
        function showCheckboxes() {
          var checkboxes = document.getElementById("checkboxes");
          if (!expanded) {
            checkboxes.style.display = "block";
            expanded = true;
          } else {
            checkboxes.style.display = "none";
            expanded = false;
          }
        }
    </script>

    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/daterange/daterangepicker.js"></script>
    <script src="../app-assets/vendors/js/forms/validation/jquery.validate.min.js"></script>
    <!-- BEGIN Vendor JS-->
    <script src="../app-assets/vendors/js/tables/jquery.dataTables.min.js"></script>
    <script src="../app-assets/vendors/js/forms/extended/inputmask/jquery.inputmask.bundle.min.js"></script>
    <script src="../app-assets/js/scripts/forms/extended/form-inputmask.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.bootstrap4.min.js"></script>
    <script src="../app-assets/vendors/js/forms/icheck/icheck.min.js"></script>
    <!-- END: Page Vendor JS-->
    <script src="../app-assets/vendors/js/extensions/jquery.steps.min.js"></script>
    <script src="../app-assets/vendors/js/pickers/dateTime/moment-with-locales.min.js"></script>
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <script src="../app-assets/js/scripts/customizer.min.js"></script>
    <script src="../app-assets/js/scripts/footer.min.js"></script>
    <!-- END: Theme JS-->
    <script src="../app-assets/vendors/js/tables/datatable/datatables.min.js"></script>
    <script src="../app-assets/vendors/js/tables/datatable/dataTables.buttons.min.js"></script>
    <script src="../app-assets/js/scripts/tables/datatables/datatable-advanced.min.js"></script>
    <script src="../app-assets/js/scripts/forms/wizard-steps.min.js"></script>
    <!-------excel shett---->
  </body>
</html>