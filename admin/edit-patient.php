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
    $pid = $_POST["pid"];
    $pname = $_POST["pname"];
    $pemail = $_POST["pemail"];
    $ptel = $_POST["ptel"];
    $pnic = $_POST["pnic"];
    $pdob = $_POST["pdob"];
    $paddress = $_POST["paddress"];
    
    $stmt = $database->prepare("UPDATE patient SET pname=?, pemail=?, ptel=?, pnic=?, pdob=?, paddress=? WHERE pid=?");
    $stmt->bind_param("ssssssi", $pname, $pemail, $ptel, $pnic, $pdob, $paddress, $pid);
    $stmt->execute();
    
    $stmt2 = $database->prepare("UPDATE webuser SET email=? WHERE email=(SELECT pemail FROM patient WHERE pid=?)");
    $stmt2->bind_param("si", $pemail, $pid);
    $stmt2->execute();
    
    header("location: patient.php");
    exit();
}

header("location: patient.php");
exit();
?>
