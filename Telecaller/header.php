<?php
session_start();
if(empty($_SESSION['username']))
{
header("location:../index.php");
}
include("../db.php");

$id=$_SESSION['username'];
?>
<?php
    $query="SELECT * FROM `Staff` WHERE username='$id'";
    $result=mysqli_query($con,$query);
        while($row1=mysqli_fetch_array($result))
        {    
        $fname=$row1['fullname'];
        $teleimage=$row1['image'];
    }
    
    $query1="SELECT * FROM `logo`";
    $result1=mysqli_query($con,$query1);
        while($row2=mysqli_fetch_array($result1))
        {
        $logoimage=$row2['image'];
    }
?>

<?php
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

<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light bg-danger navbar-shadow">
      <div class="navbar-wrapper">
        <div class="navbar-header">
          <ul class="nav navbar-nav flex-row" style="justify-content:center;">
            <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
            <li class="nav-item"><a class="navbar-brand" style="padding:0px"><img class="" alt="modern admin logo" src="<?= $logoimage ?>" style="max-width:100%;height:70px;padding-top:5px">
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
            
              <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown" id="livetime" style="font-weight:bold" ></a></li>
              
              <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon ft-bell" ></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount"></span></a>
                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                  <li class="dropdown-menu-header">
                    <h6 class="dropdown-header m-0"><span class="grey darken-2">Notifications</span></h6><span class="notification-tag badge badge-danger float-right m-0" id="notificount1"></span>
                  </li>
                 <li class="scrollable-container media-list w-100" id="test">
                     </li>
                  <li class="dropdown-menu-footer"><a class="dropdown-item text-muted text-center" href="#" onclick="deletethis();">Read all notifications</a></li>
                </ul>
              </li><div id="createhidden" style="display:none"></div>
           
              <li class="dropdown dropdown-user nav-item"><a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown"><span class="mr-1 user-name text-bold-700"><?php echo $fname ?> <sub>(Telecaller)</sub></span><span class="avatar avatar-online"><?php  if($teleimage == "") {echo '<img src="../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$teleimage.'" alt="avatar" style="height:36px;width:36px;">';}?></span></a>
                <div class="dropdown-menu dropdown-menu-right"><!--<a class="dropdown-item" href="Profile.php?id=<?php echo $_GET['id'] ?>"><i class="ft-user"></i> My Profile  </a>-->
               <a class="dropdown-item" href="Edit_profile.php"><i class="ft-user"></i>My Profile</a>
                <a class="dropdown-item" href="../index.php?uid=<?php echo $_SESSION['uid'] ?>"><i class="ft-power"></i> Logout</a>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </nav>
    <!-- END: Header-->


    <div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow " data-scroll-to-active="true">
      <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
          <!--<li class=""><a href="dashboard.php?id=<?php echo $_GET['id'] ?>"><i class="fa fa-home"></i><span class="menu-title">Dashboard</span></a>
          </li>
          <li class=" navigation-header"><span data-i18n="Professional">Professional</span><i class="fa fa-ellipsis-h" data-toggle="tooltip" data-placement="right" data-original-title="Professional"></i>
          </li>-->
         <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="fa fa-home"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
          </li>
          <li class="<?php if ($first_part=="tagging.php") {echo "active"; } else  {echo "noactive";}?>"><a href="tagging.php"><i class="fa fa-user-plus"></i><span class="menu-title" data-i18n="Appointment">Tagging Form</span></a>
          </li>
          <li class="<?php if ($first_part=="telecaller.php") {echo "active"; } else  {echo "noactive";}?>"><a href="telecaller.php"><i class="fa fa-user-plus"></i><span class="menu-title" data-i18n="Appointment">Telecaller Data</span></a>
          </li>
          <li class="<?php if ($first_part=="newvisitor.php" || $first_part=="novisited.php" || $first_part=="interested_list.php" || $first_part=="booking_list.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-list-alt"></i><span class="menu-title" data-i18n="Appointment">MY Visitor List</span></a>

             <ul class="menu-content">
             <li class="<?php if ($first_part=="Allvisitor.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="Allvisitor.php"><i></i><span data-i18n="Invoice Summary">All client's</span></a>
              </li>
              <li class="<?php if ($first_part=="newvisitor.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="newvisitor.php"><i></i><span data-i18n="Invoice Summary">Visited List</span></a>
              </li>
              <li class="<?php if ($first_part=="novisited.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="novisited.php"><i></i><span data-i18n="Invoice Template">Not Visited List</span></a>
              </li>
              <li class="<?php if ($first_part=="interested_list.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="interested_list.php"><i></i><span data-i18n="Invoice List">Interested List</span></a>
              </li>
              <!--  <li class="<?php if ($first_part=="booking_list.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="booking_list.php"><i></i><span data-i18n="Invoice List">Booking List</span></a>-->
              <!--</li>-->
            </ul>
          </li>
          
           <li class="<?php if ($first_part=="Edit_profile.php") {echo "active"; } else  {echo "noactive";}?>"><a href="Edit_profile.php"><i class="fa fa-pencil"></i><span class="menu-title" data-i18n="Appointment">My Profile</span></a>
          </li>
           <li class=""><a href="../index.php"><i class="ft-power"></i><span class="menu-title" data-i18n="Appointment">Logout</span></a>
          </li>
        </ul>
      </div>
    </div>

    <!-- END: Main Menu-->
