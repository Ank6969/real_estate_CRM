<?php
session_start();
if(empty($_SESSION['username'])) { header("location:../index.php"); }
$sessionprojectid = $_SESSION['project_id'];
    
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-DG2iS0ab4OBhYQnIXA8I46rgg78y8f3EZVWiFgPzyDLdR/4W2P8q6kRmIb3p6B3hSPi03MRtIsVXqH6MkFO6+g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
        div.dataTables_wrapper div.dataTables_filter input{
            width:40%;
            border-radius: 15px;
        }
        .buttons-excel {
            padding:0px;
        }
        #DataTables_Table_1_info, #DataTables_Table_0_info, #DataTables_Table_2_info{
            display:none;
        }
        .table.table-xs td{
            padding: 10px 10px 10px 10px;
        }
        th:first-child {
            border-top-left-radius: 10px;
        }
        th:last-child {
            border-top-right-radius: 10px;
        }
        tr:last-child td:first-child {
            border-bottom-left-radius: 10px;
        }
        tr:last-child td:last-child {
            border-bottom-right-radius: 10px;
        }
        div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        background-color: #d3ac2b!important;
      }
      .swal2-styled.swal2-confirm{
        background-color: #d3ac2b!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        border-radius: 1.25em!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-cancel{
        border-radius: 1.25em!important;
      }
      div:where(.swal2-container) button:where(.swal2-styled).swal2-confirm{
        border-radius: 1.25em!important;
      }
      dl li, ol li, ul li {
    line-height: 1.2!important;
    }
    .qr-code {
        width: 160px;
        height: 160px;
        max-width: 200px;
        margin: 10px;
    }
    body.vertical-layout.vertical-menu.menu-expanded .main-menu .navigation>a>i:before {
        font-size: 1.6rem;
    }
    sub {
        bottom: -1.25em;
        margin-left: -70px;
    }
    div:where(.swal2-container) div:where(.swal2-popup){
        width:20em!important;
    }
</style>
<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light bg-warning navbar-shadow">
      <div class="navbar-wrapper">
        <div class="navbar-header">
          <ul class="nav navbar-nav flex-row" style="justify-content: center;">
            <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
            <li class="nav-item"><a class="navbar-brand" style="padding:0px"><img class="" alt="logo" src="<?= $logoimage ?>" style="max-width:100%;height:62px;padding-top:5px"></a></li>
            <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile"><i class="fa fa-ellipsis-v"></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount2"></span></a></li>
          </ul>
        </div>
        <div class="navbar-container content">
          <div class="collapse navbar-collapse" id="navbar-mobile">
            <ul class="nav navbar-nav mr-auto float-left">
              <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs" style="display:none" href="#"><i class="ft-menu"></i></a></li>
            </ul>
            <ul class="nav navbar-nav float-right">
              <li class="dropdown dropdown-language nav-item" style="align-self:center;">
                <select name="project" id="project"  style="padding:5px 15px; border-radius:10px;" onchange="update_session_value(this.value)">
                <?php
                    $sql="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE FIND_IN_SET($staff_id,Sourcing_Manager) AND Project.status='1'";
                    $result1=mysqli_query($con,$sql);
                    while($row2=mysqli_fetch_array($result1)) {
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
              <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
              <li class="dropdown dropdown-user nav-item">
                  <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                      <span class="mr-1 user-name text-bold-700"><?php echo $fname ?><sub>(Sourcing Manager)</sub></span>
                      <span class="avatar avatar-online"><?php  if($staffimage == "") {echo '<img src="../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$staffimage.'" alt="avatar" style="height:36px;width:36px;">';}?><i></i></span>
                  </a>
                <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="Edit_profile.php"><i class="ft-user"></i>My Profile</a><a class="dropdown-item" href="#" onclick="logout()"><i class="ft-power"></i> Logout</a>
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
	
    <script>
        function logout() {
            Swal.fire({
                title: 'LOGOUT?',
                text: 'Are You Sure',
                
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
    
    <div class="main-menu menu-fixed menu-dark menu-accordion menu-shadow" data-scroll-to-active="true">
      <div class="main-menu-content">
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
            
		  <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="bi bi-house-add"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
          </li>
          <li class=" nav-item <?php if ($first_part=="Staff_Master.php" || $first_part=="AllStaffList.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="bi bi-person-add"></i><span class="menu-title" data-i18n="Doctors">Tagging</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="tagging.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="tagging.php"><i></i><span>Tagging Form</span></a>
              </li>
              <li class="<?php if ($first_part=="TaggingList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TaggingList.php"><i></i><span>Tagging List</span></a>
              </li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="CP_Master.php" || $first_part=="CPlist.php" || $first_part=="CP_Excel.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="bi bi-person"></i><span class="menu-title" data-i18n="Doctors">Channel Partner</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="CP_Master.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CP_Master.php"><i></i><span>Add C.P.</span></a>
              </li>
              <li class="<?php if ($first_part=="CP_Excel.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CP_Excel.php"><i></i><span>Add C.P. Excel</span></a>
              </li>
              <li class="<?php if ($first_part=="CPlist.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CPlist.php"><i></i><span>List Of C.P.</span></a>
              </li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="CP_Meet.php" || $first_part=="CPMeetlist.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="bi bi-person-check"></i><span class="menu-title" data-i18n="Doctors">CP Meet</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="CP_Meet.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CP_Meet.php"><i></i><span>C.P. Meet form</span></a>
              </li>
              <li class="<?php if ($first_part=="CPMeetlist.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="CPMeetlist.php"><i></i><span>List Of C.P.</span></a>
              </li>
            </ul>
          </li>
          <li class=" nav-item <?php if ($first_part=="TelecallerData.php" || $first_part=="TelecallerDataList.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="bi bi-telephone-inbound"></i><span class="menu-title" data-i18n="Doctors">Telecaller Data</span></a>
            <ul class="menu-content">
                <li class="<?php if ($first_part=="TelecallerData.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerData.php"><i></i><span>Telecaller Data Upload</span></a></li>
                <li class="<?php if ($first_part=="TelecallerDataList.php") {echo "active"; } else  {echo "noactive";}?>"><a class="menu-item" href="TelecallerDataList.php"><i></i><span>Telecaller Data List</span></a></li>
            </ul>
          </li>
		      <li class="<?php if ($first_part=="Confirmlist.php") {echo "active"; } else  {echo "noactive";}?>"><a href="Confirmlist.php"><i class="bi bi-person-check"></i><span class="menu-title" data-i18n="Appointment">Confirm Visit</span></a>
          </li>
		      <li  style="padding-bottom: 10px;" class="<?php if ($first_part=="Edit_profile.php") {echo "active"; } else  {echo "noactive";}?>"><a href="Edit_profile.php"><i class="bi bi-person-gear"></i><span class="menu-title" data-i18n="Appointment">My Profile</span></a>
          </li>
          
		    <a style="padding:12px 30px 12px 24px; line-height:1.8; color:#dcdcdc;" href="#" data-toggle="modal" data-target="#myModal" id="<?= $unique_id ?>" onclick= "ShowQR(id)"><i class="bi bi-qr-code-scan" style="margin-right: 12px;"></i><span class="menu-title" data-i18n="Appointment">My QR Code</span></a>
          
            <li class=""><a href="#" onclick="logout()"><i class="bi bi-toggles"></i><span class="menu-title" data-i18n="Appointment">Logout</span></a></li>
          
        </ul>
      </div>
    </div>

    <!-- END: Main Menu-->
