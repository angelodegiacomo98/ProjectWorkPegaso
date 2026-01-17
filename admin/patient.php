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
        
    <title>Pazienti</title>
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
        <?php $current_page = 'patient'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php
                date_default_timezone_set('Europe/Rome');
                $date = date('Y-m-d');
                $list11 = $database->query("select pname,pemail from patient;");
            ?>
            <div class="page-header">
                <h1 class="page-title">Gestione Pazienti</h1>
                <div class="date-badge">
                    <div class="date-icon">
                        <img src="../img/icons/session.svg" alt="">
                    </div>
                    <div>
                        <p class="date-label">Data Odierna</p>
                        <p class="date-value"><?php echo formatDateItalian($date, 'medium'); ?></p>
                    </div>
                </div>
            </div>
            
            <div class="search-card">
                <h2>Cerca un Paziente</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca per nome, email, codice fiscale o telefono...">
                    <button type="submit" class="search-btn">Cerca</button>
                </form>
            </div>
            
            <div class="action-bar">
                <h3 class="section-title">Tutti i Pazienti <span class="count-badge"><?php echo $list11->num_rows; ?></span></h3>
            </div>
            
            <?php
                    if($_POST && isset($_POST["search"]) && trim($_POST["search"]) !== ''){
                        $keyword = trim($_POST["search"]);
                        $keywordLower = strtolower($keyword);
                        $sqlmain = "select * from patient where LOWER(pemail) LIKE '%$keywordLower%' or LOWER(pname) LIKE '%$keywordLower%' or LOWER(pnic) LIKE '%$keywordLower%' or LOWER(ptel) LIKE '%$keywordLower%'";
                    }else{
                        $sqlmain = "select * from patient order by pid desc";
                    }



                ?>
                  
                <div class="content-table-wrapper">
                       <center>
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" style="table-layout:fixed;"  style="border-spacing:0;">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    
                                
                                Nome
                                
                                </th>
                                <th class="table-headin">
                                    
                                
                                    Codice Fiscale
                                    
                                </th>
                                <th class="table-headin">
                                
                            
                                Telefono
                                
                                </th>
                                <th class="table-headin">
                                    Email
                                </th>
                                <th class="table-headin">
                                    
                                    Data di Nascita
                                    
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
                                    <a class="non-style-link" href="patient.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutti i Pazienti &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $pid=$row["pid"];
                                    $name=$row["pname"];
                                    $email=$row["pemail"];
                                    $nic=$row["pnic"];
                                    $dob=$row["pdob"];
                                    $tel=$row["ptel"];
                                    
                                    echo '<tr>
                                        <td data-label="Nome"> &nbsp;'.
                                        substr($name,0,35)
                                        .'</td>
                                        <td data-label="Codice Fiscale">
                                        '.substr($nic,0,12).'
                                        </td>
                                        <td data-label="Telefono">
                                            '.substr($tel,0,10).'
                                        </td>
                                        <td data-label="Email">
                                        '.substr($email,0,20).'
                                         </td>
                                        <td data-label="Data di Nascita">
                                        '.formatDateItalian($dob, 'short').'
                                        </td>
                                        <td>
                                        <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;">
                                        <a href="?action=view&id='.$pid.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Visualizza</button></a>
                                        <a href="?action=edit&id='.$pid.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#3b82f6;color:white;border:none;border-radius:6px;cursor:pointer;">Modifica</button></a>
                                        <a href="?action=delete&id='.$pid.'&name='.urlencode($name).'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;">Elimina</button></a>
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
        
        $sqlmain= "select * from patient where pid='$id'";
        $result= $database->query($sqlmain);
        $row=$result->fetch_assoc();
        $name=$row["pname"];
        $email=$row["pemail"];
        $nic=$row["pnic"];
        $dob=$row["pdob"];
        $tele=$row["ptel"];
        $address=$row["paddress"];
        
        if($action=='view'){
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--md">
                    <div class="modal__body">
                        <a class="modal__close" href="patient.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <span>'.strtoupper(substr($name,0,1)).'</span>
                            </div>
                            <h2 class="modal__title">'.$name.'</h2>
                            <p class="modal__subtitle">ID Paziente: P-'.$id.'</p>
                        </div>
                        <div class="info-card">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--blue">✉️</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Email:</span>
                                    <span class="info-row__value">'.$email.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">📞</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Telefono:</span>
                                    <span class="info-row__value">'.$tele.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--yellow">🪪</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Codice Fiscale:</span>
                                    <span class="info-row__value">'.$nic.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--pink">📍</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Indirizzo:</span>
                                    <span class="info-row__value">'.$address.'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--purple">🎂</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Data di Nascita:</span>
                                    <span class="info-row__value">'.formatDateItalian($dob, 'long').'</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal__footer">
                            <a href="patient.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        } elseif($action=='edit'){
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--md">
                    <div class="modal__body">
                        <a class="modal__close" href="patient.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon" style="background:#3b82f6;">
                                <span>✏️</span>
                            </div>
                            <h2 class="modal__title">Modifica Paziente</h2>
                            <p class="modal__subtitle">'.$name.'</p>
                        </div>
                        <form action="edit-patient.php" method="POST">
                            <input type="hidden" name="pid" value="'.$id.'">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label class="form-label">Nome Completo</label>
                                    <input type="text" name="pname" class="form-input" value="'.$name.'" required>
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="pemail" class="form-input" value="'.$email.'" required>
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Telefono</label>
                                    <input type="text" name="ptel" class="form-input" value="'.$tele.'">
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Codice Fiscale</label>
                                    <input type="text" name="pnic" class="form-input" value="'.$nic.'">
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Data di Nascita</label>
                                    <input type="date" name="pdob" class="form-input" value="'.$dob.'">
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Indirizzo</label>
                                    <input type="text" name="paddress" class="form-input" value="'.$address.'">
                                </div>
                            </div>
                            <div class="modal__footer">
                                <a href="patient.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                <button type="submit" class="modal-btn modal-btn--primary">Salva Modifiche</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            ';
        } elseif($action=='delete'){
            $nameget = isset($_GET["name"]) ? urldecode($_GET["name"]) : $name;
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="patient.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--danger">
                                <span>⚠️</span>
                            </div>
                            <h2 class="modal__title">Elimina Paziente</h2>
                            <p class="modal__subtitle">Questa azione e\' irreversibile</p>
                        </div>
                        <p class="modal__text">
                            Sei sicuro di voler eliminare il paziente<br><strong>'.htmlspecialchars($nameget).'</strong>?<br><br>
                            Tutti i dati associati (appuntamenti, fatture) saranno eliminati.
                        </p>
                        <div class="modal__footer">
                            <a href="patient.php" class="modal-btn modal-btn--secondary">Annulla</a>
                            <a href="delete-patient.php?id='.$id.'" class="modal-btn modal-btn--danger">Elimina</a>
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
