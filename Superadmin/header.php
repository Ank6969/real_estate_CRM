<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
    include("../db.php");
    $sessionprojectid = $_SESSION['project_id'];
    $id=$_SESSION['username'];
    $staff_id=$_SESSION['staff_id'];

    $query="SELECT * FROM `Staff` WHERE staff_id='$staff_id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
    {
        $fname=$row1['fullname'];
        $staffimage=$row1['staff_image'];
    }
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    // $logoimage = "../app-assets/images/realgrow_logo.png";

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
				    if(strnoti){
				   }
				   else
				   {
				    $('#notificationtab').append('<h6 style=\"font-size:11px; text-align-last:end; margin:10px 10px -12px 0px;\">'+date1+' / '+time1+'</h6><div class=\"media\" onclick=\"delette('+notiiid+')\" style=\"cursor:pointer;\"><div class=\"media-left\"><i class=\"fa fa-check icon-bg-circle bg-cyan mr-0\"></i></div><div class=\"media-body\"><h6 class=\"media-heading success\">'+message1+'</h6><p class=\"notification-text font-small-3\" style=\"color:#000000de\"><b>'+name21+' '+name1+'</b><br></p></div></div>');
                    
				    $("#create").prepend('<input type=\"hidden\" id=\"notipen'+notiiid+'\" value=\"'+notiiid+'\" >');
				}
			}
        }
    };
    xhttp.open("GET", "notification.php?pid=<?php echo $sessionprojectid ?>", true);
    xhttp.send();
    },5000);
</script>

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
                                  //image: 'https://avpride.in/Admin/uploads/logo/avlogo.png',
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
    },5000);
