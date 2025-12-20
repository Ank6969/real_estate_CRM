<?php
session_start();
//include('session_user.php');
if(isset($_POST['submit'])){
	$uname = $_POST ['user-name'];
	$password = $_POST ['user-password'];
// 	$uniqueid = $_POST['uniqueid'];
    
//     $_SESSION['uid'] = $uniqueid;
    
    include('db.php');
    
	 $query="SELECT * FROM `Staff` WHERE BINARY username='$uname' AND BINARY password='$password'";
		$result=mysqli_query($con,$query);
		while($row=mysqli_fetch_array($result))
		{
			$id=$row['staff_id'];       
			$username=$row['username'];
			$pass=$row['password'];
			$role = $row['role_id'];
		}
			$_SESSION['username']= $uname;
			$_SESSION['staff_id'] = isset($id) ? $id : '';
		
	    if ($role == '1'){
	        session_start();
            echo "<script type='text/javascript'> window.location.href='Superadmin/dashboard.php';</script>";
        }
        
        else if($role == '2'){
        $sql="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE FIND_IN_SET($id,SiteHead) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
        $result1=mysqli_query($con,$sql);
        while($row2=mysqli_fetch_array($result1))
            { $_SESSION['project_id']=$row2['project_id']; }
			echo "<script type='text/javascript'> window.location.href='SiteHead/dashboard.php?id=1';</script>";
        }
        
        else if($role == '3'){
            $sql="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE FIND_IN_SET($id,Sourcing_Manager) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
            $result1=mysqli_query($con,$sql);
            while($row2=mysqli_fetch_array($result1))
                { $_SESSION['project_id']=$row2['project_id']; }
			echo "<script type='text/javascript'> window.location.href='SourcingManager/dashboard.php?id=1';</script>";
        }
        
        else if($role == '4'){
            $sql2="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE FIND_IN_SET($id,Closing_Manager) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
        $result3=mysqli_query($con,$sql2);
        while($row4=mysqli_fetch_array($result3))
            { $_SESSION['project_id']=$row4['project_id']; }
			echo "<script type='text/javascript'> window.location.href='ClosingManager/dashboard.php?id=1';</script>";
        }
        
		else if($role == '5'){
		     $sql6="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE LOCATE($id,Receptionist) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
        $result6=mysqli_query($con,$sql6);
        while($row6=mysqli_fetch_array($result6))
            { $_SESSION['project_id']=$row6['project_id']; }
			echo "<script type='text/javascript'> window.location.href='Receptionist/dashboard.php?id=1';</script>";
        }
        
        else if($role == '7'){
		     $sql7="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE LOCATE($id,SourceHead) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
        $result7=mysqli_query($con,$sql7);
        while($row7=mysqli_fetch_array($result7))
            { $_SESSION['project_id']=$row7['project_id']; }
			echo "<script type='text/javascript'> window.location.href='SourceHead/dashboard.php?id=1';</script>";
        }
//         else if($role == '8'){
// 		     $sql7="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE LOCATE($id,Telecaller) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
//         $result7=mysqli_query($con,$sql7);
//         while($row7=mysqli_fetch_array($result7))
//                 {
//                   $_SESSION['project_id']=$row7['project_id'];
//                 }
// 			echo "<script type='text/javascript'> window.location.href='Telecaller/dashboard.php';</script>";
//         }
        
        else if($role == '9'){
		     $sql9="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE LOCATE($id,Account) and Project.status='1' order by Assign_Project.assign_project_id DESC Limit 1";
        $result9=mysqli_query($con,$sql9);
        while($row9=mysqli_fetch_array($result9))
            { $_SESSION['project_id']=$row9['project_id']; }
			echo "<script type='text/javascript'> window.location.href='Account/dashboard.php';</script>";
        }
        
		else{
			 $query5="SELECT * FROM `CP_Details` where username='$uname' and password='$password' and status!='0'";
		        $result5=mysqli_query($con,$query5);
			    while($row5=mysqli_fetch_array($result5))
					{
					$sql1="SELECT * FROM Project INNER JOIN Assign_Project ON Project.project_id=Assign_Project.project_id WHERE Project.status='1'";
                    $result2=mysqli_query($con,$sql1);
                        while($row3=mysqli_fetch_array($result2))
                        { $_SESSION['project_id']=$row3['project_id']; }
						echo "<script type='text/javascript'> window.location.href='ChannelPartner/dashboard.php?id=1';</script>";
					}
			 echo "<script type='text/javascript'> window.location.href='index.php?uid=".$_SESSION['uid']."';
            alert ('Invalid username and password');
            </script>";
		}
    }
?>