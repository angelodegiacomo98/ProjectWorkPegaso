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
$userid= $userfetch["pid"];
$username=$userfetch["pname"];

date_default_timezone_set('Europe/Rome');
$today = date('Y-m-d');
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
        
    <title>Prenota Sessione - MediPrenota</title>
    <style>
        .popup{
            animation: transitionIn-Y-bottom 0.5s;
        }
        .booking-container {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 25px;
            margin-top: 20px;
        }
        .booking-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }
        .booking-card-header {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            padding: 20px 25px;
        }
        .booking-card-header h2 {
            font-size: 20px;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .booking-card-body {
            padding: 25px;
        }
        .detail-row {
            display: flex;
            padding: 15px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .detail-row:last-child { border-bottom: none; }
        .detail-label {
            width: 160px;
            color: #6b7280;
            font-size: 14px;
        }
        .detail-value {
            flex: 1;
            font-weight: 600;
            color: #1f2937;
        }
        .appointment-number-card {
            text-align: center;
        }
        .appointment-number-card .number-display {
            background: linear-gradient(135deg, #D1FAE5 0%, #A7F3D0 100%);
            width: 140px;
            height: 140px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 60px;
            font-weight: 800;
            color: #059669;
        }
        .appointment-number-card p {
            color: #6b7280;
            font-size: 14px;
        }
        .price-tag {
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            padding: 20px;
            border-radius: 12px;
            text-align: center;
            margin-top: 20px;
        }
        .price-tag .label { font-size: 14px; opacity: 0.9; }
        .price-tag .amount { font-size: 32px; font-weight: 700; margin-top: 5px; }
        .btn-book {
            width: 100%;
            padding: 18px;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }
        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(16,185,129,0.4);
        }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #6b7280;
            text-decoration: none;
            font-size: 14px;
            margin-bottom: 20px;
            padding: 10px 20px;
            background: #f3f4f6;
            border-radius: 10px;
            transition: all 0.2s;
        }
        .btn-back:hover { background: #e5e7eb; color: #374151; }
        
        @media (max-width: 768px) {
            .booking-container {
                grid-template-columns: 1fr;
            }
            .detail-row {
                flex-direction: column;
                gap: 5px;
            }
            .detail-label { width: auto; }
            .appointment-number-card .number-display {
                width: 120px;
                height: 120px;
                font-size: 50px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'schedule'; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <div class="page-header">
                <h1 class="page-title">Prenota Sessione</h1>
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
            
            <a href="schedule.php" class="btn-back">← Torna alle Sessioni</a>
            
            <?php
            if(isset($_GET["id"])){
                $id = intval($_GET["id"]);
                
                $stmt = $database->prepare("select * from schedule inner join doctor on schedule.docid=doctor.docid where schedule.scheduleid=? order by schedule.scheduledate desc");
                $result = $stmt->execute([$id]);
                $row = $result->fetch_assoc();
                
                if($row){
                    $scheduleid = $row["scheduleid"];
                    $title = $row["title"];
                    $docname = $row["docname"];
                    $docemail = $row["docemail"];
                    $scheduledate = $row["scheduledate"];
                    $scheduletime = $row["scheduletime"];
                    
                    $sql2 = "select * from appointment where scheduleid=$id";
                    $result12 = $database->query($sql2);
                    $apponum = ($result12->num_rows) + 1;
            ?>
            
            <form action="booking-complete.php" method="post">
                <input type="hidden" name="scheduleid" value="<?php echo $scheduleid; ?>">
                <input type="hidden" name="apponum" value="<?php echo $apponum; ?>">
                <input type="hidden" name="date" value="<?php echo $today; ?>">
                
                <div class="booking-container">
                    <div class="booking-card">
                        <div class="booking-card-header">
                            <h2>📋 Dettagli Sessione</h2>
                        </div>
                        <div class="booking-card-body">
                            <div class="detail-row">
                                <span class="detail-label">Nome Medico</span>
                                <span class="detail-value"><?php echo htmlspecialchars($docname); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Email Medico</span>
                                <span class="detail-value"><?php echo htmlspecialchars($docemail); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Tipo di Visita</span>
                                <span class="detail-value"><?php echo htmlspecialchars($title); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Data Sessione</span>
                                <span class="detail-value"><?php echo formatDateItalian($scheduledate, 'full'); ?></span>
                            </div>
                            <div class="detail-row">
                                <span class="detail-label">Orario</span>
                                <span class="detail-value"><?php echo $scheduletime; ?></span>
                            </div>
                            
                            <div class="price-tag">
                                <div class="label">Costo Visita</div>
                                <div class="amount">50,00 &euro;</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="booking-card">
                        <div class="booking-card-header">
                            <h2>🎫 Il Tuo Appuntamento</h2>
                        </div>
                        <div class="booking-card-body appointment-number-card">
                            <div class="number-display"><?php echo $apponum; ?></div>
                            <p>Questo sara' il tuo numero di prenotazione per questa sessione</p>
                            
                            <button type="submit" name="booknow" class="btn-book">
                                ✓ Conferma Prenotazione
                            </button>
                        </div>
                    </div>
                </div>
            </form>
            
            <?php 
                } else {
                    echo '<div class="content-card" style="text-align:center;padding:60px;">
                            <img src="../img/notfound.svg" width="150" style="opacity:0.8;">
                            <p style="color:#6b7280;margin-top:20px;">Sessione non trovata</p>
                            <a href="schedule.php" class="btn-book" style="display:inline-block;width:auto;padding:12px 30px;margin-top:20px;">Torna alle Sessioni</a>
                          </div>';
                }
            } else {
                echo '<div class="content-card" style="text-align:center;padding:60px;">
                        <p style="color:#6b7280;">Seleziona una sessione da prenotare</p>
                        <a href="schedule.php" class="btn-book" style="display:inline-block;width:auto;padding:12px 30px;margin-top:20px;">Vai alle Sessioni</a>
                      </div>';
            }
            ?>
        </div>
    </div>
</body>
</html>
