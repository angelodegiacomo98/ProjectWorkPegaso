<?php

    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
            header("location: ../login.php");
            exit();
        }
    }else{
        header("location: ../login.php");
        exit();
    }
    
    
    if($_GET){
        include("../connection.php");
        $id = intval($_GET["id"]);
        
        $paidInvoiceStmt = $database->prepare("UPDATE invoice SET appoid = NULL WHERE appoid = ? AND status = 'pagata'");
        $paidInvoiceStmt->bind_param("i", $id);
        $paidInvoiceStmt->execute();
        
        $deleteInvoiceStmt = $database->prepare("DELETE FROM invoice WHERE appoid = ?");
        $deleteInvoiceStmt->bind_param("i", $id);
        $deleteInvoiceStmt->execute();
        
        $stmt = $database->prepare("DELETE FROM appointment WHERE appoid = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        
        header("location: appointment.php");
        exit();
    }

?>