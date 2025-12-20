<?php
$staff_id=$_SESSION['staff_id'];
include('../db.php');
$query="SELECT * FROM `Staff` WHERE staff_id='$staff_id'";
    $result=mysqli_query($con,$query);
    while($row1=mysqli_fetch_array($result))
        {    
        $sname=$row1['fullname'];
        //$staff_id=$row1['staff_id'];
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
<style>
    sub {
        bottom: -1.25em;
        margin-left: -70px;
    }
    option{
        border-radius: 20px!important;
        color: black !important;
        font-weight: 600!important;
        background: white !important;
    }
    .swal2-popup {
        font-family: 'Poppins', sans-serif;
    }
    div:where(.swal2-container) div:where(.swal2-popup){
        width:20em!important;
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
				    //var mobile1= myObj1.pendingnotification[i].mobile;
				    
				    var strnoti = ((document.getElementById('notipen'+notiiid)||{}).value)||"";
				    if(strnoti){ }
				    else
				    {
				    $('#notificationtab').append('<h6 style=\"font-size:11px; text-align-last:end; margin:10px 10px -12px 0px;\">'+date1+' / '+time1+'</h6><div class=\"media\" onclick=\"delette('+notiiid+')\" style=\"cursor:pointer;\"><div class=\"media-left\"><i class=\"fa fa-check icon-bg-circle bg-cyan mr-0\"></i></div><div class=\"media-body\"><h6 class=\"media-heading success\">New Customer Allocated</h6><p class=\"notification-text font-small-3\" style=\"color:#000000de\"><b>'+name21+' '+name1+'</b></p></div></div>');
				    //$('#notificationtab').append('<div class=\"media\" onclick=\"update('+custid+');xyz('+custid+')\" style=\"cursor:pointer;\"><div class=\"align-self-center\"><i class=\"fa fa-check design\"></i></div><div class=\"media-body\"><h6 class=\"media-heading success\">New Customer Allocated to You</h6><h6 class=\"media-heading font-small-3 text-muted\"><b>'+name21+' '+name1+'</b></h6><h6 class=\"media-heading font-small-3 text-muted\"></h6><h6 style="font-size:11px; text-align-last:end;">'+date1+' / '+time1+'</h6></div></div>');
				    $("#create").prepend('<input type=\"hidden\" id=\"notipen'+notiiid+'\" value=\"'+notiiid+'\" >');
				}
			}
        }
    };
    xhttp.open("GET", "notification1.php?pid=<?php echo $sessionprojectid ?>&cid=<?php echo $staff_id ?>", true);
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
                            body: myObj2.pendingnotification[i].notify_msg,
                            icon: '<?= $logoimage ?>',
                            // icon: 'https://avpride.in/Admin/uploads/logo/avlogo.png',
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
    xhttp.open("GET", "notification.php?pid=<?php echo $sessionprojectid ?>&cid=<?php echo $staff_id ?>", true);
    xhttp.send();

    },1000);
</script>

