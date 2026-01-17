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

$stmt = $database->prepare("select * from patient where pemail=?");
$result = $stmt->execute([$useremail]);
$userfetch=$result->fetch_assoc();
$userid = intval($userfetch["pid"]);
$username = $userfetch["pname"];

$today = date('Y-m-d');

$searchTerm = '';
$statusFilter = '';
$params = [];
$types = "";

$sqlmain = "SELECT i.*, s.title as session_title, d.docname 
            FROM invoice i 
            LEFT JOIN appointment a ON i.appoid = a.appoid 
            LEFT JOIN schedule s ON a.scheduleid = s.scheduleid 
            LEFT JOIN doctor d ON s.docid = d.docid 
            WHERE i.pid = ?";
$params[] = $userid;
$types .= "i";

$dateFilter = '';
if($_POST){
    if(!empty($_POST["search"])){
        $searchTerm = htmlspecialchars($_POST["search"]);
        $searchParam = "%" . $searchTerm . "%";
        $sqlmain .= " AND (i.invoice_number LIKE ? OR i.description LIKE ?)";
        $params[] = $searchParam;
        $params[] = $searchParam;
        $types .= "ss";
    }
    if(!empty($_POST["invoice_date"])){
        $dateFilter = $_POST["invoice_date"];
        $sqlmain .= " AND i.invoice_date = ?";
        $params[] = $dateFilter;
        $types .= "s";
    }
    if(!empty($_POST["status"]) && in_array($_POST["status"], ['non_pagata', 'pagata', 'scaduta'])){
        $statusFilter = $_POST["status"];
        $sqlmain .= " AND i.status = ?";
        $params[] = $statusFilter;
        $types .= "s";
    }
}

$sqlmain .= " ORDER BY i.invoice_date DESC";
$stmt = $database->prepare($sqlmain);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$resultCount = ($result && $result->num_rows) ? $result->num_rows : 0;

$totalAmount = 0;
$paidAmount = 0;
$unpaidAmount = 0;

