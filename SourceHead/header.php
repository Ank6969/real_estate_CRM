<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
include("../db.php");
$sessionprojectid = $_SESSION['project_id'];
 $id=$_SESSION['username'];
    
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
            {    
                $fname=$row1['fullname'];
                $staff_id=$row1['staff_id'];
                $unique_id=$row1['unique_id'];
                $staffimage=$row1['staff_image'];
            }
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
    while($row2=mysqli_fetch_array($result1))
    { $logoimage=$row2['image']; }
    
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
    body.vertical-layout.vertical-menu.menu-expanded .main-menu .navigation>a>i:before {
    font-size: 1.6rem;
    }
    sub {
        bottom: -1.25em;
        margin-left: -70px;
    }
</style>
<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light bg-warning navbar-shadow">
      <div class="navbar-wrapper">
        <div class="navbar-header">
          <ul class="nav navbar-nav flex-row" style="justify-content: center;">
            <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
            <li class="nav-item"><a class="navbar-brand" style="padding:0px"><img alt="logo" src="<?= $logoimage ?>" style="max-width:100%;height:62px;padding-top:5px">
                </a></li>
            <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i class="fa fa-ellipsis-v"></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount2"></span></a></li>
          </ul>
        </div>
        <div class="navbar-container content">
          <div class="collapse navbar-collapse" id="navbar-mobile">
            <ul class="nav navbar-nav mr-auto float-left">
              <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs" style="display:none" href="#"><i class="ft-menu"></i></a></li>
              <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
            
            </ul>
            <ul class="nav navbar-nav float-right">
             <!-- <li class="dropdown dropdown-language nav-item"><a class="dropdown-toggle nav-link" id="dropdown-flag" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="flag-icon flag-icon-gb"></i><span class="selected-language"></span></a>
                <div class="dropdown-menu" aria-labelledby="dropdown-flag"><a class="dropdown-item" href="#" data-language="en"><i class="flag-icon flag-icon-us"></i> English</a><a class="dropdown-item" href="#" data-language="fr"><i class="flag-icon flag-icon-fr"></i> French</a><a class="dropdown-item" href="#" data-language="pt"><i class="flag-icon flag-icon-pt"></i> Portuguese</a><a class="dropdown-item" href="#" data-language="de"><i class="flag-icon flag-icon-de"></i> German</a></div>
              </li>-->
              <li class="dropdown dropdown-language nav-item" style="align-self:center;">
                  <?php
                    $sql="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE FIND_IN_SET($staff_id,SourceHead) AND Project.status='1' AND Assign_Project.status='1'";
                    //echo $sql;
                    $result1=mysqli_query($con,$sql);
                ?>
                <select name="project" id="project"  style="padding:5px 15px; border-radius:10px;" onchange="update_session_value(this.value)">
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
                ?>
                
                </select>
              </li>
              
              <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown" id="livetime" style="font-weight:bold" ></a></li>
              
              <!--<li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon ft-bell" ></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount"></span></a>-->
              <!--  <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">-->
              <!--    <li class="dropdown-menu-header">-->
              <!--      <h6 class="dropdown-header m-0"><span class="grey darken-2">Notifications</span></h6><span class="notification-tag badge badge-danger float-right m-0" id="notificount1"></span>-->
              <!--    </li>-->
              <!--   <li class="scrollable-container media-list w-100" id="test">-->
              <!--       </li>-->
              <!--    <li class="dropdown-menu-footer"><a class="dropdown-item text-muted text-center" href="#" onclick="deletethis();">Read all notifications</a></li>-->
              <!--  </ul>-->
              <!--</li><div id="createhidden" style="display:none"></div>-->
            
              <li class="dropdown dropdown-user nav-item"><a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown"><span class="mr-1 user-name text-bold-700"><?php echo $fname ?><sub>(Source Head)</sub></span><span class="avatar avatar-online"><?php  if($staffimage == "") {echo '<img src="../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$staffimage.'" alt="avatar" style="height:36px;width:36px;">';}?><i></i></span></a>
                <div class="dropdown-menu dropdown-menu-right"><!--<a class="dropdown-item" href="Profile.php?id=<?php echo $_GET['id'] ?>"><i class="ft-user"></i> My Profile  </a>-->
                <a class="dropdown-item" href="Edit_profile.php"><i class="ft-user"></i>My Profile</a><a class="dropdown-item" href="../index.php?uid=<?php echo $_SESSION['uid'] ?>"><i class="ft-power"></i> Logout</a>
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
            success: function (data) {
            }
        });
        window.location.reload();
    }

