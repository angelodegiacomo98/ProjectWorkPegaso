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
        
    <title>Amministratori</title>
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
        <?php $current_page = 'admins'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php
                date_default_timezone_set('Europe/Rome');
                $date = date('Y-m-d');
                $list11 = $database->query("SELECT * FROM admin");
            ?>
            <div class="page-header">
                <h1 class="page-title">Gestione Amministratori</h1>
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
                <h2>Cerca un Amministratore</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca per email...">
                    <button type="submit" class="search-btn">Cerca</button>
                    <a href="?action=add" class="non-style-link">
                        <button type="button" style="background:#10B981;color:white;border:none;padding:12px 20px;border-radius:8px;font-size:14px;font-weight:600;cursor:pointer;">+ Aggiungi Amministratore</button>
                    </a>
                </form>
            </div>
            
            <div class="action-bar">
                <h3 class="section-title">Tutti gli Amministratori <span class="count-badge"><?php echo $list11->num_rows; ?></span></h3>
            </div>
            
            <?php
                if($_POST && !empty($_POST["search"])){
                    $keyword = $_POST["search"];
                    $sqlmain = "SELECT * FROM admin WHERE aemail LIKE '%$keyword%' ORDER BY aemail";
                } else {
                    $sqlmain = "SELECT * FROM admin ORDER BY aemail";
                }
            ?>
              
            <div class="content-table-wrapper">
                <center>
                    <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" style="table-layout:fixed;" border="0">
                            <thead>
                                <tr>
                                    <th class="table-headin">Email</th>
                                    <th class="table-headin">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $result = $database->query($sqlmain);
                                    $currentUser = $_SESSION["user"];
                                    
                                    if($result->num_rows == 0){
                                        echo '<tr>
                                        <td colspan="2">
                                        <br><br><br><br>
                                        <center>
                                        <img src="../img/notfound.svg" width="25%">
                                        <br>
                                        <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Non abbiamo trovato nulla con le parole chiave inserite!</p>
                                        <a class="non-style-link" href="admins.php"><button class="login-btn btn-primary-soft btn" style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutti gli Amministratori &nbsp;</button></a>
                                        </center>
                                        <br><br><br><br>
                                        </td>
                                        </tr>';
                                    } else {
                                        while($row = $result->fetch_assoc()){
                                            $email = $row['aemail'];
                                            $isSelf = ($email == $currentUser);
                                            
                                            echo '<tr>
                                                <td data-label="Email" style="padding:15px;">'.$email.'</td>
                                                <td>
                                                    <div style="display:flex;justify-content:center;gap:8px;flex-wrap:wrap;">';
                                            
                                            echo '<a href="?action=view&email='.urlencode($email).'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Visualizza</button></a>';
                                            echo '<a href="?action=edit&email='.urlencode($email).'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#3b82f6;color:white;border:none;border-radius:6px;cursor:pointer;">Modifica</button></a>';
                                            
                                            if(!$isSelf){
                                                echo '<a href="?action=delete&email='.urlencode($email).'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#ef4444;color:white;border:none;border-radius:6px;cursor:pointer;">Elimina</button></a>';
                                            }
                                            
                                            echo '</div>
                                                </td>
                                            </tr>';
                                        }
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </center>
            </div>
        </div>
    </div>
    <?php 
    if($_GET){
        $action = $_GET["action"];
        
        if($action == 'add'){
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="admins.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon" style="background:#10B981;">
                                <span>➕</span>
                            </div>
                            <h2 class="modal__title">Nuovo Amministratore</h2>
                            <p class="modal__subtitle">Inserisci i dati del nuovo admin</p>
                        </div>
                        <form action="add-admin.php" method="POST">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="aemail" class="form-input" placeholder="admin@example.com" required>
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Password</label>
                                    <input type="password" name="apassword" class="form-input" placeholder="Password" required>
                                </div>
                            </div>
                            <div class="modal__footer">
                                <a href="admins.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                <button type="submit" class="modal-btn modal-btn--primary">Aggiungi</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            ';
        } elseif($action == 'view' && isset($_GET['email'])){
            $email = urldecode($_GET['email']);
            $result = $database->query("SELECT * FROM admin WHERE aemail='$email'");
            $row = $result->fetch_assoc();
            
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="admins.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon">
                                <span>'.strtoupper(substr($email,0,1)).'</span>
                            </div>
                            <h2 class="modal__title">Dettagli Admin</h2>
                            <p class="modal__subtitle">'.$email.'</p>
                        </div>
                        <div class="info-card">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--blue">✉️</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Email:</span>
                                    <span class="info-row__value">'.$row['aemail'].'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">🔑</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Password:</span>
                                    <span class="info-row__value">••••••••</span>
                                </div>
                            </div>
                        </div>
                        <div class="modal__footer">
                            <a href="admins.php" class="modal-btn modal-btn--primary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>
            ';
        } elseif($action == 'edit' && isset($_GET['email'])){
            $email = urldecode($_GET['email']);
            $result = $database->query("SELECT * FROM admin WHERE aemail='$email'");
            $row = $result->fetch_assoc();
            
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="admins.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon" style="background:#3b82f6;">
                                <span>✏️</span>
                            </div>
                            <h2 class="modal__title">Modifica Admin</h2>
                            <p class="modal__subtitle">'.$email.'</p>
                        </div>
                        <form action="edit-admin.php" method="POST">
                            <input type="hidden" name="old_email" value="'.$email.'">
                            <div class="form-grid">
                                <div class="form-field">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="aemail" class="form-input" value="'.$row['aemail'].'" required>
                                </div>
                                <div class="form-field">
                                    <label class="form-label">Nuova Password (lascia vuoto per non modificare)</label>
                                    <input type="password" name="apassword" class="form-input" placeholder="Nuova password">
                                </div>
                            </div>
                            <div class="modal__footer">
                                <a href="admins.php" class="modal-btn modal-btn--secondary">Annulla</a>
                                <button type="submit" class="modal-btn modal-btn--primary">Salva</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            ';
        } elseif($action == 'delete' && isset($_GET['email'])){
            $email = urldecode($_GET['email']);
            
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--sm">
                    <div class="modal__body">
                        <a class="modal__close" href="admins.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--danger">
                                <span>⚠️</span>
                            </div>
                            <h2 class="modal__title">Elimina Admin</h2>
                            <p class="modal__subtitle">Questa azione e\' irreversibile</p>
                        </div>
                        <p class="modal__text">
                            Sei sicuro di voler eliminare l\'amministratore<br><strong>'.htmlspecialchars($email).'</strong>?
                        </p>
                        <div class="modal__footer">
                            <a href="admins.php" class="modal-btn modal-btn--secondary">Annulla</a>
                            <a href="delete-admin.php?email='.urlencode($email).'" class="modal-btn modal-btn--danger">Elimina</a>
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
