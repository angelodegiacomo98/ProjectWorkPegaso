<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
        exit();
    }
}else{
    header("location: ../login.php");
    exit();
}

include("../connection.php");

if($_POST){
    $old_email = $_POST["old_email"];
    $aemail = $_POST["aemail"];
    $apassword = $_POST["apassword"];
    
    if(!empty($apassword)){
        $stmt = $database->prepare("UPDATE admin SET aemail=?, apassword=? WHERE aemail=?");
        $stmt->bind_param("sss", $aemail, $apassword, $old_email);
        $stmt->execute();
        
        $stmt2 = $database->prepare("UPDATE webuser SET email=?, password=? WHERE email=?");
        $stmt2->bind_param("sss", $aemail, $apassword, $old_email);
        $stmt2->execute();
    } else {
        $stmt = $database->prepare("UPDATE admin SET aemail=? WHERE aemail=?");
        $stmt->bind_param("ss", $aemail, $old_email);
        $stmt->execute();
        
        $stmt2 = $database->prepare("UPDATE webuser SET email=? WHERE email=?");
        $stmt2->bind_param("ss", $aemail, $old_email);
        $stmt2->execute();
    }
    
    if($old_email == $_SESSION["user"]){
        $_SESSION["user"] = $aemail;
    }
    
    header("location: admins.php");
    exit();
}

header("location: admins.php");
exit();
?>
