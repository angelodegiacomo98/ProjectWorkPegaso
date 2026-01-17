<?php
session_start();

if(!isset($_SESSION["user"]) || $_SESSION["user"]=="" || $_SESSION['usertype']!='p'){
    header("location: ../login.php");
    exit();
}

$useremail = $_SESSION["user"];
include("../connection.php");

$stmt = $database->prepare("select * from patient where pemail=?");
$result = $stmt->execute([$useremail]);
$userfetch = $result->fetch_assoc();
$userid = intval($userfetch["pid"]);
$patientName = $userfetch["pname"];
$patientEmail = $userfetch["pemail"];
$patientPhone = $userfetch["ptel"] ?? '';

if(!isset($_GET['id'])){
    header("location: invoices.php");
    exit();
}

$invoiceid = intval($_GET['id']);

$invoiceQuery = $database->query("SELECT i.*, s.title as session_title, d.docname, s.scheduledate, s.scheduletime
                                  FROM invoice i 
                                  LEFT JOIN appointment a ON i.appoid = a.appoid 
                                  LEFT JOIN schedule s ON a.scheduleid = s.scheduleid 
                                  LEFT JOIN doctor d ON s.docid = d.docid 
                                  WHERE i.invoiceid = $invoiceid AND i.pid = $userid");
$inv = $invoiceQuery->fetch_assoc();

if(!$inv){
    header("location: invoices.php");
    exit();
}

$statusText = $inv['status'] == 'pagata' ? 'PAGATA' : ($inv['status'] == 'scaduta' ? 'SCADUTA' : 'DA PAGARE');
$statusColor = $inv['status'] == 'pagata' ? '#10B981' : ($inv['status'] == 'scaduta' ? '#EF4444' : '#F59E0B');

header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Fattura <?php echo $inv['invoice_number']; ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Arial, sans-serif; 
            background: #f3f4f6; 
            padding: 20px;
        }
        .invoice-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
        }
        .invoice-header {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            padding: 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo-section h1 { font-size: 28px; font-weight: 700; }
        .logo-section p { opacity: 0.9; margin-top: 5px; }
        .invoice-number {
            text-align: right;
        }
        .invoice-number h2 { font-size: 14px; opacity: 0.9; margin-bottom: 5px; }
        .invoice-number p { font-size: 24px; font-weight: 700; }
        .invoice-body { padding: 40px; }
        .parties {
            display: flex;
            justify-content: space-between;
            margin-bottom: 40px;
        }
        .party h3 {
            color: #10B981;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .party p { color: #374151; line-height: 1.8; }
        .party strong { color: #1f2937; }
        .invoice-details {
            background: #f9fafb;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 30px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { color: #6b7280; }
        .detail-value { font-weight: 600; color: #1f2937; }
        .amount-section {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            margin-bottom: 30px;
        }
        .amount-label { font-size: 14px; opacity: 0.9; margin-bottom: 10px; }
        .amount-value { font-size: 42px; font-weight: 700; }
        .status-badge {
            display: inline-block;
            padding: 8px 20px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 14px;
            margin-top: 15px;
            background: rgba(255,255,255,0.2);
        }
        .footer {
            text-align: center;
            padding: 30px;
            background: #f9fafb;
            color: #6b7280;
            font-size: 13px;
        }
        .print-btn {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #10B981;
            color: white;
            border: none;
            padding: 15px 30px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(16,185,129,0.4);
        }
        .print-btn:hover { background: #059669; }
        @media print {
            body { background: white; padding: 0; }
            .print-btn { display: none; }
            .invoice-container { box-shadow: none; }
        }
    </style>
</head>
<body>
    <div class="invoice-container">
        <div class="invoice-header">
            <div class="logo-section">
                <h1>MediPrenota</h1>
                <p>Sistema Prenotazioni Mediche</p>
            </div>
            <div class="invoice-number">
                <h2>FATTURA N.</h2>
                <p><?php echo $inv['invoice_number']; ?></p>
            </div>
        </div>
        
        <div class="invoice-body">
            <div class="parties">
                <div class="party">
                    <h3>Emessa da</h3>
                    <p>
                        <strong>MediPrenota S.r.l.</strong><br>
                        Via della Salute, 42<br>
                        00100 Roma RM<br>
                        P.IVA: IT12345678901<br>
                        info@mediprenota.it
                    </p>
                </div>
                <div class="party" style="text-align:right;">
                    <h3>Destinatario</h3>
                    <p>
                        <strong><?php echo htmlspecialchars($patientName); ?></strong><br>
                        <?php echo htmlspecialchars($patientEmail); ?><br>
                        <?php if($patientPhone): echo htmlspecialchars($patientPhone); endif; ?>
                    </p>
                </div>
            </div>
            
            <div class="invoice-details">
                <div class="detail-row">
                    <span class="detail-label">Data Emissione</span>
                    <span class="detail-value"><?php echo formatDateItalian($inv['invoice_date'], 'long'); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Data Scadenza</span>
                    <span class="detail-value"><?php echo formatDateItalian($inv['due_date'], 'long'); ?></span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Descrizione</span>
                    <span class="detail-value"><?php echo htmlspecialchars($inv['description']); ?></span>
                </div>
                <?php if($inv['docname']): ?>
                <div class="detail-row">
                    <span class="detail-label">Medico</span>
                    <span class="detail-value"><?php echo htmlspecialchars($inv['docname']); ?></span>
                </div>
                <?php endif; ?>
                <?php if($inv['scheduledate']): ?>
                <div class="detail-row">
                    <span class="detail-label">Data Visita</span>
                    <span class="detail-value"><?php echo formatDateItalian($inv['scheduledate'], 'long'); ?> ore <?php echo $inv['scheduletime']; ?></span>
                </div>
                <?php endif; ?>
                <?php if($inv['payment_date']): ?>
                <div class="detail-row">
                    <span class="detail-label">Pagata il</span>
                    <span class="detail-value"><?php echo formatDateItalian($inv['payment_date'], 'long'); ?> - <?php echo $inv['payment_method']; ?></span>
                </div>
                <?php endif; ?>
            </div>
            
            <div class="amount-section">
                <p class="amount-label">IMPORTO TOTALE</p>
                <p class="amount-value"><?php echo number_format($inv['amount'], 2, ',', '.'); ?> &euro;</p>
                <span class="status-badge"><?php echo $statusText; ?></span>
            </div>
        </div>
        
        <div class="footer">
            <p>Grazie per aver scelto MediPrenota per le tue visite mediche.</p>
            <p style="margin-top:10px;">Documento generato il <?php echo formatDateItalian(date('Y-m-d'), 'long'); ?></p>
        </div>
    </div>
    
    <button class="print-btn" onclick="window.print()">🖨️ Stampa / Salva PDF</button>
</body>
</html>
