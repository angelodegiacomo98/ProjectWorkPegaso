<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='d'){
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
$userrow = $database->query("select * from doctor where docemail='$useremail'");
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["docid"];
$username=$userfetch["docname"];
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/animations.css">  
    <link rel="stylesheet" href="../css/main.css">  
    <link rel="stylesheet" href="../css/admin.css">
    <link rel="stylesheet" href="../css/modals.css">
        
    <title>Programmazione</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
</style>
</head>
<body>
 <div class="container">
        <?php $current_page = 'schedule'; $docname = $username; $docemail = $useremail; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php
                date_default_timezone_set('Europe/Rome');
                $today = date('Y-m-d');
                $list110 = $database->query("select * from schedule where docid=$userid;");
            ?>
            <div class="page-header">
                <h1 class="page-title">Le Mie Sessioni</h1>
                <div class="date-badge">
                    <div class="date-icon">
                        <img src="../img/icons/session.svg" alt="">
                    </div>
                    <div>
                        <p class="date-label">Data Odierna</p>
                        <p class="date-value"><?php echo formatDateItalian($today, 'medium'); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="search-card">
                <h2>Filtra per Data</h2>
                <form action="" method="post" class="search-form">
                    <input type="date" name="sheduledate" class="search-input" style="max-width:300px;">
                    <button type="submit" name="filter" class="search-btn">Filtra</button>
                </form>
            </div>
            
            <div class="content-card">
                <h3 class="section-title">Le Mie Sessioni <span class="count-badge"><?php echo $list110->num_rows; ?></span></h3>
            </div>
                
                <?php

                $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid where doctor.docid=$userid ";
                    if($_POST){
                        //print_r($_POST);
                        $sqlpt1="";
                        if(!empty($_POST["sheduledate"])){
                            $sheduledate=$_POST["sheduledate"];
                            $sqlmain.=" and schedule.scheduledate='$sheduledate' ";
                        }

                    }

                ?>
                  
                <div class="content-table-wrapper">
                        <div class="abc scroll" style="width:100%;">
                        <table width="100%" class="sub-table scrolldown" border="0" style="table-layout:fixed;">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    
                                
                                Titolo Sessione
                                
                                </th>
                                
                                
                                <th class="table-headin">
                                    
                                    Data e Ora Programmata
                                    
                                </th>
                                <th class="table-headin">
                                    
                                Numero Massimo Prenotazioni
                                    
                                </th>
                                
                                <th class="table-headin">
                                    
                                    Azioni
                                    
                                </tr>
                        </thead>
                        <tbody>
                        
                            <?php

                                
                                $result= $database->query($sqlmain);

                                if($result->num_rows==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="../img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Non abbiamo trovato nulla con le parole chiave inserite!</p>
                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutte le Sessioni &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $scheduleid=$row["scheduleid"];
                                    $title=$row["title"];
                                    $docname=$row["docname"];
                                    $scheduledate=$row["scheduledate"];
                                    $scheduletime=$row["scheduletime"];
                                    $nop=$row["nop"];
                                    echo '<tr>
                                        <td data-label="Titolo Sessione"> &nbsp;'.
                                        substr($title,0,30)
                                        .'</td>
                                        
                                        <td data-label="Data e Ora" style="text-align:center;">
                                            '.formatDateItalian($scheduledate, 'short').' '.substr($scheduletime,0,5).'
                                        </td>
                                        <td data-label="Max Prenotazioni" style="text-align:center;">
                                            '.$nop.'
                                        </td>

                                        <td>
                                        <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;">
                                        <a href="?action=view&id='.$scheduleid.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Visualizza</button></a>
                                        <a href="?action=drop&id='.$scheduleid.'&name='.$title.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;">Annulla</button></a>
                                        </div>
                                        </td>
                                    </tr>';
                                    
                                }
                            }
                                 
                            ?>
 
                            </tbody>

                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>
    <?php
    
    if($_GET){
        $id=$_GET["id"];
        $action=$_GET["action"];
        if($action=='drop'){
            $nameget=$_GET["name"];
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="schedule.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--danger">
                                <span>⚠️</span>
                            </div>
                            <h2 class="modal__title">Elimina Sessione</h2>
                        </div>
                        <p class="modal__text">Sei sicuro di voler eliminare questa sessione?<br><strong>'.substr($nameget,0,40).'</strong></p>
                        <div class="modal__footer">
                            <a href="schedule.php" class="modal-btn modal-btn--secondary">Annulla</a>
                            <a href="delete-session.php?id='.$id.'" class="modal-btn modal-btn--danger">Elimina</a>
                        </div>
                    </div>
                </div>
            </div>
            '; 
        }elseif($action=='view'){
            $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid  where  schedule.scheduleid=$id";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $docname=$row["docname"];
            $scheduleid=$row["scheduleid"];
            $title=$row["title"];
            $scheduledate=$row["scheduledate"];
            $scheduletime=$row["scheduletime"];
            $nop=$row['nop'];

            $sqlmain12= "select * from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.scheduleid=$id;";
            $result12= $database->query($sqlmain12);
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--lg">
                    <div class="modal__body">
                        <a class="modal__close" href="schedule.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--success">
                                <span>📋</span>
                            </div>
                            <h2 class="modal__title">Dettagli Sessione</h2>
                        </div>
                        
                        <div class="info-card" style="background:#f8fafc;border-radius:12px;padding:20px;margin-bottom:20px;">
                            <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                                <div style="padding:10px 0;border-bottom:1px solid #e2e8f0;">
                                    <span style="font-size:13px;color:#64748b;display:block;margin-bottom:4px;">Titolo Sessione:</span>
                                    <span style="font-size:15px;color:#1e293b;font-weight:600;">'.$title.'</span>
                                </div>
                                <div style="padding:10px 0;border-bottom:1px solid #e2e8f0;">
                                    <span style="font-size:13px;color:#64748b;display:block;margin-bottom:4px;">Medico:</span>
                                    <span style="font-size:15px;color:#1e293b;font-weight:600;">'.$docname.'</span>
                                </div>
                                <div style="padding:10px 0;border-bottom:1px solid #e2e8f0;">
                                    <span style="font-size:13px;color:#64748b;display:block;margin-bottom:4px;">Data Programmata:</span>
                                    <span style="font-size:15px;color:#1e293b;font-weight:600;">'.formatDateItalian($scheduledate, 'full').'</span>
                                </div>
                                <div style="padding:10px 0;border-bottom:1px solid #e2e8f0;">
                                    <span style="font-size:13px;color:#64748b;display:block;margin-bottom:4px;">Ora:</span>
                                    <span style="font-size:15px;color:#1e293b;font-weight:600;">'.substr($scheduletime,0,5).'</span>
                                </div>
                            </div>
                            <div style="margin-top:15px;padding:15px;background:#D1FAE5;border-radius:8px;text-align:center;">
                                <span style="font-size:13px;color:#059669;">Pazienti Registrati:</span>
                                <span style="font-size:20px;color:#059669;font-weight:700;margin-left:10px;">'.$result12->num_rows.'/'.$nop.'</span>
                            </div>
                        </div>
                        
                        <h3 style="margin:15px 0 10px;font-size:15px;color:#1e293b;font-weight:600;">Elenco Pazienti Prenotati</h3>
                        <div style="max-height:200px;overflow-y:auto;border:1px solid #e2e8f0;border-radius:8px;">
                        <table width="100%" class="sub-table" border="0" style="table-layout:fixed;font-size:13px;">
                        <thead>
                        <tr style="background:#f1f5f9;">   
                            <th class="table-headin" style="padding:10px;font-size:12px;">ID</th>
                            <th class="table-headin" style="padding:10px;font-size:12px;">Nome Paziente</th>
                            <th class="table-headin" style="padding:10px;font-size:12px;">N. App.</th>
                            <th class="table-headin" style="padding:10px;font-size:12px;">Telefono</th>
                        </tr>
                        </thead>
                        <tbody>';
                                 
                
                
                                         
                $result= $database->query($sqlmain12);
                
                if($result->num_rows==0){
                    echo '<tr>
                        <td colspan="4" style="text-align:center;padding:30px;color:#64748b;">
                            Nessun paziente registrato per questa sessione
                        </td>
                    </tr>';
                } else {
                    for ($x=0; $x<$result->num_rows; $x++){
                        $row=$result->fetch_assoc();
                        $apponum=$row["apponum"];
                        $pid=$row["pid"];
                        $pname=$row["pname"];
                        $ptel=$row["ptel"];
                        
                        echo '<tr style="text-align:center;">
                            <td style="padding:12px;">'.$pid.'</td>
                            <td style="padding:12px;font-weight:600;">'.htmlspecialchars($pname).'</td>
                            <td style="padding:12px;font-size:18px;font-weight:600;color:#10B981;">'.$apponum.'</td>
                            <td style="padding:12px;">'.$ptel.'</td>
                        </tr>';
                    }
                }
                
                echo '</tbody>
                        </table>
                        </div>
                        
                        <div class="modal__footer">
                            <a href="schedule.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        }
    };

    ?>
    </div>

</body>
</html>