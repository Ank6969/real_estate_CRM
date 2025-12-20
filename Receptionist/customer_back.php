<?php 
session_start();
include("db.php");
//print_r($_POST);

extract($_POST);
date_default_timezone_set('Asia/Kolkata');
$currentdate = date("d-m-Y",strtotime($date));
$time=date("h:i A");

if (isset($_POST['submit'])) {
    
    $folderPath = "uploads/";
    $img1 = $_POST['imagename1'];
  if($img1 == "https://evisitor.live/app-assets/images/nophoto.png"){
      $imgsrc1 = 'nophoto.png';
  }else{
      
    
  
    $image_parts = explode(";base64,", $img1);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1];
  
    $image_base64 = base64_decode($image_parts[1]);
    $randnum = rand(1111111111,9999999999);
    $fileName1 = $randnum.$formno . '.jpg';
  
    $file =$folderPath . $fileName1;
    file_put_contents($file, $image_base64);
  
    $imgsrc1 = $fileName1;
      }
      
      $img2 = $_POST['imagename2'];
  if($img2 == "https://evisitor.live/app-assets/images/nophoto.png"){
      $imgsrc2 = 'nophoto.png';
  }else{
      
    
  
    $image_parts = explode(";base64,", $img2);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1];
  
    $image_base64 = base64_decode($image_parts[1]);
    $randnum = rand(1111111111,9999999999);
    $fileName2 = $randnum.$formno . '.jpg';
  
    $file =$folderPath . $fileName2;
    file_put_contents($file, $image_base64);
  
    $imgsrc2 = $fileName2;
      }
      
      
      $img3 = $_POST['imagename3'];
  if($img3 == "https://evisitor.live/app-assets/images/nophoto.png"){
      $imgsrc3 = 'nophoto.png';
  }else{
      
    
  
    $image_parts = explode(";base64,", $img3);
    $image_type_aux = explode("image/", $image_parts[0]);
    $image_type = $image_type_aux[1];
  
    $image_base64 = base64_decode($image_parts[1]);
    $randnum = rand(1111111111,9999999999);
    $fileName3 = $randnum.$formno . '.jpg';
  
    $file =$folderPath . $fileName3;
    file_put_contents($file, $image_base64);
  
    $imgsrc3 = $fileName3;
      }
  
  $otp = rand(111111,999999);
  
  echo '<script>var xhttp = new XMLHttpRequest();
xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
       // Typical action to be performed when the document is ready:
        var response = xhttp.responseText;
        console.log("ok"+response);
    }
};
xhttp.open("GET", "https://49.50.67.32/smsapi/httpapi.jsp?username=evrshn&password=Evershine@12&from=EVRHIN&to='.$mobile.'&text=Greetings for the day. Dear '.$fname.' '.$lname.' We are pleased to host you at Evershine Amavi 303. Use code '.$otp.' to validate your visit. to know more visit: https://bit.ly/3BDVEIe&coding=0&pe_id=1501472060000048179&template_id=1507165976592661317&flash=2", true);

xhttp.send();
    
</script>';
    
   
    $query = "insert into Customer_Details(visit_time,campain,customervisit,visit_date,form,fname,lname,mobile,email,nationality,nridetails,otherdetails,age,resaddress,rescity,reslocal,respin,emptype,cmpname,offlocal,offpin,industry,configur,budget,area,construct,buyingpurpose,visit,visitdesc,visitname,visitmobile,visitcompany,visitrera,image1,image2,image3,src_manager,sales_manager,status)
values('$time','Amavi 303','$customervisit','$currentdate','$formno','$fname','$lname','$mobile','$email','$nationality','$nridetail','$otherdetail','$age','$resaddress','$rescity','$reslocal','$respin','$emptype','$empcompany','$offlocal','$offpin','$industry','$configuration','$budget','$area','$construction','$buyingpurpose','$visit','$srcdesc','$srcname','$srcphone','$srccompany','$rera','$imgsrc1','$imgsrc2','$imgsrc3','','','0')";
if($con->query($query) == TRUE){
         
    } else{
        echo "Error : " .$query. "<br>" . $con->error;
    }


//echo "<script type='text/javascript'>window.location.href = 'form.php';alert('Thank You your details have been submitted successfully')</script>";
 
}
?>

<!DOCTYPE html>

<html class="loading" lang="en" data-textdirection="ltr">
  <!-- BEGIN: Head-->
  
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">
    <title>Login</title>
    <link rel="apple-touch-icon" href="../app-assets/images/ico/apple-icon-120.png">
    <link rel="shortcut icon" type="image/x-icon" href="../app-assets/images/ico/../apple-icon-120.png">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i%7CQuicksand:300,400,500,700" rel="stylesheet">
