<?php

    //learn from w3schools.com

    session_start();

    if(isset($_SESSION["user"])){
        if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
            header("location: ../login.php");
        }else{
            $useremail=$_SESSION["user"];
        }

    }else{
        header("location: ../login.php");
    }
    

    //import database
    include("../connection.php");
    $sqlmain= "select * from patient where pemail=?";
    $stmt = $database->prepare($sqlmain);
    $stmt->bind_param("s",$useremail);
    $stmt->execute();
    $userrow = $stmt->get_result();
    $userfetch=$userrow->fetch_assoc();
    $userid= $userfetch["pid"];
    $username=$userfetch["pname"];


    if($_POST){
        if(isset($_POST["booknow"])){
            $apponum = intval($_POST["apponum"]);
            $scheduleid = intval($_POST["scheduleid"]);
            $date = $_POST["date"];
            
            date_default_timezone_set('Europe/Rome');
            $today = date('Y-m-d');
            
            $checkStmt = $database->prepare("SELECT s.scheduleid, s.scheduledate, s.title, d.docname FROM schedule s INNER JOIN doctor d ON s.docid = d.docid WHERE s.scheduleid = ?");
            $checkStmt->bind_param("i", $scheduleid);
            $checkStmt->execute();
            $checkResult = $checkStmt->get_result();
            $scheduleRow = $checkResult->fetch_assoc();
            
            if(!$scheduleRow || $scheduleRow['scheduledate'] < $today){
                header("location: schedule.php?error=session_expired");
                exit();
            }
            
            $sessionTitle = $scheduleRow['title'];
            $docName = $scheduleRow['docname'];
            
            $insertResult = $database->query("INSERT INTO appointment(pid, apponum, scheduleid, appodate) VALUES ($userid, $apponum, $scheduleid, '$date') RETURNING appoid");
            $insertRow = $insertResult->fetch_assoc();
            $newAppoid = $insertRow['appoid'];
            
            $invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad($newAppoid, 4, '0', STR_PAD_LEFT);
            $invoiceDate = $date;
            $dueDate = date('Y-m-d', strtotime($date . ' +30 days'));
            $amount = 50.00;
            $description = "Visita medica: " . $sessionTitle . " - " . $docName;
            $status = 'non_pagata';
            
            $invoiceStmt = $database->prepare("INSERT INTO invoice (pid, appoid, invoice_number, invoice_date, due_date, amount, description, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $invoiceStmt->bind_param("iisssdss", $userid, $newAppoid, $invoiceNumber, $invoiceDate, $dueDate, $amount, $description, $status);
            $invoiceStmt->execute();
            
            header("location: appointment.php?action=booking-added&id=".$apponum."&titleget=none");
            exit();
        }
    }
 ?>