</script>
<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light navbar-shadow info" style="background-color:#cbcfd8;">
      <div class="navbar-wrapper">
        <div class="navbar-header">
         <ul class="nav navbar-nav flex-row" style="justify-content: center;">
            <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
            <li class="nav-item"><a class="navbar-brand" style="padding:0px"><img class="" alt="logo" src="<?= $logoimage ?>" style="max-width:100%;height:62px;padding-top:5px"></a></li>
            <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i class="fa fa-ellipsis-v"></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount1"></span></a></li>
          </ul>
        </div>
        <div class="navbar-container content">
          <div class="collapse navbar-collapse" id="navbar-mobile">
            <ul class="nav navbar-nav mr-auto float-left">
              <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs" style="display:none" href="#"><i class="ft-menu"></i></a></li>
              <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
            </ul>
            <ul class="nav navbar-nav float-right">
              <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon ft-bell" ></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount"></span></a>
                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                     <li class="dropdown-menu-header">
                    <h6 class="dropdown-header m-0"><span class="grey darken-2">Notifications</span></h6>
                  </li>
                 <li class="scrollable-container media-list w-100" id="notificationtab" style="margin-top: 20px;"></li>
                  <li class="dropdown-menu-footer"><a class="dropdown-item text-muted text-center" href="#" onclick="deletethis();">Read all notifications</a></li>
                </ul>
              </li><div id="create" style="display:none"></div>
                
              <li class="dropdown dropdown-user nav-item"><a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown"><span class="mr-1 user-name text-bold-700">Super Admin</span><span class="avatar avatar-online"><?php  if($photo == "") {echo '<img src="../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$photo.'" alt="avatar" style="height:36px;width:36px;">';}?></span></a>
                <div class="dropdown-menu dropdown-menu-right">
               
                <a class="dropdown-item" href="Edit_profile.php"><i class="fa fa-pencil"></i>Edit Profile</a>
                 <a class="dropdown-item" href="../logout.php"><i class="ft-power"></i> Logout</a>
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
                url: '../changesession.php',
                data: 'project=' + value,
                dataType: 'json',
                success: function (data) {
                }
            });
            window.location.reload();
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
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
	    <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="fa fa-home"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
         </li>
          <li class=" nav-item <?php if ($first_part=="Assign_Project.php" || $first_part=="Project_Master.php" || $first_part=="AllProject.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-building-o"></i><span class="menu-title" data-i18n="Doctors">Project</span></a>
            <ul class="menu-content">
                <li class="<?php if ($first_part=="Project_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Project_Master.php"><i></i><span>Add Project</span></a>
                </li>
                <li class="<?php if ($first_part=="Assign_Project.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Assign_Project.php"><i></i><span>Assign Project</span></a>
                </li>
                <!--<li class="<?php if ($first_part=="AllProject.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="AllProject.php"><i></i><span>View Project</span></a>-->
                <!--</li>-->
            </ul>
          </li>
         <li class=" nav-item <?php if ($first_part=="Staff_Master.php" || $first_part=="AllStaffList.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-users"></i><span class="menu-title" data-i18n="Doctors">Staff</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="Staff_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Staff_Master.php"><i></i><span>Add Staff</span></a>
              </li>
              <li class="<?php if ($first_part=="AllStaffList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="AllStaffList.php"><i></i><span>View Staff</span></a>
              </li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="ChannelPartner_Master.php" || $first_part=="AllChannelPartner.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-user-circle"></i><span class="menu-title" data-i18n="Doctors">Channel Partner</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="ChannelPartner_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="ChannelPartner_Master.php"><i></i><span>Add Channel Partner</span></a></li>
              <li class="<?php if ($first_part=="AllChannelPartner.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="AllChannelPartner.php"><i></i><span>View Channel Partner</span></a></li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="TelecallerData.php" || $first_part=="TelecallerDataList.php" || $first_part=="TelecallerUploadedExcel.php" || $first_part=="cpexceldata.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-phone-square"></i><span class="menu-title" data-i18n="Doctors">Telecaller Data</span></a>
            <ul class="menu-content">
                <li class="<?php if ($first_part=="TelecallerData.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerData.php"><i></i><span>Telecaller Data Upload</span></a></li>
                <li class="<?php if ($first_part=="TelecallerDataList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerDataList.php"><i></i><span>Telecaller Data List</span></a></li>
                <li class="<?php if ($first_part=="TelecallerUploadedExcel.php" || $first_part=="cpexceldata.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerUploadedExcel.php"><i></i><span>Telecaller Uploaded Excel</span></a></li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="Bookingform.php" || $first_part=="BookingList.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" data-i18n="Doctors">Booking</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="Bookingform.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Bookingform.php"><i></i><span>Booking Form</span></a>
              </li>
              <li class="<?php if ($first_part=="BookingList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="BookingList.php"><i></i><span>Booking List</span></a>
              </li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="inventorymanage.php" || $first_part=="inventoryreport.php" || $first_part=="Upload_inv.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" data-i18n="Doctors">Inventory</span></a>
            <ul class="menu-content">
                <li class="<?php if ($first_part=="Upload_inv.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Upload_inv.php"><i></i><span>Add Inventory</span></a>
                </li>
                <li class="<?php if ($first_part=="inventorymanage.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="inventorymanage.php"><i></i><span>Inventory Management</span></a>
                </li>
                <li class="<?php if ($first_part=="inventoryreport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="inventoryreport.php"><i></i><span>Inventory Report</span></a>
                </li>
            </ul>
          </li>
            
            <li class=" nav-item <?php if ($first_part=="recereport.php" || $first_part=="closereport.php" || $first_part=="cpreport.php" || $first_part=="telereport.php" || $first_part=="followupvisitor.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" data-i18n="Doctors">Staff Report</span></a>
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
          <li class="<?php if ($first_part=="leads.php") {echo "active"; } else  {echo "noactive";}?>"><a href="leads.php"><i class="fa fa-bullhorn"></i><span class="menu-title" data-i18n="Appointment">Leads</span></a>
         </li>
        </ul>
      </div>
    </div>
    <!-- END: Main Menu-->