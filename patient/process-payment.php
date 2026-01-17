<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
        header("location: ../login.php");
        exit();
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: ../login.php");
    exit();
}

include("../connection.php");

$stmt = $database->prepare("select * from patient where pemail=?");
$result = $stmt->execute([$useremail]);
$userfetch=$result->fetch_assoc();
$userid= $userfetch["pid"];

if($_GET){
    $id = intval($_GET["id"]);
    $method = $_GET["method"] ?? 'carta';
    
    $methodText = $method == 'carta' ? 'Carta di Credito' : 'Bonifico Bancario';
    
    $checkQuery = $database->query("SELECT * FROM invoice WHERE invoiceid = $id AND pid = $userid AND status != 'pagata'");
    if($checkQuery && $checkQuery->num_rows > 0){
        $today = date('Y-m-d');
        $updateStmt = $database->prepare("UPDATE invoice SET status = 'pagata', payment_date = ?, payment_method = ? WHERE invoiceid = ?");
        $updateStmt->bind_param("ssi", $today, $methodText, $id);
        $updateStmt->execute();
        
        header("location: invoices.php?action=paid");
        exit();
    }
}

header("location: invoices.php");
exit();
?>
