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
                <select name="project" id="project" style="padding:5px 15px; border-radius:10px;border-color: white;"  onchange="update_session_value(this.value)">
                <?php
                    $sql="SELECT a.project_id, a.project_name, a.project_logo FROM Project a INNER JOIN Assign_Project b ON a.project_id=b.project_id WHERE FIND_IN_SET($staff_id,Account) AND a.status='1'";
                    $result1=mysqli_query($con,$sql);
                    while($row2=mysqli_fetch_array($result1)) {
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
                
                <!--<li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon ft-bell" ></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount"></span></a>
                    <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                         <li class="dropdown-menu-header">
                        <h6 class="dropdown-header m-0"><span class="grey darken-2">Notifications</span></h6>
                      </li>
                     <li class="scrollable-container media-list w-100" id="notificationtab" style="margin-top: 20px;"></li>
                      <li class="dropdown-menu-footer"><a class="dropdown-item text-muted text-center" href="#" onclick="deletethis();">Read all notifications</a></li>
                    </ul>
                </li><div id="create" style="display:none"></div>-->
                    
                <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
                <li class="dropdown dropdown-user nav-item" style=" padding: 0.2rem 2rem; line-height: 0px;">
                    <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                      <span class="mr-1 user-name text-bold-700" style="text-transform: capitalize;"><?php echo $fname ?> <sub>(Account)</sub></span>
                      <span class="avatar avatar-online"><?php if($staffimage == "") {echo '<img src="../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$staffimage.'" alt="avatar" style="height:36px;width:36px;">';}?></span>
                    </a>
                <div class="dropdown-menu dropdown-menu-right">
                <!--<a class="dropdown-item" href="Edit_profile.php"><i class="fa fa-pencil"></i>Edit Profile</a>-->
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
	<!-- BEGIN: Main Menu-->
	
    <div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
      <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation" style="padding-top: 9px;">
            
		    <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="fa fa-home"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
            </li>
            <li class=" nav-item <?php if ($first_part=="inventorymanage.php" || $first_part=="inventoryreport.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="fa fa-bar-chart-o"></i><span class="menu-title" >Inventory</span></a>
                <ul class="menu-content">
                    <li class="<?php if ($first_part=="inventorymanage.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="inventorymanage.php"><i></i><span>Inventory Management</span></a>
                    </li>
                    <li class="<?php if ($first_part=="inventoryreport.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="inventoryreport.php"><i></i><span>Inventory Report</span></a>
                    </li>
                </ul>
            </li>
            <li class="<?php if ($first_part=="createnoc.php") {echo "active"; } else  {echo "noactive";}?>"><a href="createnoc.php"><i class="fa fa-file-o"></i><span class="menu-title" data-i18n="Appointment">Create NOC</span></a>
            </li>
            <li class="<?php if ($first_part=="createdd.php") {echo "active"; } else  {echo "noactive";}?>"><a href="createdd.php"><i class="fa fa-file-o"></i><span class="menu-title" data-i18n="Appointment">Create DD</span></a>
            </li>
        </ul>
      </div>
    </div>
    <!-- END: Main Menu-->