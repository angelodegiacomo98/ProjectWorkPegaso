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
        <?php $current_page = 'patient'; $docname = $username; $docemail = $useremail; include('_nav.php'); ?>
        <?php       
                    $sqlmain = "select DISTINCT patient.* from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.docid=$userid";
                    $selecttype="I Miei";
                    $current="Solo i Miei Pazienti";
                    
                    if($_POST){
                        if(isset($_POST["search"]) && isset($_POST["search12"]) && trim($_POST["search12"]) !== ''){
                            $keyword = trim($_POST["search12"]);
                            $keywordLower = strtolower($keyword);
                            $sqlmain = "select * from patient where LOWER(pemail) LIKE '%$keywordLower%' or LOWER(pname) LIKE '%$keywordLower%' or LOWER(pnic) LIKE '%$keywordLower%' or LOWER(ptel) LIKE '%$keywordLower%'";
                            $selecttype="Risultati";
                        } elseif(isset($_POST["filter"]) && isset($_POST["showonly"])){
                            if($_POST["showonly"]=='all'){
                                $sqlmain = "select * from patient";
                                $selecttype="Tutti i";
                                $current="Tutti i Pazienti";
                            }else{
                                $sqlmain = "select DISTINCT patient.* from appointment inner join patient on patient.pid=appointment.pid inner join schedule on schedule.scheduleid=appointment.scheduleid where schedule.docid=$userid";
                                $selecttype="I Miei";
                                $current="Solo i Miei Pazienti";
                            }
                        }
                    }



                ?>
        <div class="dash-body patient-page">
            <?php 
                date_default_timezone_set('Europe/Rome');
                $date = date('Y-m-d');
                $list11 = $database->query($sqlmain);
            ?>
            <div class="page-header">
                <h1 class="page-title"><?php echo $selecttype; ?> Pazienti</h1>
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
                    <input type="search" name="search12" class="search-input" placeholder="Cerca per nome, email, codice fiscale o telefono...">
                    <button type="submit" name="search" class="search-btn">Cerca</button>
                </form>
            </div>
            
            <div class="content-card" style="margin-bottom:15px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
                    <h3 class="section-title" style="margin:0;"><?php echo $selecttype; ?> Pazienti <span class="count-badge"><?php echo $list11->num_rows; ?></span></h3>
                    <form action="" method="post" style="display:flex;gap:10px;align-items:center;">
                        <select name="showonly" class="box" style="padding:10px 15px;border-radius:8px;border:1px solid #e2e8f0;">
                            <option value="" disabled selected hidden><?php echo $current; ?></option>
                            <option value="my">Solo i Miei Pazienti</option>
                            <option value="all">Tutti i Pazienti</option>
                        </select>
                        <button type="submit" name="filter" class="login-btn btn-primary btn" style="padding:10px 20px;">Filtra</button>
                    </form>
                </div>
            </div>
                  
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
                                //echo $sqlmain;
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
                                        <a href="patient-detail.php?id='.$pid.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Visualizza</button></a>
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
                            <a href="patient.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        
    };

?>
</div>

</body>
</html>