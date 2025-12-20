<?php
include("../db.php");

class AjaxValid {
    
    private $con;
    
    public function __construct($con) {
        $this->con = $con;
    }
    
    function formValidate() {
        
        $return = array();
        
        if (!isset($_POST['id2'])) {
            echo json_encode([]);
            exit;
        }
        
        $id2 = $_POST['id2'];
        
        $sql1 = "SELECT a.*, b.project_name FROM inventery a LEFT JOIN Project b ON a.building = b.project_id WHERE a.building = ?";
        
        $stmt1 = $this->con->prepare($sql1);
        $stmt1->bind_param("i", $id2);
        $stmt1->execute();
        
        $result1 = $stmt1->get_result();
        
        while ($row = $result1->fetch_assoc()) {
            $return[] = $row;
        }
        
        $stmt1->close();
        return json_encode($return);
    }
}

$ajaxValid1 = new AjaxValid($con);
echo $ajaxValid1->formValidate();