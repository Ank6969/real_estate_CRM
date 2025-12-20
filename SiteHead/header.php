<?php
session_start();
if(empty($_SESSION['username'])){ header("location:../index.php"); } 
    include("../db.php");
    $id=$_SESSION['username'];
    $sessionprojectid = $_SESSION['project_id'];
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
        $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {
        $fname=$row1['fullname'];
        $staff_id=$row1['staff_id'];
        $staffimage=$row1['staff_image'];
        }
    
    date_default_timezone_set('Asia/Kolkata');
    $currentdate = date('Y-m-d');
    $currentdatetime = date('Y-m-d\TH:i');
    $photo = "../uploads/nophoto.png";
    
    $directoryURI = $_SERVER['REQUEST_URI'];
    $path = parse_url($directoryURI, PHP_URL_PATH);
    $components = explode('/', $path);
    $first_part = $components[2];
?>

<style>
    sub {
        bottom: -1.25em;
        margin-left: -70px;
    }
    .header-navbar .navbar-container .dropdown-menu-media {
        width: 21rem;
    }
    .design{
       padding: 10px;
        background-color: #3ac594;
        border-radius: 25px;
        color: #fff;
        font-size: 20px;
    }
</style>
<script type="text/javascript">
    setInterval(function(){
    var xhttp = new XMLHttpRequest();
        xhttp.onreadystatechange = function() {
        if (this.readyState == 4 && this.status == 200) {
            var response1 = this.responseText;
				const myObj1 = JSON.parse(response1);
				var pendingnotificationcount = myObj1.pendingnotificationcount;
				document.getElementById('notificount').innerHTML = pendingnotificationcount;
				document.getElementById('notificount1').innerHTML = pendingnotificationcount;
				
				for(i=0;i<pendingnotificationcount;i++){
				var notiiid= myObj1.pendingnotification[i].notify_id;
				var custid= myObj1.pendingnotification[i].cust_id;
				//var srno= i+1;
				var date1= myObj1.pendingnotification[i].notify_date;
				var time1= myObj1.pendingnotification[i].notify_time;
				var name21= myObj1.pendingnotification[i].notify_name;
				var name1= myObj1.pendingnotification[i].notify_msg;
				var message1= myObj1.pendingnotification[i].notify_head;
				var pname= myObj1.pendingnotification[i].project_name;
				
				var strnoti = ((document.getElementById('notipen'+notiiid)||{}).value)||"";
				if(strnoti){ }
				else{
				    $('#notificationtab').append('<h6 style=\"font-size:11px; text-align-last:end; margin:10px 10px -12px 0px;\">'+date1+' / '+time1+'</h6><div class=\"media\" onclick=\"delette('+notiiid+')\" style=\"cursor:pointer;\"><div class=\"media-left\"><i class=\"fa fa-check icon-bg-circle bg-cyan mr-0\"></i></div><div class=\"media-body\"><h6 class=\"media-heading success\">'+message1+'</h6><p class=\"notification-text font-small-3\" style=\"color:#000000de\"><b>'+name21+' '+name1+'</b><br></p></div></div>');
                    
				    $("#create").prepend('<input type=\"hidden\" id=\"notipen'+notiiid+'\" value=\"'+notiiid+'\" >');
				}
			}
        }
    };
    xhttp.open("GET", "notification.php?pid=<?php echo $sessionprojectid ?>", true);
    xhttp.send();
    },1000);
</script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-DG2iS0ab4OBhYQnIXA8I46rgg78y8f3EZVWiFgPzyDLdR/4W2P8q6kRmIb3p6B3hSPi03MRtIsVXqH6MkFO6+g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
    .swal2-popup {
        font-family: 'Poppins', sans-serif;
    }
    div:where(.swal2-container) div:where(.swal2-popup){
        width:20em!important;
    }
    div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        background-color: #d3ac2b!important;
        border-radius: 1.25em!important;
      }
      .swal2-styled.swal2-confirm{
        background-color: #d3ac2b!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-cancel{
        border-radius: 1.25em!important;
      }
       dl li, ol li, ul li {
        line-height: 1.2!important;
    }
    </style>