$statsStmt = $database->prepare("SELECT 
    SUM(amount) as total,
    SUM(CASE WHEN status = 'pagata' THEN amount ELSE 0 END) as paid,
    SUM(CASE WHEN status != 'pagata' THEN amount ELSE 0 END) as unpaid
    FROM invoice WHERE pid = ?");
$statsStmt->bind_param("i", $userid);
$statsStmt->execute();
$statsResult = $statsStmt->get_result();
$stats = $statsResult->fetch_assoc();
$totalAmount = $stats['total'] ?? 0;
$paidAmount = $stats['paid'] ?? 0;
$unpaidAmount = $stats['unpaid'] ?? 0;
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
        
    <title>Le Mie Fatture</title>
    <style>
        .invoice-stats {
            display: flex;
            gap: 20px;
            margin: 20px 45px;
            flex-wrap: wrap;
        }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px 25px;
            flex: 1;
            min-width: 180px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }
        .stat-icon.total { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); }
        .stat-icon.paid { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); }
        .stat-icon.unpaid { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); }
        .stat-content { flex: 1; }
        .stat-label { font-size: 13px; color: #6b7280; margin-bottom: 4px; }
        .stat-value { font-size: 22px; font-weight: 700; color: #1f2937; }
        
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .invoice-table th {
            background: #f9fafb;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: #374151;
            font-size: 13px;
            border-bottom: 1px solid #e5e7eb;
        }
        .invoice-table td {
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
            font-size: 14px;
            color: #4b5563;
        }
        .invoice-table tr:hover {
            background: #f9fafb;
        }
        
        .status-badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }
        .status-pagata { background: #d1fae5; color: #065f46; }
        .status-non_pagata { background: #fef3c7; color: #92400e; }
        .status-scaduta { background: #fee2e2; color: #991b1b; }
        
        .btn-pay {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-pay:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }
        .btn-view {
            background: #f3f4f6;
            color: #374151;
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-right: 8px;
        }
        .btn-view:hover {
            background: #e5e7eb;
        }
        .btn-download {
            background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%);
            color: white;
            border: none;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            margin-right: 8px;
        }
        .btn-download:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
        }
        
        .search-container {
            display: flex;
            gap: 15px;
            margin: 20px 45px;
            flex-wrap: wrap;
            align-items: center;
        }
        .search-input {
            flex: 1;
            min-width: 200px;
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }
        .search-input:focus {
            border-color: #10B981;
        }
        .filter-select {
            padding: 12px 16px;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            min-width: 150px;
            background: white;
        }
        .filter-select:focus {
            border-color: #10B981;
        }
        .search-btn {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        .reset-btn {
            background: #f3f4f6;
            color: #374151;
            border: none;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }
        
        @media (max-width: 768px) {
            .invoice-stats { flex-direction: column; margin: 15px 20px; }
            .search-container { margin: 15px 20px; }
            .invoice-table { font-size: 12px; }
            .invoice-table th, .invoice-table td { padding: 10px 8px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'invoices'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <div class="page-header">
                <h1 class="page-title">Le Mie Fatture</h1>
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
            
            <div class="invoice-stats">
                <div class="stat-card">
                    <div class="stat-icon total">📋</div>
                    <div class="stat-content">
                        <div class="stat-label">Totale Fatture</div>
                        <div class="stat-value"><?php echo number_format($totalAmount, 2, ',', '.'); ?> &euro;</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon paid">✓</div>
                    <div class="stat-content">
                        <div class="stat-label">Pagate</div>
                        <div class="stat-value" style="color:#059669;"><?php echo number_format($paidAmount, 2, ',', '.'); ?> &euro;</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon unpaid">⏳</div>
                    <div class="stat-content">
                        <div class="stat-label">Da Saldare</div>
                        <div class="stat-value" style="color:#d97706;"><?php echo number_format($unpaidAmount, 2, ',', '.'); ?> &euro;</div>
                    </div>
                </div>
            </div>
            
            <div class="search-card">
                <h2>Cerca una Fattura</h2>
                <form method="POST" action="" class="search-form">
                    <input type="text" name="search" class="search-input" placeholder="Cerca per numero fattura o descrizione..." value="<?php echo htmlspecialchars($searchTerm); ?>">
                    <input type="date" name="invoice_date" class="search-input" style="max-width:180px;" value="<?php echo htmlspecialchars($dateFilter); ?>">
                    <select name="status" class="filter-select" style="padding:12px 16px;border:none;border-radius:10px;font-size:14px;min-width:150px;">
                        <option value="">Tutti gli stati</option>
                        <option value="non_pagata" <?php echo $statusFilter == 'non_pagata' ? 'selected' : ''; ?>>Non Pagata</option>
                        <option value="pagata" <?php echo $statusFilter == 'pagata' ? 'selected' : ''; ?>>Pagata</option>
                        <option value="scaduta" <?php echo $statusFilter == 'scaduta' ? 'selected' : ''; ?>>Scaduta</option>
                    </select>
                    <button type="submit" class="search-btn">Cerca</button>
                    <a href="invoices.php"><button type="button" class="search-btn" style="background:#6b7280;">Reset</button></a>
                </form>
            </div>
            
            <div class="content-card">
                <h3 class="section-title">Fatture Trovate <span class="count-badge"><?php echo $resultCount; ?></span></h3>
                
                <?php if($resultCount == 0): ?>
                <div style="text-align:center;padding:60px 20px;background:white;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);">
                    <img src="../img/notfound.svg" width="150" style="opacity:0.8;">
                    <p style="color:#6b7280;margin-top:20px;font-size:16px;">Nessuna fattura trovata</p>
                    <a href="invoices.php"><button class="search-btn" style="margin-top:15px;">Mostra Tutte</button></a>
                </div>
                <?php else: ?>
                <table class="invoice-table">
                    <thead>
                        <tr>
                            <th>N. Fattura</th>
                            <th>Data</th>
                            <th>Descrizione</th>
                            <th>Importo</th>
                            <th>Scadenza</th>
                            <th>Stato</th>
                            <th>Azioni</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while($row = $result->fetch_assoc()):
                            $invoiceid = $row['invoiceid'];
                            $invoice_number = $row['invoice_number'];
                            $invoice_date = $row['invoice_date'];
                            $due_date = $row['due_date'];
                            $amount = $row['amount'];
                            $description = $row['description'];
                            $status = $row['status'];
                            $payment_date = $row['payment_date'];
                            
                            $statusClass = 'status-' . $status;
                            $statusText = $status == 'pagata' ? 'Pagata' : ($status == 'scaduta' ? 'Scaduta' : 'Non Pagata');
                            
                            if($status == 'non_pagata' && $due_date < $today){
                                $statusClass = 'status-scaduta';
                                $statusText = 'Scaduta';
                            }
                        ?>
                        <tr>
                            <td style="font-weight:600;color:#1f2937;"><?php echo $invoice_number; ?></td>
                            <td><?php echo formatDateItalian($invoice_date, 'short'); ?></td>
                            <td><?php echo htmlspecialchars(substr($description, 0, 40)); ?>...</td>
                            <td style="font-weight:600;color:#1f2937;"><?php echo number_format($amount, 2, ',', '.'); ?> &euro;</td>
                            <td><?php echo formatDateItalian($due_date, 'short'); ?></td>
                            <td><span class="<?php echo $statusClass; ?>"><?php echo $statusText; ?></span></td>
                            <td>
                                <a href="?action=view&id=<?php echo $invoiceid; ?>"><button class="btn-view">Visualizza</button></a>
                                <a href="download-invoice.php?id=<?php echo $invoiceid; ?>" target="_blank"><button class="btn-download">PDF</button></a>
                                <?php if($status != 'pagata'): ?>
                                <a href="?action=pay&id=<?php echo $invoiceid; ?>"><button class="btn-pay">Paga Ora</button></a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
<?php
if($_GET){
    $id = $_GET["id"];
    $action = $_GET["action"];
    
    if($action == 'view'){
        $invoiceQuery = $database->query("SELECT i.*, s.title as session_title, d.docname, s.scheduledate, s.scheduletime
                                          FROM invoice i 
                                          LEFT JOIN appointment a ON i.appoid = a.appoid 
                                          LEFT JOIN schedule s ON a.scheduleid = s.scheduleid 
                                          LEFT JOIN doctor d ON s.docid = d.docid 
                                          WHERE i.invoiceid = $id AND i.pid = $userid");
        $inv = $invoiceQuery->fetch_assoc();
        
        if($inv){
            $statusText = $inv['status'] == 'pagata' ? 'Pagata' : ($inv['status'] == 'scaduta' ? 'Scaduta' : 'Non Pagata');
            $statusClass = $inv['status'] == 'pagata' ? '--success' : ($inv['status'] == 'scaduta' || ($inv['status'] == 'non_pagata' && $inv['due_date'] < $today) ? '--danger' : '--warning');
            
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--lg">
                    <div class="modal__body">
                        <a class="modal__close" href="invoices.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon'.$statusClass.'">
                                <span>📄</span>
                            </div>
                            <h2 class="modal__title">Fattura '.$inv['invoice_number'].'</h2>
                            <p class="modal__subtitle">'.$statusText.'</p>
                        </div>
                        <div class="info-card">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--blue">📅</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Data Emissione</span>
                                    <span class="info-row__value">'.formatDateItalian($inv['invoice_date'], 'long').'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--yellow">⏰</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Data Scadenza</span>
                                    <span class="info-row__value">'.formatDateItalian($inv['due_date'], 'long').'</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">💶</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Importo</span>
                                    <span class="info-row__value" style="font-size:20px;font-weight:700;">'.number_format($inv['amount'], 2, ',', '.').' &euro;</span>
                                </div>
                            </div>
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--purple">📋</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Descrizione</span>
                                    <span class="info-row__value">'.$inv['description'].'</span>
                                </div>
                            </div>';
            
            if($inv['payment_date']){
                echo '
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">✓</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Pagata il</span>
                                    <span class="info-row__value">'.formatDateItalian($inv['payment_date'], 'long').' - '.$inv['payment_method'].'</span>
                                </div>
                            </div>';
            }
            
            echo '
                        </div>
                        <div class="modal__footer">';
            
            if($inv['status'] != 'pagata'){
                echo '<a href="?action=pay&id='.$id.'" class="modal-btn modal-btn--primary">Paga Ora</a>';
            }
            
            echo '
                            <a href="download-invoice.php?id='.$id.'" target="_blank" class="modal-btn modal-btn--primary" style="background:#3b82f6;">📄 Scarica PDF</a>
                            <a href="invoices.php" class="modal-btn modal-btn--secondary">Chiudi</a>
                        </div>
                    </div>
                </div>
            </div>';
        }
    }
    elseif($action == 'pay'){
        $invoiceQuery = $database->query("SELECT * FROM invoice WHERE invoiceid = $id AND pid = $userid AND status != 'pagata'");
        $inv = $invoiceQuery->fetch_assoc();
        
        if($inv){
            echo '
            <div id="popup1" class="modal-overlay">
                <div class="modal modal--md">
                    <div class="modal__body">
                        <a class="modal__close" href="invoices.php">&times;</a>
                        <div class="modal__header">
                            <div class="modal__icon modal__icon--success">
                                <span>💳</span>
                            </div>
                            <h2 class="modal__title">Paga Fattura</h2>
                            <p class="modal__subtitle">'.$inv['invoice_number'].'</p>
                        </div>
                        <div class="info-card">
                            <div class="info-row">
                                <div class="info-row__icon info-row__icon--green">💶</div>
                                <div class="info-row__content">
                                    <span class="info-row__label">Importo da Pagare</span>
                                    <span class="info-row__value" style="font-size:24px;font-weight:700;color:#10B981;">'.number_format($inv['amount'], 2, ',', '.').' &euro;</span>
                                </div>
                            </div>
                        </div>
                        <p class="modal__text" style="margin-top:20px;">Scegli il metodo di pagamento:</p>
                        <div style="display:flex;flex-direction:column;gap:10px;margin-top:15px;">
                            <a href="payment-form.php?id='.$id.'&method=carta" style="text-decoration:none;">
                                <button style="width:100%;padding:15px;background:linear-gradient(135deg,#3b82f6,#1d4ed8);color:white;border:none;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;">
                                    💳 Carta di Credito/Debito
                                </button>
                            </a>
                            <a href="payment-form.php?id='.$id.'&method=bonifico" style="text-decoration:none;">
                                <button style="width:100%;padding:15px;background:linear-gradient(135deg,#10B981,#059669);color:white;border:none;border-radius:10px;font-size:15px;font-weight:600;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:10px;">
                                    🏦 Bonifico Bancario
                                </button>
                            </a>
                        </div>
                        <div class="modal__footer" style="margin-top:20px;">
                            <a href="invoices.php" class="modal-btn modal-btn--secondary">Annulla</a>
                        </div>
                    </div>
                </div>
            </div>';
        }
    }
    elseif($action == 'paid'){
        echo '
        <div id="popup1" class="modal-overlay">
            <div class="modal modal--sm">
                <div class="modal__body">
                    <a class="modal__close" href="invoices.php">&times;</a>
                    <div class="modal__header">
                        <div class="modal__icon modal__icon--success">
                            <span>✓</span>
                        </div>
                        <h2 class="modal__title">Pagamento Completato!</h2>
                    </div>
                    <p class="modal__text">La tua fattura e\' stata saldata con successo.</p>
                    <div class="modal__footer">
                        <a href="invoices.php" class="modal-btn modal-btn--primary">OK</a>
                    </div>
                </div>
            </div>
        </div>';
    }
}
?>
</body>
</html>
