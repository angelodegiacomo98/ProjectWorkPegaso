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

$savedCard = null;
$checkSaved = $database->query("SELECT * FROM payment_methods WHERE pid = $userid AND is_default = true LIMIT 1");
if($checkSaved && $checkSaved->num_rows > 0){
    $savedCard = $checkSaved->fetch_assoc();
}

if(!isset($_GET['id']) || !isset($_GET['method'])){
    header("location: invoices.php");
    exit();
}

$invoiceid = intval($_GET['id']);
$method = $_GET['method'];

$invoiceQuery = $database->query("SELECT * FROM invoice WHERE invoiceid = $invoiceid AND pid = $userid AND status != 'pagata'");
$inv = $invoiceQuery->fetch_assoc();

if(!$inv){
    header("location: invoices.php");
    exit();
}

$error = '';
$success = false;

if($_SERVER['REQUEST_METHOD'] == 'POST'){
    if($method == 'carta'){
        $cardName = trim($_POST['card_name'] ?? '');
        $cardNumber = preg_replace('/\s+/', '', $_POST['card_number'] ?? '');
        $cardExpiry = trim($_POST['card_expiry'] ?? '');
        $cardCvv = trim($_POST['card_cvv'] ?? '');
        $saveCard = isset($_POST['save_card']) ? true : false;
        $useSaved = isset($_POST['use_saved']) ? true : false;
        
        if($useSaved && $savedCard){
            $cardName = $savedCard['card_name'];
            $cardNumber = $savedCard['card_number'];
            $cardExpiry = $savedCard['card_expiry'];
        }
        
        if(empty($cardName) || strlen($cardNumber) < 13 || empty($cardExpiry) || strlen($cardCvv) < 3){
            $error = 'Compila tutti i campi correttamente';
        } else {
            if($saveCard && !$useSaved){
                $maskedNumber = substr($cardNumber, 0, 4) . ' **** **** ' . substr($cardNumber, -4);
                
                $database->query("UPDATE payment_methods SET is_default = false WHERE pid = $userid");
                
                $checkExists = $database->query("SELECT * FROM payment_methods WHERE pid = $userid AND card_number = '$maskedNumber'");
                if($checkExists && $checkExists->num_rows > 0){
                    $database->query("UPDATE payment_methods SET is_default = true, card_name = '$cardName', card_expiry = '$cardExpiry' WHERE pid = $userid AND card_number = '$maskedNumber'");
                } else {
                    $insertStmt = $database->prepare("INSERT INTO payment_methods (pid, card_name, card_number, card_expiry, is_default) VALUES (?, ?, ?, ?, true)");
                    $insertStmt->bind_param("isss", $userid, $cardName, $maskedNumber, $cardExpiry);
                    $insertStmt->execute();
                }
            }
            
            $today = date('Y-m-d');
            $methodText = 'Carta di Credito';
            $updateStmt = $database->prepare("UPDATE invoice SET status = 'pagata', payment_date = ?, payment_method = ? WHERE invoiceid = ?");
            $updateStmt->bind_param("ssi", $today, $methodText, $invoiceid);
            $updateStmt->execute();
            
            header("location: invoices.php?action=paid");
            exit();
        }
    } else {
        $iban = trim($_POST['iban'] ?? '');
        $accountName = trim($_POST['account_name'] ?? '');
        
        if(empty($iban) || empty($accountName)){
            $error = 'Compila tutti i campi';
        } else {
            $today = date('Y-m-d');
            $methodText = 'Bonifico Bancario';
            $updateStmt = $database->prepare("UPDATE invoice SET status = 'pagata', payment_date = ?, payment_method = ? WHERE invoiceid = ?");
            $updateStmt->bind_param("ssi", $today, $methodText, $invoiceid);
            $updateStmt->execute();
            
            header("location: invoices.php?action=paid");
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagamento Fattura - MediPrenota</title>
    <link rel="stylesheet" href="../css/animations.css">
    <link rel="stylesheet" href="../css/main.css">
    <link rel="stylesheet" href="../css/admin.css">
    <style>
        .payment-container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .payment-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .payment-header {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .payment-header h1 { font-size: 24px; margin-bottom: 10px; }
        .payment-header .amount { font-size: 42px; font-weight: 700; }
        .payment-header .invoice-num { opacity: 0.9; margin-top: 10px; }
        
        .payment-body { padding: 30px; }
        
        .step-indicator {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 30px;
        }
        .step {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #6b7280;
        }
        .step.active { background: #10B981; color: white; }
        .step.completed { background: #059669; color: white; }
        .step-line { width: 60px; height: 3px; background: #e5e7eb; align-self: center; }
        .step-line.completed { background: #10B981; }
        
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-weight: 600; color: #374151; margin-bottom: 8px; font-size: 14px; }
        .form-input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.2s;
        }
        .form-input:focus { border-color: #10B981; outline: none; }
        .form-input.error { border-color: #ef4444; }
        
        .form-row { display: flex; gap: 15px; }
        .form-row .form-group { flex: 1; }
        
        .saved-card {
            background: linear-gradient(135deg, #1e3a5f 0%, #0f172a 100%);
            border-radius: 12px;
            padding: 20px;
            color: white;
            margin-bottom: 20px;
            position: relative;
            cursor: pointer;
            border: 3px solid transparent;
            transition: all 0.3s;
        }
        .saved-card:hover { transform: translateY(-2px); }
        .saved-card.selected { border-color: #10B981; }
        .saved-card .card-chip { width: 40px; height: 30px; background: linear-gradient(135deg, #fbbf24, #d97706); border-radius: 6px; margin-bottom: 15px; }
        .saved-card .card-number { font-size: 18px; letter-spacing: 2px; margin-bottom: 15px; font-family: monospace; }
        .saved-card .card-info { display: flex; justify-content: space-between; font-size: 12px; }
        .saved-card .card-label { opacity: 0.7; margin-bottom: 3px; }
        .saved-card .default-badge { position: absolute; top: 10px; right: 10px; background: #10B981; padding: 4px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
        
        .divider { display: flex; align-items: center; gap: 15px; margin: 25px 0; color: #9ca3af; font-size: 14px; }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: #e5e7eb; }
        
        .checkbox-group { display: flex; align-items: center; gap: 10px; margin-top: 20px; }
        .checkbox-group input[type="checkbox"] { width: 20px; height: 20px; accent-color: #10B981; }
        .checkbox-group label { font-size: 14px; color: #374151; cursor: pointer; }
        
        .btn-pay {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 25px;
            transition: all 0.3s;
        }
        .btn-pay:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(16,185,129,0.4); }
        
        .btn-back {
            display: block;
            text-align: center;
            color: #6b7280;
            text-decoration: none;
            margin-top: 20px;
            font-size: 14px;
        }
        .btn-back:hover { color: #374151; }
        
        .error-msg {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .security-note {
            display: flex;
            align-items: center;
            gap: 10px;
            background: #f0fdf4;
            padding: 12px 16px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 13px;
            color: #166534;
        }
        
        .card-icons { display: flex; gap: 10px; margin-bottom: 15px; }
        .card-icons span { font-size: 28px; }
        
        @media (max-width: 576px) {
            .payment-container { margin: 20px auto; }
            .payment-header { padding: 25px 20px; }
            .payment-header .amount { font-size: 32px; }
            .payment-body { padding: 20px; }
            .form-row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body style="background: #f3f4f6;">
    <div class="payment-container">
        <div class="payment-card">
            <div class="payment-header">
                <h1><?php echo $method == 'carta' ? '💳 Pagamento con Carta' : '🏦 Bonifico Bancario'; ?></h1>
                <div class="amount"><?php echo number_format($inv['amount'], 2, ',', '.'); ?> &euro;</div>
                <div class="invoice-num">Fattura <?php echo $inv['invoice_number']; ?></div>
            </div>
            
            <div class="payment-body">
                <div class="step-indicator">
                    <div class="step completed">1</div>
                    <div class="step-line completed"></div>
                    <div class="step active">2</div>
                    <div class="step-line"></div>
                    <div class="step">3</div>
                </div>
                
                <?php if($error): ?>
                <div class="error-msg"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <?php if($method == 'carta'): ?>
                        <?php if($savedCard): ?>
                        <div class="saved-card" id="savedCardOption" onclick="toggleSavedCard()">
                            <div class="default-badge">Predefinita</div>
                            <div class="card-chip"></div>
                            <div class="card-number"><?php echo $savedCard['card_number']; ?></div>
                            <div class="card-info">
                                <div>
                                    <div class="card-label">INTESTATARIO</div>
                                    <div><?php echo strtoupper($savedCard['card_name']); ?></div>
                                </div>
                                <div>
                                    <div class="card-label">SCADENZA</div>
                                    <div><?php echo $savedCard['card_expiry']; ?></div>
                                </div>
                            </div>
                            <input type="hidden" name="use_saved" id="useSavedInput" value="">
                        </div>
                        <div class="divider">oppure inserisci nuova carta</div>
                        <?php endif; ?>
                        
                        <div class="card-icons">
                            <span>💳</span>
                        </div>
                        
                        <div id="newCardForm">
                            <div class="form-group">
                                <label class="form-label">Intestatario Carta</label>
                                <input type="text" name="card_name" class="form-input" placeholder="Nome come appare sulla carta" value="<?php echo htmlspecialchars($patientName); ?>">
                            </div>
                            
                            <div class="form-group">
                                <label class="form-label">Numero Carta</label>
                                <input type="text" name="card_number" class="form-input" placeholder="1234 5678 9012 3456" maxlength="19" id="cardNumber">
                            </div>
                            
                            <div class="form-row">
                                <div class="form-group">
                                    <label class="form-label">Scadenza</label>
                                    <input type="text" name="card_expiry" class="form-input" placeholder="MM/AA" maxlength="5" id="cardExpiry">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">CVV</label>
                                    <input type="password" name="card_cvv" class="form-input" placeholder="123" maxlength="4">
                                </div>
                            </div>
                            
                            <div class="checkbox-group">
                                <input type="checkbox" name="save_card" id="saveCard">
                                <label for="saveCard">Salva come metodo di pagamento predefinito</label>
                            </div>
                        </div>
                        
                        <div class="security-note">
                            <span>🔒</span>
                            <span>I tuoi dati sono protetti con crittografia SSL</span>
                        </div>
                        
                    <?php else: ?>
                        <div class="form-group">
                            <label class="form-label">Intestatario Conto</label>
                            <input type="text" name="account_name" class="form-input" placeholder="Nome intestatario" value="<?php echo htmlspecialchars($patientName); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">IBAN</label>
                            <input type="text" name="iban" class="form-input" placeholder="IT00 X000 0000 0000 0000 0000 000">
                        </div>
                        
                        <div class="security-note">
                            <span>🏦</span>
                            <span>Il bonifico verra' elaborato entro 2-3 giorni lavorativi</span>
                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn-pay">Conferma Pagamento</button>
                </form>
                
                <a href="invoices.php" class="btn-back">← Torna alle fatture</a>
            </div>
        </div>
    </div>
    
    <script>
        document.getElementById('cardNumber')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            let formatted = value.match(/.{1,4}/g)?.join(' ') || '';
            e.target.value = formatted;
        });
        
        document.getElementById('cardExpiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if(value.length >= 2) {
                value = value.substring(0,2) + '/' + value.substring(2);
            }
            e.target.value = value;
        });
        
        function toggleSavedCard() {
            const card = document.getElementById('savedCardOption');
            const input = document.getElementById('useSavedInput');
            const form = document.getElementById('newCardForm');
            
            if(card.classList.contains('selected')) {
                card.classList.remove('selected');
                input.value = '';
                form.style.opacity = '1';
                form.querySelectorAll('input').forEach(i => i.disabled = false);
            } else {
                card.classList.add('selected');
                input.value = '1';
                form.style.opacity = '0.5';
                form.querySelectorAll('input').forEach(i => i.disabled = true);
            }
        }
    </script>
</body>
</html>