<script type="text/javascript">
setInterval(function(){

  var xhttp = new XMLHttpRequest();
  xhttp.onreadystatechange = function() {
    if (this.readyState == 4 && this.status == 200) {
        var response2 = this.responseText;
				const myObj2 = JSON.parse(response2);
				var pendingnotificationcount = myObj2.pendingnotificationcount;
				for(i=0;i<pendingnotificationcount;i++){
				    var notiiid= myObj2.pendingnotification[i].notify_id;
				    //var srno= i+1;
				    var date= myObj2.pendingnotification[i].notify_date;
				    var time= myObj2.pendingnotification[i].notify_time;
				    var name21= myObj2.pendingnotification[i].notify_name;
				    var name= myObj2.pendingnotification[i].notify_msg;
				    var message= myObj2.pendingnotification[i].notify_head;
				    //var mobile= myObj2.pendingnotification[i].mobile;
				    
				     var options = {
                        body: myObj2.pendingnotification[i].msg,
                        icon: 'https://avpride.in/Admin/uploads/logo/avlogo.png',
                        requireInteraction: true
                    }
				    if (!("Notification" in window)) { 
                        alert("This browser does not support desktop notification");
                        }
                     // Let's check whether notification permissions have already been granted
                     else if (Notification.permission === "granted") {
                        
                        var $notiiid= myObj2.pendingnotification[i].notify_id;
                        var $notistatus= myObj2.pendingnotification[i].notify_status;
                        $.ajax({
                        type: "POST",
                        url: "notigetdata.php",
                        data:{id:$notiiid,notistatus:$notistatus},
                        })
                        .fail(function(){
                        alert("Oops!!");
                        });
                        
                     // If it's okay let's create a notification
                    var notification = new Notification(name,options);
                     }
                    // Otherwise, we need to ask the user for permission
                    else if (Notification.permission !== "denied") {
                        Notification.requestPermission().then(function (permission) {
                        // If the user accepts, let's create a notification
                    if (permission === "granted") {
                       var notification = new Notification(name,options);
                    }
                    
                    });
                }
			}
        }
    };
    xhttp.open("GET", "notification1.php?pid=<?php echo $sessionprojectid ?>", true);
    xhttp.send();
    },1000);
