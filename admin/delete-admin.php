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

if($_GET && isset($_GET["email"])){
    $email = urldecode($_GET["email"]);
    
    if($email == $_SESSION["user"]){
        header("location: admins.php?error=self");
        exit();
    }
    
    $database->query("DELETE FROM admin WHERE aemail='$email'");
    $database->query("DELETE FROM webuser WHERE email='$email'");
    
    header("location: admins.php");
    exit();
}

header("location: admins.php");
exit();
?>