<!-- BEGIN: Header-->
    <nav class="header-navbar navbar-expand-md navbar navbar-with-menu navbar-without-dd-arrow fixed-top navbar-semi-light bg-info navbar-shadow" style="background-color: rgb(203 207 216)!important;color:rgb(50 61 81)!important">
      <div class="navbar-wrapper">
        <div class="navbar-header">
          <ul class="nav navbar-nav flex-row" style="justify-content: center;">
            <li class="nav-item mobile-menu d-md-none mr-auto"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu font-large-1"></i></a></li>
            <li class="nav-item"><a class="navbar-brand" style="padding:0px"><img src="<?= $logoimage ?>" style="max-width:100%;height:62px;padding-top:5px"></a></li>
            <li class="nav-item d-md-none"><a class="nav-link open-navbar-container" data-toggle="collapse" data-target="#navbar-mobile">
                <i class="fa fa-ellipsis-v"></i><span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount1"></span></a>
            </li>
          </ul>
        </div>
        <div class="navbar-container content">
          <div class="collapse navbar-collapse" id="navbar-mobile">
            <ul class="nav navbar-nav mr-auto float-left">
              <li class="nav-item d-none d-md-block"><a class="nav-link nav-menu-main menu-toggle hidden-xs" href="#"><i class="ft-menu"></i></a></li>
            </ul>
            <ul class="nav navbar-nav float-right">
                <li class="dropdown dropdown-language nav-item" style="align-self:center;">
                <?php
                    $sql="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id  WHERE LOCATE($staff_id,Closing_Manager) AND Project.status='1'";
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
                       $project_image=$row2['project_logo'];
                   }else{
                  echo '<option value="'.$project_id.'" >'.$project_name.'</option>';}
                  }
                  ?>
                </select>
              </li>
              
              <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown" id="livetime" style="font-weight:bold" ></a></li>
              
              <li class="dropdown dropdown-notification nav-item"><a class="nav-link nav-link-label" href="#" data-toggle="dropdown"><i class="ficon ft-bell" ></i>
              <span class="badge badge-pill badge-danger badge-up badge-glow" id="notificount"></span></a>
                <ul class="dropdown-menu dropdown-menu-media dropdown-menu-right">
                  <li class="dropdown-menu-header"><h6 class="dropdown-header m-0"><span class="grey darken-2">Notifications</span></h6></li>
                 <li class="scrollable-container media-list w-100" id="notificationtab" style="margin-top: 20px;"></li>
                  <li class="dropdown-menu-footer"><a class="dropdown-item text-muted text-center" href="#" onclick="deletethis(<?=$staff_id?>);">Read all notifications</a></li>
                </ul>
              </li><div id="create" style="display:none"></div>
                <li class="nav-item d-none d-lg-block"><a class="nav-link nav-link-expand" href="#"><i class="ficon ft-maximize"></i></a></li>
              <li class="dropdown dropdown-user nav-item">
                  <a class="dropdown-toggle nav-link dropdown-user-link" href="#" data-toggle="dropdown">
                      <span class="mr-1 user-name text-bold-700"><?php echo $sname ?><sub>(Closing Manager)</sub></span>
                      <span class="avatar avatar-online"><?php  if($staffimage == "") {echo '<img src="../../uploads/nophoto.png" alt="avatar" style="height:36px;width:36px;">';}else{echo '<img src="'.$staffimage.'" alt="avatar" style="height:36px;width:36px;">';}?></span>
                  </a>
                <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item" href="Edit_profile.php"><i class="ft-user"></i>My Profile</a>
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
        function deletethis(proid){
                $.ajax({
                type: "POST",
                url: "deletenotification.php",
                data:{proid:proid},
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
		  <li class="<?php if ($first_part=="dashboard.php") {echo "active"; } else  {echo "noactive";}?>"><a href="dashboard.php"><i class="bi bi-house-gear"></i><span class="menu-title" data-i18n="Appointment">Dashboard</span></a>
          </li>
          <li class="<?php if ($first_part=="allvisiotrslist.php") {echo "active"; } else  {echo "noactive";}?>"><a href="allvisiotrslist.php"><i class="bi bi-people"></i><span class="menu-title" data-i18n="Appointment">All Visited</span></a>
          </li>
          <!--<li class=" nav-item <?php if ($first_part=="newvisitor.php" || $first_part=="revisitor.php" || $first_part=="cp_visitor.php" || $first_part=="tele_visitor.php") {echo "open"; } else  {echo "";}?>"><a href="#"><i class="bi bi-people"></i><span class="menu-title" data-i18n="Doctors">Visitor List</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="newvisitor.php") {echo "active"; } else {echo "noactive";}?>"><a class="menu-item" href="newvisitor.php"><i></i><span>New Visitor</span></a>
              </li>
              <li class="<?php if ($first_part=="revisitor.php") {echo "active"; } else {echo "noactive";}?>"><a class="menu-item" href="revisitor.php"><i></i><span>Re-Visitor</span></a>
              </li>
              <li class="<?php if ($first_part=="cp_visitor.php") {echo "active"; } else {echo "noactive";}?>"><a class="menu-item" href="cp_visitor.php"><i></i><span>CP-Visitor</span></a>
              </li>
              <li class="<?php if ($first_part=="tele_visitor.php") {echo "active"; } else {echo "noactive";}?>"><a class="menu-item" href="tele_visitor.php"><i></i><span>Tele-Visitor</span></a>
              </li>
            </ul>
          </li>-->
          <li class=" nav-item <?php if ($first_part=="visitorform.php" || $first_part=="visitorformlist.php") {echo "open"; } else {echo "";}?>"><a href="#"><i class="bi bi-people"></i><span class="menu-title" data-i18n="Doctors">My Visitor</span></a>
            <ul class="menu-content">
              <li class="<?php if ($first_part=="visitorform.php") {echo "active"; } else {echo "noactive";}?>"><a class="menu-item" href="visitorform.php"><i></i><span>Visitor Entry</span></a>
              </li>
              <li class="<?php if ($first_part=="visitorformlist.php") {echo "active"; } else {echo "noactive";}?>"><a class="menu-item" href="visitorformlist.php"><i></i><span>My Visitor List</span></a>
              </li>
            </ul>
          </li>
          <li class="<?php if ($first_part=="Bookingform.php") {echo "active"; } else {echo "noactive";}?>"><a href="Bookingform.php"><i class="fa fa-file-text"></i><span class="menu-title" data-i18n="Appointment">Booking Form</span></a>
          </li>
          <li class="<?php if ($first_part=="BookingList.php") {echo "active"; } else {echo "noactive";}?>"><a href="BookingList.php"><i class="fa fa-file-text"></i><span class="menu-title" data-i18n="Appointment">Booked Visitor List</span></a>
          </li>
          <li class="<?php if ($first_part=="Edit_profile.php") {echo "active"; } else {echo "noactive";}?>"><a href="Edit_profile.php"><i class="fa fa-pencil"></i><span class="menu-title" data-i18n="Appointment">My Profile</span></a>
          </li>
          <li class=""><a onclick="logout()"><i class="ft-power"></i><span class="menu-title" data-i18n="Appointment">Logout</span></a>
          </li>
        </ul>
      </div>
    </div>
    <!-- END: Main Menu-->