</script>
<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light bg-info navbar-shadow" style="background-color: rgb(203 207 216)!important;color: rgb(203 207 216) !important;">
      <div class="navbar-wrapper">
        <div class="navbar-header" style="background: rgb(50 61 81) !important;height: 5.40rem;">
          <ul class="nav navbar-nav flex-row" style="justify-content: center;">
            <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
            <li class="nav-item"><a class="navbar-brand" style="padding:0px"><img class="" alt="logo" src="<?= $logoimage ?>" style="max-width:100%;height:62px;padding-top:5px">
                </a></li>
            <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount1"></span><i class="fa fa-ellipsis-v"></i></a></li>
          </ul>
        </div>
        <div class="navbar-container content" >
          <div class="collapse navbar-collapse" id="navbar-mobile">
            <ul class="nav navbar-nav mr-auto float-left">
              <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu"></i></a></li>
            </ul>
            <ul class="nav navbar-nav float-right">
              <li class="dropdown dropdown-language nav-item" style="align-self:center;">
                <select name="project" id="project" style="padding:5px 15px; border-radius:10px;border-color: white;" onchange="update_session_value(this.value)">
                <?php
                    $sql="SELECT a.project_id, a.project_name, a.project_logo FROM Project a INNER JOIN Assign_Project b ON a.project_id=b.project_id WHERE FIND_IN_SET($staff_id,SiteHead) AND a.status='1'";
                    $result1=mysqli_query($con,$sql);
                    while($row2=mysqli_fetch_array($result1)){
                    $project_id=$row2['project_id'];
                    $project_name=$row2['project_name'];
                    $project_image=$row2['project_logo'];
                    if($project_id == $sessionprojectid){
                        echo '<option value="'.$project_id.'" selected>'.$project_name.'</option>';
                    }else{
                        echo '<option value="'.$project_id.'" >'.$project_name.'</option>';}
                    }
                ?>
                </select>
              </li>
                
                <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown" id="livetime" style="font-weight:bold" ></a></li>
                
                <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon ft-bell" ></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount"></span></a>
                    <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                         <li class="dropdown-menu-header">
                        <h6 class="dropdown-header m-0"><span class="grey darken-2">Notifications</span></h6>
                      </li>
                     <li class="scrollable-container media-list w-100" id="notificationtab" style="margin-top: 20px;"></li>
                      <li class="dropdown-menu-footer"><a class="dropdown-item text-muted text-center" href="#" onclick="deletethis();">Read all notifications</a></li>
                    </ul>
                </li><div id="create" style="display:none"></div>
                    
                <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
                <li class="dropdown dropdown-user nav-item" style=" padding: 0.2rem 2rem; line-height: 0px;">
                    <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                      <span class="mr-1 user-name text-bold-700" style="text-transform: capitalize;"><?php echo $fname ?> <sub>(Site Head)</sub></span>
                      <span class="avatar avatar-online"><?php  if($photo == "") {echo '<img src="../../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$staffimage.'" alt="avatar" style="height:36px;width:36px;">';}?></span>
                    </a>
                <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="Edit_profile.php"><i class="fa fa-pencil"></i>Edit Profile</a>
                <a class="dropdown-item" onclick="logout()"><i class="ft-power"></i>Logout</a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
    <!-- END: Header-->
    
    <script>
        function update_session_value(value) {
            $.ajax({
                type: "POST",
                url: '../changesession.php', // change url as your 
                data: 'project=' + value,
                dataType: 'json',
                success: function (data) { }
            });
            window.location.reload();
        }
    </script>
    <script>
        function logout() {
            Swal.fire({
                title: 'LOGOUT ?',
                text: 'Are You Sure ?',
                
                showCancelButton: true,
                confirmButtonText: 'Logout',
                cancelButtonText: 'Cancel'
                
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href='../index.php?uid=<?php echo $_SESSION['uid'] ?>';
                }
            });
        }
    </script>
    <script>
        function delette(id){
        var tablename = "Notification";
            $.ajax({
            type: "POST",
            url: "deletenotification.php",
                data:{id:id,tablename:tablename},
            })
            .done(function(data){
            var response = $.parseJSON(data);
            console.log(data);
                window.location="dashboard.php";
                })
                .fail(function(){
                alert("Oops!!");
            });          
        };
    </script>
	<script type="text/javascript">
        function deletethis(){
            $.ajax({
            type: "POST",
            url: "deletenotification.php",
            data:{},
            })
            .done(function(data){
            location.reload();
                })
                .fail(function(){
                alert("Oops!!");
            });
        };
    </script>
	<!-- BEGIN: Main Menu-->
	
    <div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
      <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" style="padding-top: 9px;">
      
		  <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="fa fa-home"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
          </li>
            <li class="has-sub"><a href="#"><i class="fa fa-users"></i><span class="menu-title" data-i18n="Appointment">Staff</span></a>
            <ul class="menu-content" style="">
              <li class="<?php if ($first_part=="Staff_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Staff_Master.php"><i></i><span data-i18n="Add Staff">Add Staff</span></a>
              </li>
              <li class="<?php if ($first_part=="AllStaffList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="AllStaffList.php"><i></i><span data-i18n="View Staff">View Staff</span></a>
              </li>
            </ul>
          </li>
          <li class="nav-item has-sub"><a href="#"><i class="fa fa-user-circle"></i><span class="menu-title" >Channel Partner</span></a>
            <ul class="menu-content" style="">
              <li class="<?php if ($first_part=="ChannelPartner_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="ChannelPartner_Master.php"><i></i><span>Add Channel Partner</span></a></li>
              <li class="<?php if ($first_part=="AllChannelPartner.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="AllChannelPartner.php"><i></i><span>View Channel Partner</span></a></li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="TelecallerData.php" || $first_part=="TelecallerDataList.php" || $first_part=="TelecallerUploadedExcel.php" || $first_part=="cpexceldata.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-phone-square"></i><span class="menu-title" >Telecaller Data</span></a>
            <ul class="menu-content">
                <li class="<?php if ($first_part=="TelecallerData.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerData.php"><i></i><span>Telecaller Data Upload</span></a></li>
                <li class="<?php if ($first_part=="TelecallerDataList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerDataList.php"><i></i><span>Telecaller Data List</span></a></li>
                <li class="<?php if ($first_part=="TelecallerUploadedExcel.php" || $first_part=="cpexceldata.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerUploadedExcel.php"><i></i><span>Telecaller Uploaded Excel</span></a></li>
            </ul>
          </li>
          <!--<li class="<?php if ($first_part=="RecepationList.php") {echo "active"; } else  {echo "noactive";}?>"><a href="RecepationList.php"><i class="fa fa-file-text"></i><span class="menu-title" data-i18n="Appointment">Reception List</span></a></li>-->
          <!--<li class="<?php if ($first_part=="ClosingManagerList.php") {echo "active"; } else  {echo "noactive";}?>"><a href="ClosingManagerList.php"><i class="fa fa-file-text"></i><span class="menu-title" data-i18n="Appointment">Clossing Manager List</span></a></li>-->
            <li class=" nav-item <?php if ($first_part=="Bookingform.php" || $first_part=="BookingList.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" >Booking</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="Bookingform.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Bookingform.php"><i></i><span>Booking Form</span></a>
              </li>
              <li class="<?php if ($first_part=="BookingList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="BookingList.php"><i></i><span>Booking List</span></a>
              </li>
            </ul>
          </li>
            <li class=" nav-item <?php if ($first_part=="inventorymanage.php" || $first_part=="inventoryreport.php" || $first_part=="Upload_inv.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" >Inventory</span></a>
            <ul class="menu-content">
                <li class="<?php if ($first_part=="Upload_inv.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Upload_inv.php"><i></i><span>Add Inventory</span></a>
                </li>
                <li class="<?php if ($first_part=="inventorymanage.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="inventorymanage.php"><i></i><span>Inventory Management</span></a>
                </li>
                <li class="<?php if ($first_part=="inventoryreport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="inventoryreport.php"><i></i><span>Inventory Report</span></a>
                </li>
            </ul>
          </li>
            
            <li class=" nav-item <?php if ($first_part=="recereport.php" || $first_part=="closereport.php" || $first_part=="followupvisitor.php" || $first_part=="cpreport.php" || $first_part=="telereport.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" >Staff Report</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="recereport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="recereport.php"><i></i><span>Reception Report</span></a>
              </li>
              <li class="<?php if ($first_part=="closereport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="closereport.php"><i></i><span>Closing Report</span></a>
              </li>
              <li class="<?php if ($first_part=="followupvisitor.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="followupvisitor.php"><i></i><span>Closing Followup Report</span></a>
              </li>
              <li class="<?php if ($first_part=="cpreport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="cpreport.php"><i></i><span>Sourcing Report</span></a>
              </li>
              <li class="<?php if ($first_part=="telereport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="telereport.php"><i></i><span>Telecaller Report</span></a>
              </li>
              <!--<li class="<?php if ($first_part=="DetailsReport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="DetailsReport.php"><i></i><span>Details Report</span></a>-->
              <!--</li>-->
              <!--<li class="<?php if ($first_part=="BookingReport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="BookingReport.php"><i></i><span>Booking Report</span></a>-->
              <!--</li>-->
            </ul>
          </li>
            
        </ul>
      </div>
    </div>
    <!-- END: Main Menu-->