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
    $aemail = $_POST["aemail"];
    $apassword = $_POST["apassword"];
    
    $check = $database->query("SELECT * FROM admin WHERE aemail='$aemail'");
    if($check->num_rows > 0){
        header("location: admins.php?error=exists");
        exit();
    }
    
    $stmt = $database->prepare("INSERT INTO admin (aemail, apassword) VALUES (?, ?)");
    $stmt->bind_param("ss", $aemail, $apassword);
    $stmt->execute();
    
    $stmt2 = $database->prepare("INSERT INTO webuser (email, password, usertype) VALUES (?, ?, 'a')");
    $stmt2->bind_param("ss", $aemail, $apassword);
    $stmt2->execute();
    
    header("location: admins.php");
    exit();
}

header("location: admins.php");
exit();
?>
