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

    <title>Impostazioni</title>
    <style>
        .dashbord-tables{
            animation: transitionIn-Y-over 0.5s;
        }
        .filter-container{
            animation: transitionIn-X  0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
    </style>
    
    
</head>
<body>
    <div class="container">
        <?php $current_page = 'settings'; $docname = $username; $docemail = $useremail; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php 
                date_default_timezone_set('Europe/Rome');
                $today = date('Y-m-d');
            ?>
            <div class="page-header">
                <h1 class="page-title">Impostazioni</h1>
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
            
            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                <tr style="display:none;">
                    <td colspan="4"></td>
                </tr>
                <tr>
                    <td colspan="4">
                        
                        <center>
                        <table class="filter-container" style="border: none;" border="0">
                            <tr>
                                <td colspan="4">
                                    <p style="font-size: 20px">&nbsp;</p>
                                </td>
                            </tr>
                            <tr>
                                <td style="width: 25%;">
                                    <a href="?action=edit&id=<?php echo $userid ?>&error=0" class="non-style-link">
                                    <div  class="dashboard-items setting-tabs"  style="padding:20px;margin:auto;width:95%;display: flex">
                                        <div class="btn-icon-back dashboard-icons-setting" style="background-image: url('../img/icons/doctors-hover.svg');"></div>
                                        <div>
                                                <div class="h1-dashboard">
                                                    Impostazioni Account  &nbsp;

                                                </div><br>
                                                <div class="h3-dashboard" style="font-size: 15px;">
                                                    Modifica i Dettagli del tuo Account e Cambia Password
                                                </div>
                                        </div>
                                                
                                    </div>
                                    </a>
                                </td>
                                
                                
                            </tr>
                            <tr>
                                <td colspan="4">
                                    <p style="font-size: 5px">&nbsp;</p>
                                </td>
                            </tr>
                            <tr>
                            <td style="width: 25%;">
                                    <a href="?action=view&id=<?php echo $userid ?>" class="non-style-link">
                                    <div  class="dashboard-items setting-tabs"  style="padding:20px;margin:auto;width:95%;display: flex;">
                                        <div class="btn-icon-back dashboard-icons-setting " style="background-image: url('../img/icons/view-iceblue.svg');"></div>
                                        <div>
                                                <div class="h1-dashboard" >
                                                    Visualizza Dettagli Account
                                                    
                                                </div><br>
                                                <div class="h3-dashboard"  style="font-size: 15px;">
                                                    Visualizza le Informazioni Personali del tuo Account
                                                </div>
                                        </div>
                                                
                                    </div>
                                    </a>
                                </td>
                                
                            </tr>
                        </table>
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
        if($action=='view'){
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
                        <a class="modal__close" href="settings.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <span>'.strtoupper(substr($name,0,1)).'</span>
                            </div>
                            <h2 class="modal__title">'.$name.'</h2>
                            <p class="modal__subtitle">Il tuo profilo</p>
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
                                <div class="info-row__icon info-row__icon--green">🪪</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Codice Fiscale</span>
                                    <span class="info-row__value">'.$nic.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--yellow">📞</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Telefono</span>
                                    <span class="info-row__value">'.$tele.'</span>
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
                            <a href="settings.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        }elseif($action=='edit'){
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

            $error_1=$_GET["error"];
            $errorlist= array(
                '1'=>'<p class="modal__text" style="color:#ef4444;">Esiste già un account per questo indirizzo Email.</p>',
                '2'=>'<p class="modal__text" style="color:#ef4444;">Errore di conferma Password! Riconferma la Password</p>',
                '3'=>'',
                '4'=>'',
                '0'=>'',
            );

            if($error_1!='4'){
                echo '
                <div id="popup1" class="modal-overlay">
                    <div class="modal modal--lg">
                        <div class="modal__body">
                            <a class="modal__close" href="settings.php">&times;</a>
                            <div class="modal__header">
                                <div class="modal__icon">
                                    <span>✏️</span>
                                </div>
                                <h2 class="modal__title">Modifica Account</h2>
                                <p class="modal__subtitle">ID Medico: '.$id.'</p>
                            </div>
                            '.$errorlist[$error_1].'
                            <form action="edit-doc.php" method="POST">
                                <input type="hidden" value="'.$id.'" name="id00">
                                <input type="hidden" name="oldemail" value="'.$email.'">
                                <div class="form-grid">
                                    <div class="form-field">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" value="'.$email.'" required class="form-input" placeholder="Indirizzo Email">
                                    </div>
                                </div>
                                <div class="form-grid form-grid--2cols">
                                    <div class="form-field">
                                        <label class="form-label">Nome</label>
                                        <input type="text" name="name" value="'.$name.'" required class="form-input" placeholder="Nome Medico">
                                    </div>
                                    <div class="form-field">
                                        <label class="form-label">Codice Fiscale</label>
                                        <input type="text" name="nic" value="'.$nic.'" required class="form-input" placeholder="Codice Fiscale">
                                    </div>
                                </div>
                                <div class="form-grid form-grid--2cols">
                                    <div class="form-field">
                                        <label class="form-label">Telefono</label>
                                        <input type="tel" name="Tele" value="'.$tele.'" required class="form-input" placeholder="Numero di Telefono">
                                    </div>
                                    <div class="form-field">
                                        <label class="form-label">Specializzazione (Attuale: '.$spcil_name.')</label>
                                        <select name="spec" class="form-input form-select">';
                                            $list11 = $database->query("select * from specialties;");
                                            for ($y=0;$y<$list11->num_rows;$y++){
                                                $row00=$list11->fetch_assoc();
                                                $sn=$row00["sname"];
                                                $id00=$row00["id"];
                                                $selected = ($id00 == $spe) ? 'selected' : '';
                                                echo "<option value=\"".$id00."\" ".$selected.">".$sn."</option>";
                                            };
                echo '                      </select>
                                    </div>
                                </div>
                                <div class="form-grid form-grid--2cols">
                                    <div class="form-field">
                                        <label class="form-label">Nuova Password</label>
                                        <input type="password" name="password" required class="form-input" placeholder="Nuova Password">
                                    </div>
                                    <div class="form-field">
                                        <label class="form-label">Conferma Password</label>
                                        <input type="password" name="cpassword" required class="form-input" placeholder="Conferma Password">
                                    </div>
                                </div>
                                <div class="modal__footer">
                                    <a href="settings.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                    <input type="reset" value="Reimposta" class="modal-btn modal-btn--secondary">
                                    <input type="submit" value="Salva" class="modal-btn modal-btn--primary">
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                ';
            }else{
                echo '
                <div id="popup1" class="modal-overlay">
                    <div class="modal modal--sm">
                        <div class="modal__body">
                            <a class="modal__close" href="settings.php">&times;</a>
                            <div class="modal__header">
                                <div class="modal__icon modal__icon--success">
                                    <span>✓</span>
                                </div>
                                <h2 class="modal__title">Aggiornamento Riuscito!</h2>
                                <p class="modal__subtitle">Le modifiche sono state salvate</p>
                            </div>
                            <p class="modal__text">
                                I tuoi dati e la password sono stati aggiornati con successo.
                            </p>
                            <div class="modal__footer">
                                <a href="settings.php" class="modal-btn modal-btn--primary">OK</a>
                            </div>
                        </div>
                    </div>
                </div>
                ';
            }
        }
    };

?>
</body>
</html>