</script>
		<script type="text/javascript">
   function deletethis(){
            $.ajax({
            type: "POST",
            url: "clearnotifi.php",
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

    <div class="main-menu menu-fixed menu-dark menu-accordion    menu-shadow " data-scroll-to-active="true">
      <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
          
		  <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="fa fa-home"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
          </li>
          <li class="<?php if ($first_part=="AllCPMeet.php") {echo "active"; } else  {echo "noactive";}?>"><a href="AllCPMeet.php"><i class="fa fa-user"></i><span class="menu-title" data-i18n="Appointment">All CP Meet</span></a>
          </li>
          <li class="<?php if ($first_part=="AllCPReg.php") {echo "active"; } else  {echo "noactive";}?>"><a href="AllCPReg.php"><i class="fa fa-user"></i><span class="menu-title" data-i18n="Appointment">All CP Registration</span></a>
          </li>
          <!--<li class=" nav-item <?php if ($first_part=="Staff_Master.php" || $first_part=="AllStaffList.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-users"></i><span class="menu-title" data-i18n="Doctors">Tagging</span></a>-->
          <!--  <ul class="menu-content">-->
          <!--    <li class="<?php if ($first_part=="tagging.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="tagging.php"><i></i><span>Tagging Form</span></a>-->
          <!--    </li>-->
          <!--    <li class="<?php if ($first_part=="TaggingList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TaggingList.php"><i></i><span>Tagging List</span></a>-->
          <!--    </li>-->
          <!--  </ul>-->
          <!--</li>-->
          <!--<li class=" nav-item <?php if ($first_part=="CP_Master.php" || $first_part=="CPlist.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-users"></i><span class="menu-title" data-i18n="Doctors">Channel Partner</span></a>-->
          <!--  <ul class="menu-content">-->
          <!--    <li class="<?php if ($first_part=="CP_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CP_Master.php"><i></i><span>Add C.P.</span></a>-->
          <!--    </li>-->
          <!--    <li class="<?php if ($first_part=="CPlist.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CPlist.php"><i></i><span>List Of C.P.</span></a>-->
          <!--    </li>-->
          <!--  </ul>-->
          <!--</li>-->
          <!--<li class="<?php if ($first_part=="CP_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a href="CP_Master.php"><i class="fa fa-user"></i><span class="menu-title" data-i18n="Appointment">Add C.P.</span></a>-->
          <!--</li>-->
          <!--<li class="<?php if ($first_part=="CPlist.php") {echo "active"; } else  {echo "noactive";}?>"><a href="CPlist.php"><i class="fa fa-users"></i><span class="menu-title" data-i18n="Appointment">List Of C.P.</span></a>-->
          <!--</li>-->
		  <!--    <li class="<?php if ($first_part=="Confirmlist.php") {echo "active"; } else  {echo "noactive";}?>"><a href="Confirmlist.php"><i class="fa fa-check-square-o"></i><span class="menu-title" data-i18n="Appointment">Confirm Visit</span></a>-->
    <!--      </li>-->
    <!--      </li>-->
		  <!--    <li  style="padding-bottom: 10px;" class="<?php if ($first_part=="Edit_profile.php") {echo "active"; } else  {echo "noactive";}?>"><a href="Edit_profile.php"><i class="fa fa-pencil"></i><span class="menu-title" data-i18n="Appointment">My Profile</span></a>-->
    <!--      </li>-->
          
		  <!--<a style="padding:12px 30px 12px 24px; line-height:1.8; color:#dcdcdc;" href="#" data-toggle="modal" data-target="#myModal" id="<?= $unique_id ?>" onclick= "ShowQR(id)"><i class="fa fa-qrcode" style="margin-right: 12px;"></i><span class="menu-title" data-i18n="Appointment">My QR Code</span></a>-->
          
         <li class=""><a href="../index.php"><i class="ft-power"></i><span class="menu-title" data-i18n="Appointment">Logout</span></a>
          </li>
          
        </ul>
      </div>
    </div>

    <!-- END: Main Menu-->
