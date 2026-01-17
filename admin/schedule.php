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
        <?php $current_page = 'schedule'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php
                date_default_timezone_set('Europe/Rome');
                $today = date('Y-m-d');
                $list110 = $database->query("select * from schedule;");
            ?>
            <div class="page-header">
                <h1 class="page-title">Gestione Programmazione</h1>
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
                <h2>Filtra Sessioni</h2>
                <form action="" method="post" class="search-form">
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
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
                    <h3 class="section-title" style="margin:0;">Tutte le Sessioni <span class="count-badge"><?php echo $list110->num_rows; ?></span></h3>
                    <a href="?action=add-session&id=none&error=0" class="login-btn btn-primary btn" style="padding:12px 24px;display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <img src="../img/icons/add.svg" alt="" style="width:18px;height:18px;filter:brightness(0) invert(1);">
                        Aggiungi Sessione
                    </a>
                </div>
            </div>
                
                <?php
                    if($_POST){
                        //print_r($_POST);
                        $sqlpt1="";
                        if(!empty($_POST["sheduledate"])){
                            $sheduledate=$_POST["sheduledate"];
                            $sqlpt1=" schedule.scheduledate='$sheduledate' ";
                        }


                        $sqlpt2="";
                        if(!empty($_POST["docid"])){
                            $docid=$_POST["docid"];
                            $sqlpt2=" doctor.docid=$docid ";
                        }
                        //echo $sqlpt2;
                        //echo $sqlpt1;
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid ";
                        $sqllist=array($sqlpt1,$sqlpt2);
                        $sqlkeywords=array(" where "," and ");
                        $key2=0;
                        foreach($sqllist as $key){

                            if(!empty($key)){
                                $sqlmain.=$sqlkeywords[$key2].$key;
                                $key2++;
                            };
                        };
                        //echo $sqlmain;

                        
                        
                        //
                    }else{
                        $sqlmain= "select schedule.scheduleid,schedule.title,doctor.docname,schedule.scheduledate,schedule.scheduletime,schedule.nop from schedule inner join doctor on schedule.docid=doctor.docid  order by schedule.scheduledate desc";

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
                                    
                                
                                Titolo Sessione
                                
                                </th>
                                
                                <th class="table-headin">
                                    Medico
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
                                        <td data-label="Medico">
                                        '.substr($docname,0,20).'
                                        </td>
                                        <td data-label="Data e Ora" style="text-align:center;">
                                            '.formatDateItalian($scheduledate, 'short').' '.substr($scheduletime,0,5).'
                                        </td>
                                        <td data-label="Max Prenotazioni" style="text-align:center;">
                                            '.$nop.'
                                        </td>

                                        <td>
                                        <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;">
                                        <a href="?action=view&id='.$scheduleid.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Visualizza</button></a>
                                       <a href="?action=drop&id='.$scheduleid.'&name='.$title.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;">Rimuovi</button></a>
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
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--md">
                    <div class="modal__body">
                        <a class="modal__close" href="schedule.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--success">
                                <span>📅</span>
                            </div>
                            <h2 class="modal__title">Aggiungi Nuova Sessione</h2>
                            <p class="modal__subtitle">Compila i campi per programmare una nuova sessione</p>
                        </div>
                        <form action="add-session.php" method="POST">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label for="title" class="form-label">Titolo Sessione</label>
                                    <input type="text" name="title" class="form-input" placeholder="Nome di questa Sessione" required>
                                </div>
                                <div class="form-field">
                                    <label for="docid" class="form-label">Seleziona Medico</label>
                                    <select name="docid" class="form-input form-select" required>
                                        <option value="" disabled selected hidden>Scegli un medico dalla lista</option>';
                                        
                                        $list11 = $database->query("select * from doctor order by docname asc;");
        
                                        for ($y=0;$y<$list11->num_rows;$y++){
                                            $row00=$list11->fetch_assoc();
                                            $sn=$row00["docname"];
                                            $id00=$row00["docid"];
                                            echo "<option value=\"".$id00."\">".$sn."</option>";
                                        };

                        echo '          </select>
                                </div>
                                <div class="form-field">
                                    <label for="nop" class="form-label">Numero Pazienti/Posti Disponibili</label>
                                    <input type="number" name="nop" class="form-input" min="0" placeholder="Numero massimo di appuntamenti" required>
                                </div>
                                <div class="form-grid form-grid--2cols">
                                    <div class="form-field">
                                        <label for="date" class="form-label">Data Sessione</label>
                                        <input type="date" name="date" class="form-input" min="'.date('Y-m-d').'" required>
                                    </div>
                                    <div class="form-field">
                                        <label for="time" class="form-label">Orario</label>
                                        <input type="time" name="time" class="form-input" required>
                                    </div>
                                </div>
                            </div>
                            <div class="modal__footer">
                                <button type="reset" class="modal-btn modal-btn--secondary">Reimposta</button>
                                <button type="submit" name="shedulesubmit" class="modal-btn modal-btn--primary">Salva Sessione</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            ';
        }elseif($action=='session-added'){
            $titleget=$_GET["title"];
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="schedule.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--success">
                                <span>✓</span>
                            </div>
                            <h2 class="modal__title">Sessione Programmata</h2>
                        </div>
                        <p class="modal__text"><strong>'.htmlspecialchars(substr($titleget,0,40)).'</strong> è stata programmata con successo!</p>
                        <div class="modal__footer">
                            <a href="schedule.php" class="modal-btn modal-btn--primary">OK</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        }elseif($action=='drop'){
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
                        <p class="modal__text">Sei sicuro di voler eliminare la sessione<br><strong>'.htmlspecialchars(substr($nameget,0,40)).'</strong>?</p>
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
                            <p class="modal__subtitle">Informazioni sulla sessione programmata</p>
                        </div>
                        <div class="info-card">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--blue">📝</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Titolo Sessione</span>
                                    <span class="info-row__value">'.htmlspecialchars($title).'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">👨‍⚕️</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Medico</span>
                                    <span class="info-row__value">'.htmlspecialchars($docname).'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--yellow">📅</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Data Programmata</span>
                                    <span class="info-row__value">'.formatDateItalian($scheduledate, 'full').'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--purple">🕐</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Orario Programmato</span>
                                    <span class="info-row__value">'.$scheduletime.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--pink">👥</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Pazienti Registrati</span>
                                    <span class="info-row__value">'.$result12->num_rows.'/'.$nop.' posti occupati</span>
                                </div>
                            </div>
                        </div>';
                        
                        $result= $database->query($sqlmain12);

                        if($result->num_rows > 0){
                            echo '
                            <p class="modal__text" style="text-align:left;margin-bottom:10px;"><strong>Lista Pazienti:</strong></p>
                            <div class="abc scroll" style="max-height:200px;overflow-y:auto;">
                                <table width="100%" class="sub-table scrolldown" border="0">
                                    <thead>
                                        <tr>
                                            <th class="table-headin">ID Paziente</th>
                                            <th class="table-headin">Nome Paziente</th>
                                            <th class="table-headin">N° Appuntamento</th>
                                            <th class="table-headin">Telefono</th>
                                        </tr>
                                    </thead>
                                    <tbody>';
                                    
                                    for ($x=0; $x<$result->num_rows; $x++){
                                        $row=$result->fetch_assoc();
                                        $apponum=$row["apponum"];
                                        $pid=$row["pid"];
                                        $pname=$row["pname"];
                                        $ptel=$row["ptel"];
                                        
                                        echo '<tr style="text-align:center;">
                                            <td>'.htmlspecialchars(substr($pid,0,15)).'</td>
                                            <td style="font-weight:600;">'.htmlspecialchars(substr($pname,0,25)).'</td>
                                            <td style="font-size:18px;font-weight:500;color:var(--btnnicetext);">'.$apponum.'</td>
                                            <td>'.htmlspecialchars(substr($ptel,0,25)).'</td>
                                        </tr>';
                                    }
                                    
                            echo '      </tbody>
                                </table>
                            </div>';
                        } else {
                            echo '<p class="modal__text">Nessun paziente registrato per questa sessione.</p>';
                        }
                        
                        echo '
                        <div class="modal__footer">
                            <a href="schedule.php" class="modal-btn modal-btn--primary">Chiudi</a>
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
