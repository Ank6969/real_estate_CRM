<?php
session_start();


if( isset($_POST['project']) ) {
    // save values from other page to session
    $_SESSION['project_id'] = $_POST['project'];

}

if( isset($_POST['project1']) ) {
    $_SESSION['project_id'] = $_POST['project1'];
     $_SESSION['staff_id'] = 'All';
    $_SESSION['cpid'] = 'All';
    $_SESSION['customervisit'] = 'All';
    $_SESSION['configur'] = 'All';
    $_SESSION['bookingstatus'] = 'All';
    $_SESSION['preference'] = 'All';
    $_SESSION['resaddress'] = 'All';
    $_SESSION['visit'] = 'All';
    $_SESSION['age'] = 'All';
    $_SESSION['closingid'] = 'All';
}
if( isset($_POST['visit']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['customervisit'] = $_POST['visit'];

}
if( isset($_POST['flat']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['configur'] = $_POST['flat'];

}
if( isset($_POST['location']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['resaddress'] = $_POST['location'];

}
if( isset($_POST['svisit']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['visit'] = $_POST['svisit'];

}
if( isset($_POST['ages']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['age'] = $_POST['ages'];
}

if( isset($_POST['closing']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['closingid'] = $_POST['closing'];

}
if( isset($_POST['source'])) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['fullname'] = $_POST['source'];

}
if( isset($_POST['cp'])) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['cpid'] = $_POST['cp'];

}
if( isset($_POST['sourcemanager'])) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['staff_id'] = $_POST['sourcemanager'];
    $_SESSION['cpid'] = 'All';

}
if( isset($_POST['preference']) ) {
    // save values from other page to session
    // $_SESSION['project_id'] = $_POST['project'];
    $_SESSION['preference'] = $_POST['preference'];

}
if( isset($_POST['book']))  {
      $_SESSION['bookingstatus'] = $_POST['book'];

}
if( isset($_POST['buiname']))  {
      $_SESSION['buildingname'] = $_POST['buiname'];
}
if( isset($_POST['buiwing']))  {
      $_SESSION['buildingwing'] = $_POST['buiwing'];
}

?>