<link rel="stylesheet" type="text/css" href="../app-assets/fonts/feather/style.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/line-awesome/css/line-awesome.min.css">
	<link rel="stylesheet" type="text/css" href="../app-assets/fonts/meteocons/style.min.css">
	<link rel="stylesheet" type="text/css" href="http://fontawesome.io/icons/">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- BEGIN: Vendor CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/vendors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/forms/icheck/icheck.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/vendors/css/forms/icheck/custom.css">
    <!-- END: Vendor CSS-->

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/bootstrap-extended.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/colors.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/components.min.css">
    <!-- END: Theme CSS-->

    <!-- BEGIN: Page CSS-->
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/menu/menu-types/vertical-menu-modern.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/core/colors/palette-gradient.min.css">
    <link rel="stylesheet" type="text/css" href="../app-assets/css/pages/login-register.min.css">
    <!-- END: Page CSS-->

    <!-- BEGIN: Custom CSS-->
    <link rel="stylesheet" type="text/css" href="assets/css/style.css">
    <!-- END: Custom CSS-->

  </head>
  <!-- END: Head-->

  <!-- BEGIN: Body-->
  <body class="vertical-layout vertical-menu-modern 1-column  bg-full-screen-image blank-page" data-open="click" data-menu="vertical-menu-modern" data-col="1-column">
    <!-- BEGIN: Content-->
    <div class="app-content content">
      <div class="content-overlay"></div>
      <div class="content-wrapper">
        <div class="content-header row">
        </div>
        <div class="content-body"><section class="row flexbox-container">
  <div class="col-12 d-flex align-items-center justify-content-center">
    <div class="col-lg-4 col-md-8 col-10 box-shadow-2 p-0">
      <div class="card border-grey border-lighten-3 px-1 py-1 m-0">
        <div class="card-header border-0">
          <div class="card-title text-center">
            <li class="nav-item"><a class="navbar-brand" href="index-2.html"><img class="brand-logo" alt="modern admin logo" src="../app-assets/images/logo/evershine.jpg">
                <h3 class="brand-text"></h3></a></li>
          </div>
        </div>
        <div class="card-content">
          
          <div class="card-body">
            <form class="form-horizontal">
              <fieldset class="form-group position-relative has-icon-left">
                <input type="text" class="form-control" id="typeotp" name="typeotp" placeholder="OTP" required>
                <div class="form-control-position" style="top:12px">
                  <i class="fa fa-key"></i>
                </div>
              </fieldset>
              <p id="msg" style="color:red;display:none">Invalid OTP</p>
              <div class="form-group row">
                <div class="col-sm-6 col-12 text-center text-sm-left pr-0">
                  
                </div>
                <div class="col-sm-6 col-12 float-sm-left text-center text-sm-right"><a id="resend" href="#"
                    class="card-link" onclick="resend()">Resend OTP</a></div>
              </div>
              <input type="button"  name="submit" class="btn btn-outline-info btn-block" onclick="submitotp()" value="Submit">
            </form>
            
          </div>
          <!--<p class="card-subtitle line-on-side text-muted text-center font-small-3 mx-2 my-1"><span>New to CSism
              ?</span></p>
          <div class="card-body">
            <a href="register.php" class="btn btn-outline-danger btn-block"><i class="fa fa-user"></i>
              Register</a>
          </div>-->
        </div>
      </div>
    </div>
  </div>
</section>

        </div>
      </div>
    </div>
    <!-- END: Content-->
<script src="jquery-3.6.0.min.js"></script>
<script>
    function submitotp(){
        var otp = '<?php echo $otp ?>';
        var typeotp = document.getElementById('typeotp').value;
        var mobileno = <?php echo $mobile ?>;
        if(typeotp == otp){
            
            document.getElementById('msg').style.display="none";
            $.ajax({
            type: "POST",
            url: "updatevisitor.php",
            data:{mobile:mobileno},
                    })
            .done(function(data){
            
alert("Thank You for Registering with Evershine Amavi-303");
            window.location="form.php";
                })
                .fail(function(){
                alert("Oops!!");
            });
        
        }
        else{
            document.getElementById('msg').style.display="block";
            document.getElementById('msg').innerHTML="Invalid OTP";
            document.getElementById('msg').style.color="red";
        }
    };
    </script>
    <script>
    function resend(){
        var xhttp = new XMLHttpRequest();
xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
       // Typical action to be performed when the document is ready:
        var response = xhttp.responseText;
        console.log("ok"+response);
    }
};
xhttp.open("GET", "https://49.50.67.32/smsapi/httpapi.jsp?username=evrshn&password=Evershine@12&from=EVRHIN&to=<?php echo $mobile ?>&text=Greetings for the day. Dear <?php echo $fname.' '.$lname ?> We are pleased to host you at Evershine Amavi 303. Use code <?php echo $otp ?> to validate your visit. to know more visit: https://bit.ly/3BDVEIe&coding=0&pe_id=1501472060000048179&template_id=1507165976592661317&flash=2", true);

xhttp.send();

document.getElementById('resend').style.pointerEvents = "none";
document.getElementById('msg').style.display="block";
document.getElementById('msg').style.color="green";
document.getElementById('msg').innerHTML="OTP Resend Successfull";
    }
</script>
    <!-- BEGIN: Vendor JS-->
    <script src="../app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <!-- BEGIN: Page Vendor JS-->
    <script src="../app-assets/vendors/js/forms/validation/jqBootstrapValidation.js"></script>
    <script src="../app-assets/vendors/js/forms/icheck/icheck.min.js"></script>
    <!-- END: Page Vendor JS-->

    <!-- BEGIN: Theme JS-->
    <script src="../app-assets/js/core/app-menu.min.js"></script>
    <script src="../app-assets/js/core/app.min.js"></script>
    <!-- END: Theme JS-->

    <!-- BEGIN: Page JS-->
    <script src="../app-assets/js/scripts/forms/form-login-register.min.js"></script>
    <!-- END: Page JS-->

  </body>
  <!-- END: Body-->

</html>