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

if(!isset($_GET["id"])){
    header("location: patient.php");
    exit();
}

$patientId = intval($_GET["id"]);
$patientQuery = $database->query("SELECT * FROM patient WHERE pid = $patientId");
if($patientQuery->num_rows == 0){
    header("location: patient.php");
    exit();
}
$patient = $patientQuery->fetch_assoc();

date_default_timezone_set('Europe/Rome');
$date = date('Y-m-d');

$appointmentsQuery = $database->query("
    SELECT a.*, s.title, s.scheduledate, s.scheduletime, d.docname, sp.sname as specialty
    FROM appointment a
    INNER JOIN schedule s ON a.scheduleid = s.scheduleid
    INNER JOIN doctor d ON s.docid = d.docid
    LEFT JOIN specialties sp ON d.specialties = sp.id
    WHERE a.pid = $patientId
    ORDER BY s.scheduledate DESC, s.scheduletime DESC
");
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
    <title>Scheda Paziente - <?php echo htmlspecialchars($patient['pname']); ?></title>
    <style>
        .patient-profile-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }
        .patient-profile-header {
            display: flex;
            align-items: center;
            gap: 25px;
            margin-bottom: 25px;
            flex-wrap: wrap;
        }
        .patient-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #10B981 0%, #059669 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
        }
        .patient-header-info h2 {
            font-size: 28px;
            color: #1f2937;
            margin-bottom: 8px;
        }
        .patient-header-info p {
            color: #6b7280;
            font-size: 15px;
        }
        .patient-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        .info-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: #f9fafb;
            border-radius: 12px;
        }
        .info-item-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0;
        }
        .info-item-icon.blue { background: linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%); }
        .info-item-icon.green { background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%); }
        .info-item-icon.yellow { background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); }
        .info-item-icon.purple { background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); }
        .info-item-icon.pink { background: linear-gradient(135deg, #fce7f3 0%, #fbcfe8 100%); }
        .info-item-content {
            flex: 1;
        }
        .info-item-label {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }
        .info-item-value {
            font-size: 15px;
            color: #1f2937;
            font-weight: 500;
        }
        .appointments-section {
            background: white;
            border-radius: 16px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        .appointments-section h3 {
            font-size: 20px;
            color: #1f2937;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .appointment-card {
            display: flex;
            align-items: center;
            gap: 20px;
            padding: 18px;
            background: #f9fafb;
            border-radius: 12px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }
        .appointment-card.future {
            background: linear-gradient(135deg, #d1fae5 0%, #ecfdf5 100%);
            border-left: 4px solid #10B981;
        }
        .appointment-card.past {
            background: #f3f4f6;
            border-left: 4px solid #9ca3af;
        }
        .appointment-date-box {
            text-align: center;
            padding: 10px 15px;
            background: white;
            border-radius: 10px;
            min-width: 80px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        }
        .appointment-date-box .day {
            font-size: 24px;
            font-weight: 700;
            color: #1f2937;
        }
        .appointment-date-box .month {
            font-size: 12px;
            color: #6b7280;
            text-transform: uppercase;
        }
        .appointment-info {
            flex: 1;
        }
        .appointment-title {
            font-size: 16px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 5px;
        }
        .appointment-details {
            font-size: 14px;
            color: #6b7280;
        }
        .appointment-time {
            font-size: 14px;
            font-weight: 600;
            color: #10B981;
            background: white;
            padding: 8px 15px;
            border-radius: 8px;
        }
        .appointment-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .status-future {
            background: #d1fae5;
            color: #059669;
        }
        .status-past {
            background: #e5e7eb;
            color: #6b7280;
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: #10B981;
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            margin-bottom: 20px;
            transition: background 0.2s;
        }
        .back-btn:hover {
            background: #059669;
        }
        .no-appointments {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }
        .no-appointments img {
            width: 120px;
            opacity: 0.6;
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .patient-profile-header {
                flex-direction: column;
                text-align: center;
            }
            .patient-avatar {
                width: 80px;
                height: 80px;
                font-size: 32px;
            }
            .patient-header-info h2 {
                font-size: 22px;
            }
            .appointment-card {
                flex-direction: column;
                align-items: flex-start;
            }
            .appointment-date-box {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 10px;
            }
            .appointment-date-box .day,
            .appointment-date-box .month {
                display: inline;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'patient'; $docname = $username; $docemail = $useremail; include('_nav.php'); ?>
        <div class="dash-body patient-page">
            <div class="page-header">
                <h1 class="page-title">Scheda Paziente</h1>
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
            
            <a href="patient.php" class="back-btn">← Torna alla Lista Pazienti</a>
            
            <div class="patient-profile-card">
                <div class="patient-profile-header">
                    <div class="patient-avatar">
                        <?php echo strtoupper(substr($patient['pname'], 0, 1)); ?>
                    </div>
                    <div class="patient-header-info">
                        <h2><?php echo htmlspecialchars($patient['pname']); ?></h2>
                        <p>ID Paziente: P-<?php echo $patient['pid']; ?></p>
                    </div>
                </div>
                
                <div class="patient-info-grid">
                    <div class="info-item">
                        <div class="info-item-icon blue">✉️</div>
                        <div class="info-item-content">
                            <div class="info-item-label">Email</div>
                            <div class="info-item-value"><?php echo htmlspecialchars($patient['pemail']); ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-icon green">📞</div>
                        <div class="info-item-content">
                            <div class="info-item-label">Telefono</div>
                            <div class="info-item-value"><?php echo htmlspecialchars($patient['ptel']); ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-icon yellow">🪪</div>
                        <div class="info-item-content">
                            <div class="info-item-label">Codice Fiscale</div>
                            <div class="info-item-value"><?php echo htmlspecialchars($patient['pnic']); ?></div>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-item-icon purple">🎂</div>
                        <div class="info-item-content">
                            <div class="info-item-label">Data di Nascita</div>
                            <div class="info-item-value"><?php echo formatDateItalian($patient['pdob'], 'long'); ?></div>
                        </div>
                    </div>
                    <div class="info-item" style="grid-column: 1 / -1;">
                        <div class="info-item-icon pink">📍</div>
                        <div class="info-item-content">
                            <div class="info-item-label">Indirizzo</div>
                            <div class="info-item-value"><?php echo htmlspecialchars($patient['paddress'] ?? 'Non specificato'); ?></div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="appointments-section">
                <h3>📅 Storico Appuntamenti <span class="count-badge"><?php echo $appointmentsQuery->num_rows; ?></span></h3>
                
                <?php if($appointmentsQuery->num_rows == 0): ?>
                    <div class="no-appointments">
                        <img src="../img/notfound.svg" alt="">
                        <p>Nessun appuntamento trovato per questo paziente.</p>
                    </div>
                <?php else: ?>
                    <?php 
                    $months = ['Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic'];
                    while($appo = $appointmentsQuery->fetch_assoc()): 
                        $appoDate = strtotime($appo['scheduledate']);
                        $isFuture = $appo['scheduledate'] >= $date;
                        $day = date('d', $appoDate);
                        $monthIndex = intval(date('m', $appoDate)) - 1;
                        $month = $months[$monthIndex];
                        $year = date('Y', $appoDate);
                    ?>
                        <div class="appointment-card <?php echo $isFuture ? 'future' : 'past'; ?>">
                            <div class="appointment-date-box">
                                <div class="day"><?php echo $day; ?></div>
                                <div class="month"><?php echo $month . ' ' . $year; ?></div>
                            </div>
                            <div class="appointment-info">
                                <div class="appointment-title"><?php echo htmlspecialchars($appo['title']); ?></div>
                                <div class="appointment-details">
                                    Dr. <?php echo htmlspecialchars($appo['docname']); ?> 
                                    <?php if($appo['specialty']): ?> - <?php echo htmlspecialchars($appo['specialty']); ?><?php endif; ?>
                                </div>
                            </div>
                            <div class="appointment-time">🕐 <?php echo date('H:i', strtotime($appo['scheduletime'])); ?></div>
                            <span class="appointment-status <?php echo $isFuture ? 'status-future' : 'status-past'; ?>">
                                <?php echo $isFuture ? 'IN PROGRAMMA' : 'COMPLETATO'; ?>
                            </span>
                        </div>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
