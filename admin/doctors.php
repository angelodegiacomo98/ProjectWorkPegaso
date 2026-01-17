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
            <?php
                date_default_timezone_set('Europe/Rome');
                $date = date('Y-m-d');
                $list11 = $database->query("select docname,docemail from doctor;");
            ?>
            <div class="page-header">
                <h1 class="page-title">Gestione Medici</h1>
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
                <h2>Cerca un Medico</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca per nome, email o specializzazione...">
                    <button type="submit" class="search-btn">Cerca</button>
                </form>
            </div>
            
            <div class="content-card" style="margin-bottom:15px;">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
                    <h3 class="section-title" style="margin:0;">Tutti i Medici <span class="count-badge"><?php echo $list11->num_rows; ?></span></h3>
                    <a href="?action=add&id=none&error=0" class="login-btn btn-primary btn" style="padding:12px 24px;display:inline-flex;align-items:center;gap:8px;text-decoration:none;">
                        <img src="../img/icons/add.svg" alt="" style="width:18px;height:18px;filter:brightness(0) invert(1);">
                        Aggiungi Medico
                    </a>
                </div>
            </div>
            
            <?php
                    if($_POST && isset($_POST["search"]) && trim($_POST["search"]) !== ''){
                        $keyword = trim($_POST["search"]);
                        $keywordLower = strtolower($keyword);
                        $sqlmain = "select doctor.* from doctor LEFT JOIN specialties ON doctor.specialties = specialties.id where LOWER(docemail) LIKE '%$keywordLower%' or LOWER(docname) LIKE '%$keywordLower%' or LOWER(specialties.sname) LIKE '%$keywordLower%'";
                    }else{
                        $sqlmain = "select * from doctor order by docid desc";
                    }



                ?>
                  
                <div class="content-table-wrapper">
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" border="0" style="table-layout:fixed;">
                        <thead>
                        <tr>
                                <th class="table-headin">
                                    
                                
                                Nome Medico
                                
                                </th>
                                <th class="table-headin">
                                    Email
                                </th>
                                <th class="table-headin">
                                    
                                    Specializzazione
                                    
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
                                        <td data-label="Nome Medico"> &nbsp;'.
                                        substr($name,0,30)
                                        .'</td>
                                        <td data-label="Email">
                                        '.substr($email,0,20).'
                                        </td>
                                        <td data-label="Specializzazione">
                                            '.substr($spcil_name,0,20).'
                                        </td>

                                        <td>
                                        <div style="display:flex;justify-content: center;gap:8px;flex-wrap:wrap;">
                                        <a href="?action=view&id='.$docid.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Visualizza</button></a>
                                        <a href="?action=edit&id='.$docid.'&error=0" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#3b82f6;color:white;border:none;border-radius:6px;cursor:pointer;">Modifica</button></a>
                                       <a href="?action=drop&id='.$docid.'&name='.$name.'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;">Rimuovi</button></a>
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
                        <a class="modal__close" href="doctors.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--danger">
                                <span>⚠️</span>
                            </div>
                            <h2 class="modal__title">Elimina Medico</h2>
                        </div>
                        <p class="modal__text">Sei sicuro di voler eliminare questo medico?<br><strong>'.substr($nameget,0,40).'</strong><br><br>Questa azione non puo\' essere annullata.</p>
                        <div class="modal__footer">
                            <a href="doctors.php" class="modal-btn modal-btn--secondary">Annulla</a>
                            <a href="delete-doctor.php?id='.$id.'" class="modal-btn modal-btn--danger">Elimina</a>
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
                        <a class="modal__close" href="doctors.php">&times;</a>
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
                            <a href="doctors.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        }elseif($action=='add'){
                $error_1=$_GET["error"];
                $errorlist= array(
                    '1'=>'Esiste gia\' un account con questa email.',
                    '2'=>'Errore conferma password! Riconferma la password',
                    '3'=>'',
                    '4'=>"",
                    '0'=>'',
                );
                if($error_1!='4'){
                $errorMsg = $errorlist[$error_1];
                echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--lg">
                    <div class="modal__body">
                        <a class="modal__close" href="doctors.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <span>➕</span>
                            </div>
                            <h2 class="modal__title">Aggiungi Nuovo Medico</h2>
                            <p class="modal__subtitle">Inserisci i dati del nuovo medico</p>
                            '.(strlen($errorMsg) > 0 ? '<p style="color:#ef4444;font-size:13px;margin-top:10px;">'.$errorMsg.'</p>' : '').'
                        </div>
                        <form action="add-new.php" method="POST">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label class="form-label">Nome</label>
                                    <input type="text" name="name" placeholder="Nome Medico" required class="form-input">
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" placeholder="Indirizzo Email" required class="form-input">
                                </div>
                            </div>
                            <div class="form-grid form-grid--2cols">
                                <div class="form-field">
                                    <label class="form-label">Codice Fiscale</label>
                                    <input type="text" name="nic" placeholder="Codice Fiscale" required class="form-input">
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Telefono</label>
                                    <input type="tel" name="Tele" placeholder="Numero di Telefono" required class="form-input">
                                </div>
                            </div>
                            <div class="form-grid">
                                <div class="form-field">
                                    <label class="form-label">Specializzazione</label>
                                    <select name="spec" class="form-input">';
                                        
        
                                        $list11 = $database->query("select  * from  specialties order by sname asc;");
        
                                        for ($y=0;$y<$list11->num_rows;$y++){
                                            $row00=$list11->fetch_assoc();
                                            $sn=$row00["sname"];
                                            $id00=$row00["id"];
                                            echo "<option value=".$id00.">$sn</option><br/>";
                                        };
        
        
        
                                        
                        echo     '                      </select>
                                </div>
                            </div>
                            <div class="form-grid form-grid--2cols">
                                <div class="form-field">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="password" placeholder="Definisci una Password" required class="form-input">
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Conferma Password</label>
                                    <input type="password" name="cpassword" placeholder="Conferma Password" required class="form-input">
                                </div>
                            </div>
                            <div class="modal__footer">
                                <a href="doctors.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                <input type="submit" value="Aggiungi" class="modal-btn modal-btn--primary">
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
                            <a class="modal__close" href="doctors.php">&times;</a>
                            <div class="modal__header">
                                <div class="modal__icon modal__icon--success">
                                    <span>✓</span>
                                </div>
                                <h2 class="modal__title">Operazione Completata</h2>
                            </div>
                            <p class="modal__text">Il nuovo medico e\' stato aggiunto con successo!</p>
                            <div class="modal__footer">
                                <a href="doctors.php" class="modal-btn modal-btn--primary">OK</a>
                            </div>
                        </div>
                    </div>
                </div>
                ';
            }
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
                '1'=>'Esiste gia\' un account con questa email.',
                '2'=>'Errore conferma password! Riconferma la password',
                '3'=>'',
                '4'=>"",
                '0'=>'',
            );

            if($error_1!='4'){
                $errorMsg = $errorlist[$error_1];
                echo '
                <div id="popup1" class="modal-overlay">
                    <div class="modal modal--lg">
                        <div class="modal__body">
                            <a class="modal__close" href="doctors.php">&times;</a>
                            <div class="modal__header">
                                <div class="modal__icon">
                                    <span>✏️</span>
                                </div>
                                <h2 class="modal__title">Modifica Medico</h2>
                                <p class="modal__subtitle">ID Medico: '.$id.'</p>
                                '.(strlen($errorMsg) > 0 ? '<p style="color:#ef4444;font-size:13px;margin-top:10px;">'.$errorMsg.'</p>' : '').'
                            </div>
                            <form action="edit-doc.php" method="POST">
                                <input type="hidden" value="'.$id.'" name="id00">
                                <input type="hidden" name="oldemail" value="'.$email.'">
                                <div class="form-grid">
                                    <div class="form-field">
                                        <label class="form-label">Email</label>
                                        <input type="email" name="email" value="'.$email.'" required class="form-input">
                                    </div>
                                    <div class="form-field">
                                        <label class="form-label">Nome</label>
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
                                        <label class="form-label">Specializzazione (Attuale: '.$spcil_name.')</label>
                                        <select name="spec" class="form-input">';
                                                
                
                                                $list11 = $database->query("select  * from  specialties;");
                
                                                for ($y=0;$y<$list11->num_rows;$y++){
                                                    $row00=$list11->fetch_assoc();
                                                    $sn=$row00["sname"];
                                                    $id00=$row00["id"];
                                                    echo "<option value=".$id00.">$sn</option><br/>";
                                                };
                
                
                
                                                
                                echo     '                          </select>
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
                                    <a href="doctors.php" class="modal-btn modal-btn--secondary">Annulla</a>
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
                            <a class="modal__close" href="doctors.php">&times;</a>
                            <div class="modal__header">
                                <div class="modal__icon modal__icon--success">
                                    <span>✓</span>
                                </div>
                                <h2 class="modal__title">Modifica Completata</h2>
                            </div>
                            <p class="modal__text">I dati del medico sono stati aggiornati con successo!</p>
                            <div class="modal__footer">
                                <a href="doctors.php" class="modal-btn modal-btn--primary">OK</a>
                            </div>
                        </div>
                    </div>
                </div>
                ';
        }; };
    };

?>
</div>

</body>
</html>
