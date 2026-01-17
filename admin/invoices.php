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
        
    <title>Fatture</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .sub-table{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-pagata { background: #d1fae5; color: #065f46; }
        .status-non_pagata { background: #fef3c7; color: #92400e; }
        .status-scaduta { background: #fee2e2; color: #991b1b; }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'invoices'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <?php
                date_default_timezone_set('Europe/Rome');
                $date = date('Y-m-d');
                
                $totalInvoices = $database->query("SELECT COUNT(*) as count FROM invoice")->fetch_assoc()['count'];
                $paidInvoices = $database->query("SELECT COUNT(*) as count FROM invoice WHERE status='pagata'")->fetch_assoc()['count'];
                $unpaidInvoices = $database->query("SELECT COUNT(*) as count FROM invoice WHERE status='non_pagata'")->fetch_assoc()['count'];
                $totalAmount = $database->query("SELECT COALESCE(SUM(amount), 0) as total FROM invoice")->fetch_assoc()['total'];
            ?>
            <div class="page-header">
                <h1 class="page-title">Gestione Fatture</h1>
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
            
            <div class="stats-grid" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:15px;margin-bottom:20px;">
                <div class="stat-card" style="background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);display:flex;align-items:center;gap:15px;">
                    <div style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;background:linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);">📋</div>
                    <div>
                        <p style="color:#6b7280;font-size:13px;margin-bottom:4px;">Totale Fatture</p>
                        <p style="font-size:24px;font-weight:700;color:#1f2937;"><?php echo $totalInvoices; ?></p>
                    </div>
                </div>
                <div class="stat-card" style="background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);display:flex;align-items:center;gap:15px;">
                    <div style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;background:linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);">✓</div>
                    <div>
                        <p style="color:#6b7280;font-size:13px;margin-bottom:4px;">Pagate</p>
                        <p style="font-size:24px;font-weight:700;color:#10B981;"><?php echo $paidInvoices; ?></p>
                    </div>
                </div>
                <div class="stat-card" style="background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);display:flex;align-items:center;gap:15px;">
                    <div style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;background:linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);">⏳</div>
                    <div>
                        <p style="color:#6b7280;font-size:13px;margin-bottom:4px;">Da Saldare</p>
                        <p style="font-size:24px;font-weight:700;color:#f59e0b;"><?php echo $unpaidInvoices; ?></p>
                    </div>
                </div>
                <div class="stat-card" style="background:white;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);display:flex;align-items:center;gap:15px;">
                    <div style="width:50px;height:50px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:24px;background:linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);">💶</div>
                    <div>
                        <p style="color:#6b7280;font-size:13px;margin-bottom:4px;">Totale Importo</p>
                        <p style="font-size:24px;font-weight:700;color:#3b82f6;"><?php echo number_format($totalAmount, 2, ',', '.'); ?> &euro;</p>
                    </div>
                </div>
            </div>
            
            <div class="search-card">
                <h2>Cerca Fattura</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca per numero fattura o paziente...">
                    <input type="date" name="invoice_date" class="search-input" style="max-width:180px;">
                    <select name="status" class="search-input" style="max-width:200px;">
                        <option value="">Tutti gli stati</option>
                        <option value="pagata">Pagate</option>
                        <option value="non_pagata">Non Pagate</option>
                    </select>
                    <button type="submit" class="search-btn">Cerca</button>
                </form>
            </div>
            
            <div class="action-bar">
                <h3 class="section-title">Tutte le Fatture <span class="count-badge"><?php echo $totalInvoices; ?></span></h3>
            </div>
            
            <?php
                $sqlmain = "SELECT invoice.*, patient.pname FROM invoice 
                            LEFT JOIN patient ON invoice.pid = patient.pid";
                
                if($_POST){
                    $conditions = [];
                    if(!empty($_POST["search"]) && trim($_POST["search"]) !== ''){
                        $keyword = strtolower(trim($_POST["search"]));
                        $conditions[] = "(LOWER(invoice_number) LIKE '%$keyword%' OR LOWER(patient.pname) LIKE '%$keyword%')";
                    }
                    if(!empty($_POST["invoice_date"])){
                        $invoiceDate = $_POST["invoice_date"];
                        $conditions[] = "invoice.invoice_date = '$invoiceDate'";
                    }
                    if(!empty($_POST["status"])){
                        $status = $_POST["status"];
                        $conditions[] = "status = '$status'";
                    }
                    if(count($conditions) > 0){
                        $sqlmain .= " WHERE " . implode(" AND ", $conditions);
                    }
                }
                
                $sqlmain .= " ORDER BY invoice_date DESC";
            ?>
              
            <div class="content-table-wrapper">
                <center>
                    <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" style="table-layout:fixed;" border="0">
                            <thead>
                                <tr>
                                    <th class="table-headin">N. Fattura</th>
                                    <th class="table-headin">Paziente</th>
                                    <th class="table-headin">Descrizione</th>
                                    <th class="table-headin">Importo</th>
                                    <th class="table-headin">Data</th>
                                    <th class="table-headin">Scadenza</th>
                                    <th class="table-headin">Stato</th>
                                    <th class="table-headin">Azioni</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    $result = $database->query($sqlmain);
                                    
                                    if($result->num_rows == 0){
                                        echo '<tr>
                                        <td colspan="8">
                                        <br><br><br><br>
                                        <center>
                                        <img src="../img/notfound.svg" width="25%">
                                        <br>
                                        <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Nessuna fattura trovata!</p>
                                        <a class="non-style-link" href="invoices.php"><button class="login-btn btn-primary-soft btn" style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutte le Fatture &nbsp;</button></a>
                                        </center>
                                        <br><br><br><br>
                                        </td>
                                        </tr>';
                                    } else {
                                        while($row = $result->fetch_assoc()){
                                            $statusClass = 'status-' . $row['status'];
                                            $statusLabel = $row['status'] == 'pagata' ? 'Pagata' : ($row['status'] == 'non_pagata' ? 'Non Pagata' : 'Scaduta');
                                            
                                            echo '<tr>
                                                <td data-label="N. Fattura">'.$row['invoice_number'].'</td>
                                                <td data-label="Paziente">'.substr($row['pname'], 0, 20).'</td>
                                                <td data-label="Descrizione">'.substr($row['description'], 0, 25).'...</td>
                                                <td data-label="Importo">'.number_format($row['amount'], 2, ',', '.').' &euro;</td>
                                                <td data-label="Data">'.formatDateItalian($row['invoice_date'], 'short').'</td>
                                                <td data-label="Scadenza">'.formatDateItalian($row['due_date'], 'short').'</td>
                                                <td data-label="Stato"><span class="status-badge '.$statusClass.'">'.$statusLabel.'</span></td>
                                                <td>
                                                    <div style="display:flex;justify-content:center;gap:8px;">
                                                        <a href="?action=view&id='.$row['invoiceid'].'" class="non-style-link"><button class="btn-primary-soft btn" style="padding:8px 15px;font-size:12px;background:#10B981;color:white;border:none;border-radius:6px;cursor:pointer;">Dettagli</button></a>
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
            </div>
        </div>
    </div>
    <?php 
    if($_GET && isset($_GET['action']) && $_GET['action']=='view'){
        $id = $_GET["id"];
        $sqlmain = "SELECT invoice.*, patient.pname, patient.pemail FROM invoice 
                    LEFT JOIN patient ON invoice.pid = patient.pid 
                    WHERE invoiceid='$id'";
        $result = $database->query($sqlmain);
        $row = $result->fetch_assoc();
        
        $statusLabel = $row['status'] == 'pagata' ? 'Pagata' : ($row['status'] == 'non_pagata' ? 'Non Pagata' : 'Scaduta');
        
        echo '
        <div id="popup1" class="modal-overlay">
            <div class="modal modal--md">
                <div class="modal__body">
                    <a class="modal__close" href="invoices.php">&times;</a>
                    <div class="modal__header">
                        <div class="modal__icon" style="background:#3b82f6;">
                            <span>📄</span>
                        </div>
                        <h2 class="modal__title">Fattura '.$row['invoice_number'].'</h2>
                        <p class="modal__subtitle">'.$row['pname'].'</p>
                    </div>
                    <div class="info-card">
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--blue">👤</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Paziente:</span>
                                <span class="info-row__value">'.$row['pname'].'</span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--green">📝</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Descrizione:</span>
                                <span class="info-row__value">'.$row['description'].'</span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--yellow">💰</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Importo:</span>
                                <span class="info-row__value">'.number_format($row['amount'], 2, ',', '.').' &euro;</span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--purple">📅</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Data Emissione:</span>
                                <span class="info-row__value">'.formatDateItalian($row['invoice_date'], 'long').'</span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--pink">⏰</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Scadenza:</span>
                                <span class="info-row__value">'.formatDateItalian($row['due_date'], 'long').'</span>
                            </div>
                        </div>
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--green">✅</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Stato:</span>
                                <span class="info-row__value">'.$statusLabel.'</span>
                            </div>
                        </div>';
                        
        if($row['status'] == 'pagata' && $row['payment_date']){
            echo '
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--blue">💳</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Data Pagamento:</span>
                                <span class="info-row__value">'.formatDateItalian($row['payment_date'], 'long').'</span>
                            </div>
                        </div>';
            if($row['payment_method']){
                echo '
                        <div class="info-row">
                            <div class="info-row__icon info-row__icon--yellow">🏦</div>
                            <div class="info-row__content">
                                <span class="info-row__label">Metodo Pagamento:</span>
                                <span class="info-row__value">'.$row['payment_method'].'</span>
                            </div>
                        </div>';
            }
        }
        
        echo '
                    </div>
                    <div class="modal__footer">
                        <a href="invoices.php" class="modal-btn modal-btn--primary">Chiudi</a>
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
