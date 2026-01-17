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
$userrow = $database->query("select * from patient where pemail='$useremail'");
$userfetch=$userrow->fetch_assoc();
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
        
    <title>Medici</title>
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
        <?php $current_page = 'doctors'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <div class="page-header">
                <h1 class="page-title">Tutti i Medici</h1>
                <div class="date-badge">
                    <div class="date-icon">
                        <img src="../img/icons/session.svg" alt="">
                    </div>
                    <div>
                        <p class="date-label">Data Odierna</p>
                        <p class="date-value"><?php 
                            date_default_timezone_set('Europe/Rome');
                            $date = date('Y-m-d');
                            echo formatDateItalian($date, 'medium');
                        ?></p>
                    </div>
                </div>
            </div>
            
            <div class="search-card">
                <h2>Cerca un Medico</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca per nome, email o specializzazione..." list="doctors">
                    <?php
                        echo '<datalist id="doctors">';
                        $list11 = $database->query("select docname,docemail from doctor;");
                        for ($y=0;$y<$list11->num_rows;$y++){
                            $row00=$list11->fetch_assoc();
                            echo "<option value='".$row00["docname"]."'>";
                            echo "<option value='".$row00["docemail"]."'>";
                        };
                        echo '</datalist>';
                    ?>
                    <button type="submit" class="search-btn">Cerca</button>
                </form>
            </div>
            
            <div class="content-card">
                <h3 class="section-title">Elenco Medici <span class="count-badge"><?php echo $list11->num_rows; ?></span></h3>
            </div>
            
            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                <tr style="display:none;">
                    <td colspan="4"></td>
                </tr>
                <?php
                    if($_POST && isset($_POST["search"]) && trim($_POST["search"]) !== ''){
                        $keyword = trim($_POST["search"]);
                        $keywordLower = strtolower($keyword);
                        $sqlmain = "select doctor.* from doctor LEFT JOIN specialties ON doctor.specialties = specialties.id where LOWER(docemail) LIKE '%$keywordLower%' or LOWER(docname) LIKE '%$keywordLower%' or LOWER(specialties.sname) LIKE '%$keywordLower%'";
                    }else{
                        $sqlmain = "select * from doctor order by docid desc";
                    }



                ?>
                  
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" border="0" style="table-layout: fixed;">
                        <thead>
                        <tr>
                                <th class="table-headin" style="width: 25%;">
                                Nome Medico
                                </th>
                                <th class="table-headin" style="width: 28%;">
                                    Email
                                </th>
                                <th class="table-headin" style="width: 22%;">
                                    Specializzazione
                                </th>
                                <th class="table-headin" style="width: 25%;">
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
                                    <a class="non-style-link" href="doctors.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutti i Medici &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$result->num_rows;$x++){
                                    $row=$result->fetch_assoc();
                                    $docid=$row["docid"];
                                    $name=$row["docname"];
                                    $email=$row["docemail"];
                                    $spe=$row["specialties"];
                                    $spcil_res= $database->query("select sname from specialties where id='$spe'");
                                    $spcil_array= $spcil_res->fetch_assoc();
                                    $spcil_name=$spcil_array["sname"];
                                    echo '<tr>
                                        <td style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding:12px 8px;"> 
                                        '.$name.'
                                        </td>
                                        <td style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding:12px 8px;">
                                        '.$email.'
                                        </td>
                                        <td style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;padding:12px 8px;">
                                            '.$spcil_name.'
                                        </td>
                                        <td style="padding:8px;">
                                        <div style="display:flex;justify-content:center;gap:6px;flex-wrap:wrap;">
                                        <a href="?action=view&id='.$docid.'" class="non-style-link"><button class="btn-primary-soft btn button-icon btn-view" style="padding:10px 18px 10px 38px;font-size:13px;"><font class="tn-in-text">Visualizza</font></button></a>
                                       <a href="?action=session&id='.$docid.'&name='.$name.'" class="non-style-link"><button class="btn-primary-soft btn button-icon menu-icon-session-active" style="padding:10px 18px 10px 38px;font-size:13px;"><font class="tn-in-text">Sessioni</font></button></a>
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
            <div id="popup1" class="overlay">
                    <div class="popup">
                    <center>
                        <h2>Sei sicuro?</h2>
                        <a class="close" href="doctors.php">&times;</a>
                        <div class="content">
                            Vuoi eliminare questo record<br>('.substr($nameget,0,40).').
                            
                        </div>
                        <div style="display: flex;justify-content: center;">
                        <a href="delete-doctor.php?id='.$id.'" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"<font class="tn-in-text">&nbsp;Sì&nbsp;</font></button></a>&nbsp;&nbsp;&nbsp;
                        <a href="doctors.php" class="non-style-link"><button  class="btn-primary btn"  style="display: flex;justify-content: center;align-items: center;margin:10px;padding:10px;"><font class="tn-in-text">&nbsp;&nbsp;No&nbsp;&nbsp;</font></button></a>

                        </div>
                    </center>
            </div>
            </div>
            ';
        }elseif($action=='view'){
            $stmt = $database->prepare("SELECT * FROM doctor WHERE docid=?");
            $result = $stmt->execute([$id]);
            $row = $result->fetch_assoc();

            $name=$row["docname"];
            $email=$row["docemail"];
            $spe=$row["specialties"];
            
            $stmt = $database->prepare("select sname from specialties where id=?");
            $spcil_res = $stmt->execute([$spe]);
            $spcil_array= $spcil_res->fetch_assoc();
            $spcil_name=$spcil_array["sname"];
            $nic=$row['docnic'];
            $tele=$row['doctel'];
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--md">
                    <div class="modal__body">
                        <a class="modal__close" href="doctors.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <img src="../img/icons/doctors-hover.svg" alt="">
                            </div>
                            <h2 class="modal__title">Dr. '.$name.'</h2>
                            <p class="modal__subtitle modal__subtitle--accent">'.$spcil_name.'</p>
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
                        </div>
                        <div class="modal__footer">
                            <a href="doctors.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        }elseif($action=='session'){
            $name=$_GET["name"];
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="doctors.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <span>📅</span>
                            </div>
                            <h2 class="modal__title">Sessioni del Medico</h2>
                        </div>
                        <p class="modal__text">Vuoi visualizzare tutte le sessioni di<br><strong>'.substr($name,0,40).'</strong>?</p>
                        <form action="schedule.php" method="post">
                            <input type="hidden" name="search" value="'.$name.'">
                            <div class="modal__footer">
                                <a href="doctors.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                <input type="submit" value="Visualizza Sessioni" class="modal-btn modal-btn--primary">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            ';
        }elseif($action=='edit'){
            $stmt = $database->prepare("select * from doctor where docid=?");
            $result = $stmt->execute([$id]);
            $row=$result->fetch_assoc();
       
            $name=$row["docname"];
            $email=$row["docemail"];
            $spe=$row["specialties"];
            
            $stmt = $database->prepare("select sname from specialties where id=?");
            $spcil_res = $stmt->execute([$spe]);
            $spcil_array= $spcil_res->fetch_assoc();
            $spcil_name=$spcil_array["sname"];
            $nic=$row['docnic'];
            $tele=$row['doctel'];

            $error_1=$_GET["error"];
                $errorlist= array(
                    '1'=>'<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Esiste già un account con questo indirizzo Email.</label>',
                    '2'=>'<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Errore nella conferma della Password! Riconferma la Password</label>',
                    '3'=>'<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;"></label>',
                    '4'=>"",
                    '0'=>'',

                );

            if($error_1!='4'){
                    echo '
                    <div id="popup1" class="overlay">
                            <div class="popup">
                            <center>
                            
                                <a class="close" href="doctors.php">&times;</a> 
                                <div style="display: flex;justify-content: center;">
                                <div class="abc">
                                <table width="80%" class="sub-table scrolldown add-doc-form-container" border="0">
                                <tr>
                                        <td class="label-td" colspan="2">'.
                                            $errorlist[$error_1]
                                        .'</td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <p style="padding: 0;margin: 0;text-align: left;font-size: 25px;font-weight: 500;">Modifica Dettagli Medico.</p>
                                        ID Medico : '.$id.' (Generato Automaticamente)<br><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="label-td" colspan="2">
                                            <form action="edit-doc.php" method="POST" class="add-new-form">
                                            <label for="Email" class="form-label">Email: </label>
                                            <input type="hidden" value="'.$id.'" name="id00">
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="label-td" colspan="2">
                                        <input type="email" name="email" class="input-text" placeholder="Indirizzo Email" value="'.$email.'" required><br>
                                        </td>
                                    </tr>
                                    <tr>
                                        
                                        <td class="label-td" colspan="2">
                                            <label for="name" class="form-label">Nome: </label>
                                        </td>
                                    </tr>
                                    <tr>';
                                    
            }
        }
    }

?>
</div>

</body>
</html>