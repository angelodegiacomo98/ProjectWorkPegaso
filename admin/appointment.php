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
        
    <title>Appuntamenti</title>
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
        <?php $current_page = 'appointment'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php
                date_default_timezone_set('Europe/Rome');
                $today = date('Y-m-d');
                $list110 = $database->query("select * from appointment;");
            ?>
            <div class="page-header">
                <h1 class="page-title">Gestione Appuntamenti</h1>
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
                <h2>Filtra Appuntamenti</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca paziente..." style="flex:1;">
                    <input type="date" name="sheduledate" class="search-input" style="flex:1;">
                    <select name="docid" class="search-input" style="flex:1;">
                        <option value="">Tutti i medici</option>
                        <?php 
                            $list11 = $database->query("select * from doctor order by docname asc;");
                            for ($y=0;$y<$list11->num_rows;$y++){
                                $row00=$list11->fetch_assoc();
                                echo "<option value='".$row00["docid"]."'>".$row00["docname"]."</option>";
                            };
                        ?>
                    </select>
                    <button type="submit" name="filter" class="search-btn">Filtra</button>
                </form>
            </div>
            
            <div class="content-card" style="margin-bottom:15px;">
                <h3 class="section-title" style="margin:0;">Tutti gli Appuntamenti <span class="count-badge"><?php echo $list110->num_rows; ?></span></h3>
            </div>
                
                <?php
                    if($_POST){
                        $conditions = [];
                        
                        if(!empty($_POST["search"]) && trim($_POST["search"]) !== ''){
                            $keyword = strtolower(trim($_POST["search"]));
                            $conditions[] = "LOWER(patient.pname) LIKE '%$keyword%'";
                        }
                        
                        if(!empty($_POST["sheduledate"])){
                            $sheduledate = $_POST["sheduledate"];
                            $conditions[] = "schedule.scheduledate='$sheduledate'";
                        }

                        if(!empty($_POST["docid"])){
                            $docid = $_POST["docid"];
                            $conditions[] = "doctor.docid=$docid";
                        }
                        
                        $sqlmain = "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid";
                        
                        if(count($conditions) > 0){
                            $sqlmain .= " WHERE " . implode(" AND ", $conditions);
                        }
                        $sqlmain .= " order by schedule.scheduledate desc";
                    }else{
                        $sqlmain = "select appointment.appoid,schedule.scheduleid,schedule.title,doctor.docname,patient.pname,schedule.scheduledate,schedule.scheduletime,appointment.apponum,appointment.appodate from schedule inner join appointment on schedule.scheduleid=appointment.scheduleid inner join patient on patient.pid=appointment.pid inner join doctor on schedule.docid=doctor.docid order by schedule.scheduledate desc";
                    }



                ?>
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" style="table-layout:fixed;" border="0">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    Nome Paziente
                                </th>
                                <th class="table-headin">
                                    
                                    Numero Appuntamento
                                    
                                </th>
                               
                                
                                <th class="table-headin">
                                    Medico
                                </th>
                                <th class="table-headin">
                                    
                                
                                    Titolo Sessione
                                    
                                    </th>
                                
                                <th class="table-headin" style="font-size:10px">
                                    
                                    Data e Ora Sessione
                                    
                                </th>
                                
                                <th class="table-headin">
                                    
                                    Data Appuntamento
                                    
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
                                    <td colspan="7">
                                    <br><br><br><br>
                                    <center>
                                    <img src="../img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Non abbiamo trovato nulla con le parole chiave inserite!</p>
                                    <a class="non-style-link" href="appointment.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutti gli Appuntamenti &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $appoid=$row["appoid"];
                                    $scheduleid=$row["scheduleid"];
                                    $title=$row["title"];
                                    $docname=$row["docname"];
                                    $scheduledate=$row["scheduledate"];
                                    $scheduletime=$row["scheduletime"];
                                    $pname=$row["pname"];
                                    $apponum=$row["apponum"];
                                    $appodate=$row["appodate"];
                                    echo '<tr >
                                        <td data-label="Paziente" style="font-weight:600;"> &nbsp;'.
                                        
                                        substr($pname,0,25)
                                        .'</td >
                                        <td data-label="N. Appuntamento" style="text-align:center;font-size:20px;font-weight:500; color: var(--btnnicetext);">
                                        '.$apponum.'
                                        
                                        </td>
                                        <td data-label="Medico">
                                        '.substr($docname,0,25).'
                                        </td>
                                        <td data-label="Sessione">
                                        '.substr($title,0,15).'
                                        </td>
                                        <td data-label="Data Sessione" style="text-align:center;font-size:12px;">
                                            '.formatDateItalian($scheduledate, 'short').' '.substr($scheduletime,0,5).'
                                        </td>
                                        
                                        <td data-label="Data Appuntamento" style="text-align:center;">
                                            '.formatDateItalian($appodate, 'short').'
                                        </td>

                                        <td>
                                        <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;">
                                       <a href="?action=drop&id='.$appoid.'&name='.$pname.'&session='.$title.'&apponum='.$apponum.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;">Annulla</button></a>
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
        if($action=='add-session'){

            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    
                    
                        <a class="close" href="schedule.php">&times;</a> 
                        <div style="display: flex;justify-content: center;">
                        <div class="abc">
                        <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                        <tr>
                                <td class="label-td" colspan="2">'.
                                   ""
                                
                                .'</td>
                            </tr>

                            <tr>
                                <td>
                                    <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Aggiungi Nuova Sessione.</p><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                <form action="add-session.php" method="POST" class="add-new-form">
                                    <label for="title" class="form-label">Titolo Sessione: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="text" name="title" class="input-text" placeholder="Nome di questa Sessione" required><br>
                                </td>
                            </tr>
                            <tr>
                                
                                <td class="label-td" colspan="2">
                                    <label for="docid" class="form-label">Seleziona Medico: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <select name="docid" id="" class="box" >
                                    <option value="" disabled selected hidden>Scegli un medico dalla lista</option><br/>';
                                        
        
                                        $list11 = $database->query("select  * from  doctor;");
        
                                        for ($y=0;$y<$list11->num_rows;$y++){
                                            $row00=$list11->fetch_assoc();
                                            $sn=$row00["docname"];
                                            $id00=$row00["docid"];
                                            echo "<option value=".$id00.">$sn</option><br/>";
                                        };
        
        
        
                                        
                        echo     '       </select><br><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="nop" class="form-label">Numero Pazienti/Posti Disponibili: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="number" name="nop" class="input-text" min="0"  placeholder="Il numero finale di appuntamenti per questa sessione dipende da questo numero" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="date" class="form-label">Data Sessione: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="date" name="date" class="input-text" min="'.date('Y-m-d').'" required><br>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <label for="time" class="form-label">Orario: </label>
                                </td>
                            </tr>
                            <tr>
                                <td class="label-td" colspan="2">
                                    <input type="time" name="time" class="input-text" placeholder="Orario" required><br>
                                </td>
                            </tr>
                           
                            <tr>
                                <td colspan="2">
                                    <input type="reset" value="Reimposta" class="login-btn btn-primary-soft btn" >&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                                
                                    <input type="submit" value="Salva Sessione" class="login-btn btn-primary btn" name="shedulesubmit">
                                </td>
                
                            </tr>
                           
                            </form>
                            </tr>
                        </table>
                        </div>
                        </div>
                    </center>
                    <br><br>
            </div>
            </div>
            ';
        }elseif($action=='session-added'){
            $titleget=$_GET["title"];
            echo '
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                    <br><br>
                        <h2>Sessione Programmata.</h2>
                        <a class="close" href="schedule.php">&times;</a>
                        <div class="content">
                        '.substr($titleget,0,40).' è stata programmata.<br><br>
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        
                        <a href="schedule.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;OK&nbsp;&nbsp;</font></button></a>
                        <br><br><br><br>
                        </div>
                    </center>
            </div>
            </div>
            ';
        }elseif($action=='drop'){
            $nameget=$_GET["name"];
            $session=$_GET["session"];
            $apponum=$_GET["apponum"];
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="appointment.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--danger">
                                <span>⚠️</span>
                            </div>
                            <h2 class="modal__title">Annulla Appuntamento</h2>
                        </div>
                        <p class="modal__text">Sei sicuro di voler annullare questo appuntamento?</p>
                        <div class="info-card" style="margin: 16px 0;">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--blue">👤</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Paziente</span>
                                    <span class="info-row__value">'.substr($nameget,0,40).'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">#️⃣</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Numero Appuntamento</span>
                                    <span class="info-row__value">'.substr($apponum,0,40).'</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal__footer">
                            <a href="appointment.php" class="modal-btn modal-btn--secondary">Annulla</a>
                            <a href="delete-appointment.php?id='.$id.'" class="modal-btn modal-btn--danger">Conferma</a>
                        </div>
                    </div>
                </div>
            </div>
            '; 
        }elseif($action=='view'){
            $sqlmain= "select * from doctor where docid='$id'";
            $result= $database->query($sqlmain);
            $row=$result->fetch_assoc();
            $name=$row["docname"];
            $email=$row["docemail"];
            $spe=$row["specialties"];
            
            $spcil_res= $database->query("select sname from specialties where id='$spe'");
            $spcil_array= $spcil_res->fetch_assoc();
            $spcil_name=$spcil_array["sname"];
            $nic=$row['docnic'];
            $tele=$row['doctel'];
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--md">
                    <div class="modal__body">
                        <a class="modal__close" href="appointment.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <span>'.strtoupper(substr($name,0,1)).'</span>
                            </div>
                            <h2 class="modal__title">'.$name.'</h2>
                            <p class="modal__subtitle">Profilo Medico</p>
                        </div>
                        <div class="info-card">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--blue">✉️</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Email</span>
                                    <span class="info-row__value">'.$email.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">📞</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Telefono</span>
                                    <span class="info-row__value">'.$tele.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--yellow">🪪</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Codice Fiscale</span>
                                    <span class="info-row__value">'.$nic.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--purple">🩺</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Specializzazione</span>
                                    <span class="info-row__value">'.$spcil_name.'</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal__footer">
                            <a href="appointment.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';  
    }
}

    ?>
    </div>

</body>
</html>
