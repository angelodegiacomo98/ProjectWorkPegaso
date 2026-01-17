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
$sqlmain= "select * from patient where pemail=?";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param("s",$useremail);
$stmt->execute();
$result = $stmt->get_result();
$userfetch=$result->fetch_assoc();
$userid= $userfetch["pid"];
$username=$userfetch["pname"];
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
        <?php $current_page = 'settings'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php 
                date_default_timezone_set('Europe/Rome');
                $today = date('Y-m-d');
                $patientrow = $database->query("select * from patient;");
                $doctorrow = $database->query("select * from doctor;");
                $appointmentrow = $database->query("select * from appointment where appodate>='$today';");
                $schedulerow = $database->query("select * from schedule where scheduledate='$today';");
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
                                                    Modifica i tuoi Dati Account e Cambia Password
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
                                                    Visualizza le Informazioni Personali del Tuo Account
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
            $sqlmain= "select * from patient where pid=?";
            $stmt = $database->prepare($sqlmain);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row=$result->fetch_assoc();
            $name=$row["pname"];
            $email=$row["pemail"];
            $address=$row["paddress"];
            
           
            $dob=$row["pdob"];
            $nic=$row['pnic'];
            $tele=$row['ptel'];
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
                            <p class="modal__subtitle">Il tuo profilo personale</p>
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
                                <div class="info-row__icon info-row__icon--pink">📍</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Indirizzo</span>
                                    <span class="info-row__value">'.$address.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--purple">🎂</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Data di Nascita</span>
                                    <span class="info-row__value">'.formatDateItalian($dob, 'long').'</span>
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
            $sqlmain= "select * from patient where pid=?";
            $stmt = $database->prepare($sqlmain);
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            $row=$result->fetch_assoc();
            $name=$row["pname"];
            $email=$row["pemail"];
           
            
            
            $address=$row["paddress"];
            $nic=$row['pnic'];
            $tele=$row['ptel'];

            $error_1=$_GET["error"];
                $errorlist= array(
                    '1'=>'<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Esiste già un account con questo indirizzo Email.</label>',
                    '2'=>'<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Errore nella conferma della Password! Riconferma la Password</label>',
                    '3'=>'<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;"></label>',
                    '4'=>"",
                    '0'=>'',

                );

            if($error_1!='4'){
                    $errorMsg = $errorlist[$error_1];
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
                                    <p class="modal__subtitle">Aggiorna i tuoi dati personali</p>
                                    '.(strlen($errorMsg) > 0 ? '<p style="color:#ef4444;font-size:13px;margin-top:10px;">'.$errorMsg.'</p>' : '').'
                                </div>
                                <form action="edit-user.php" method="POST">
                                    <input type="hidden" value="'.$id.'" name="id00">
                                    <input type="hidden" name="oldemail" value="'.$email.'">
                                    <div class="form-grid">
                                        <div class="form-field">
                                            <label class="form-label">Email</label>
                                            <input type="email" name="email" value="'.$email.'" required class="form-input">
                                        </div>
                                        <div class="form-field">
                                            <label class="form-label">Nome Completo</label>
                                            <input type="text" name="name" value="'.$name.'" required class="form-input">
                                        </div>
                                    </div>
                                    <div class="form-grid form-grid--2cols">
                                        <div class="form-field">
                                            <label class="form-label">Codice Fiscale</label>
                                            <input type="text" name="nic" value="'.$nic.'" required class="form-input">
                                        </div>
                                        <div class="form-field">
                                            <label class="form-label">Telefono</label>
                                            <input type="tel" name="Tele" value="'.$tele.'" required class="form-input">
                                        </div>
                                    </div>
                                    <div class="form-grid">
                                        <div class="form-field">
                                            <label class="form-label">Indirizzo</label>
                                            <input type="text" name="address" value="'.$address.'" required class="form-input">
                                        </div>
                                    </div>
                                    <div class="form-grid form-grid--2cols">
                                        <div class="form-field">
                                            <label class="form-label">Nuova Password</label>
                                            <input type="password" name="password" placeholder="••••••••" required class="form-input">
                                        </div>
                                        <div class="form-field">
                                            <label class="form-label">Conferma Password</label>
                                            <input type="password" name="cpassword" placeholder="••••••••" required class="form-input">
                                        </div>
                                    </div>
                                    <div class="modal__footer">
                                        <a href="settings.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                        <input type="submit" value="Salva Modifiche" class="modal-btn modal-btn--primary">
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
                                <h2 class="modal__title">Operazione Completata!</h2>
                            </div>
                            <p class="modal__text">I dettagli del tuo account sono stati aggiornati con successo.</p>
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
</div>

</body>
</html>