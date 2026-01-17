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

if($_GET){
    $pid = $_GET["id"];
    
    $patientResult = $database->query("SELECT pemail FROM patient WHERE pid='$pid'");
    $patientData = $patientResult->fetch_assoc();
    $pemail = $patientData['pemail'];
    
    $database->query("DELETE FROM invoice WHERE pid='$pid'");
    
    $database->query("DELETE FROM appointment WHERE pid='$pid'");
    
    $database->query("DELETE FROM patient WHERE pid='$pid'");
    
    $database->query("DELETE FROM webuser WHERE email='$pemail'");
    
    header("location: patient.php");
    exit();
}

header("location: patient.php");
exit();
?>
