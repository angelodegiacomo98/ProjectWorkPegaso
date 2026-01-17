<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='a'){
        header("location: ../login.php");
        exit;
    }
}else{
    header("location: ../login.php");
    exit;
}

include("../connection.php");

date_default_timezone_set('Europe/Rome');
$today = date('Y-m-d');

$doctorrow = $database->query("select count(*) as cnt from doctor;");
$doctorcount = $doctorrow->fetch_assoc()['cnt'];

$patientrow = $database->query("select count(*) as cnt from patient;");
$patientcount = $patientrow->fetch_assoc()['cnt'];

$appointmentrow = $database->query("select count(*) as cnt from appointment where appodate>='".$today."';");
$appointmentcount = $appointmentrow->fetch_assoc()['cnt'];

$schedulerow = $database->query("select count(*) as cnt from schedule where scheduledate='".$today."';");
$schedulecount = $schedulerow->fetch_assoc()['cnt'];

$nextweek = date("Y-m-d", strtotime("+1 week"));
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
    <link rel="stylesheet" href="../css/font-inter.css">
    <title>Bacheca Admin - MediPrenota</title>
    <style>
        :root {
            --primary: #10B981;
            --primary-light: #D1FAE5;
            --primary-dark: #059669;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --bg-light: #f8fafc;
            --border: #e2e8f0;
            --white: #ffffff;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .patient-dashboard {
            padding: 20px 30px;
            animation: transitionIn-Y-bottom 0.4s ease-out;
        }

        .welcome-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 20px;
            padding: 35px 40px;
            margin-bottom: 30px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .welcome-card h3 {
            font-size: 16px;
            font-weight: 400;
            opacity: 0.9;
            margin: 0 0 5px 0;
        }

        .welcome-card h1 {
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 15px 0;
        }

        .welcome-card p {
            font-size: 15px;
            opacity: 0.85;
            margin: 0 0 20px 0;
            max-width: 500px;
            line-height: 1.6;
        }

        .welcome-search {
            display: flex;
            gap: 10px;
            position: relative;
            z-index: 1;
            flex-wrap: wrap;
        }

        .welcome-search input {
            flex: 1;
            min-width: 200px;
            padding: 14px 20px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            background: rgba(255,255,255,0.95);
            color: var(--text-dark);
        }

        .welcome-search input::placeholder {
            color: var(--text-muted);
        }

        .welcome-search button {
            padding: 14px 28px;
            background: var(--primary-dark);
            color: white;
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .welcome-search button:hover {
            background: #047857;
            border-color: rgba(255,255,255,0.5);
        }

        .date-display {
            position: absolute;
            top: 20px;
            right: 30px;
            background: rgba(255,255,255,0.15);
            padding: 10px 18px;
            border-radius: 10px;
            text-align: right;
        }

        .date-display .date-label {
            font-size: 11px;
            opacity: 0.8;
        }

        .date-display .date-value {
            font-size: 14px;
            font-weight: 600;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 18px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .stat-icon img {
            width: 28px;
            height: 28px;
        }

        .stat-icon.green { background: #D1FAE5; }
        .stat-icon.blue { background: #DBEAFE; }
        .stat-icon.purple { background: #EDE9FE; }
        .stat-icon.orange { background: #FEF3C7; }

        .stat-info h3 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 4px 0;
        }

        .stat-info p {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .dashboard-section {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border);
        }

        .section-header h2 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0;
        }

        .section-header a {
            font-size: 13px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .section-header a:hover {
            text-decoration: underline;
        }

        .appointment-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-height: 280px;
            overflow-y: auto;
        }

        .appointment-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 12px;
            transition: background 0.2s;
        }

        .appointment-item:hover {
            background: #f1f5f9;
        }

        .appointment-num {
            width: 45px;
            height: 45px;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
        }

        .appointment-info {
            flex: 1;
        }

        .appointment-info h4 {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 3px 0;
        }

        .appointment-info p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .session-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 12px;
        }

        .session-icon {
            width: 45px;
            height: 45px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .session-icon img {
            width: 22px;
            height: 22px;
        }

        .session-info {
            flex: 1;
        }

        .session-info h4 {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 3px 0;
        }

        .session-info p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
        }

        .empty-state img {
            width: 80px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        .empty-state p {
            margin: 0;
            font-size: 14px;
        }

        .quick-actions {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .quick-actions h2 {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 20px 0;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 10px;
            padding: 20px 15px;
            background: var(--bg-light);
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.2s;
        }

        .action-btn:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .action-btn .icon {
            width: 45px;
            height: 45px;
            background: var(--white);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .action-btn .icon img {
            width: 24px;
            height: 24px;
        }

        .action-btn span {
            font-size: 13px;
            font-weight: 500;
            color: var(--text-dark);
            text-align: center;
        }

        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .actions-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 992px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }

        @media (max-width: 768px) {
            .patient-dashboard { padding: 15px; }
            .welcome-card { padding: 25px; }
            .welcome-card h1 { font-size: 24px; }
            .date-display { position: static; margin-bottom: 15px; text-align: left; }
            .stats-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
            .stat-card { padding: 18px; }
            .stat-info h3 { font-size: 22px; }
        }

        @media (max-width: 480px) {
            .stats-grid { grid-template-columns: 1fr; }
            .actions-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'dashboard'; include('_nav.php'); ?>
        <div class="dash-body patient-dashboard">
            <div class="welcome-card">
                <div class="date-display">
                    <p class="date-label">Data Odierna</p>
                    <p class="date-value"><?php echo formatDateItalian($today, 'medium'); ?></p>
                </div>
                <h3>Pannello Amministrazione</h3>
                <h1>Benvenuto in MediPrenota</h1>
                <p>Gestisci medici, pazienti, appuntamenti e sessioni dal tuo pannello di controllo centralizzato.</p>
                <form action="doctors.php" method="post" class="welcome-search">
                    <input type="search" name="search" placeholder="Cerca un medico per nome o email...">
                    <button type="submit">Cerca Medico</button>
                </form>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon green">
                        <img src="../img/icons/doctors-hover.svg" alt="">
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $doctorcount; ?></h3>
                        <p>Medici Registrati</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <img src="../img/icons/patients-hover.svg" alt="">
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $patientcount; ?></h3>
                        <p>Pazienti Registrati</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <img src="../img/icons/book-hover.svg" alt="">
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $appointmentcount; ?></h3>
                        <p>Nuove Prenotazioni</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <img src="../img/icons/session-iceblue.svg" alt="">
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $schedulecount; ?></h3>
                        <p>Sessioni di Oggi</p>
                    </div>
                </div>
            </div>

            <div class="dashboard-grid">
                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Prossimi Appuntamenti</h2>
                        <a href="appointment.php">Vedi tutti</a>
                    </div>
                    <div class="appointment-list">
                        <?php
                        $sqlAppo = "SELECT appointment.appoid, appointment.apponum, patient.pname, doctor.docname, schedule.title 
                                    FROM appointment 
                                    INNER JOIN schedule ON appointment.scheduleid = schedule.scheduleid 
                                    INNER JOIN patient ON patient.pid = appointment.pid 
                                    INNER JOIN doctor ON schedule.docid = doctor.docid 
                                    WHERE schedule.scheduledate >= '".$today."' AND schedule.scheduledate <= '".$nextweek."' 
                                    ORDER BY schedule.scheduledate ASC LIMIT 5";
                        $resultAppo = $database->query($sqlAppo);
                        
                        if($resultAppo->num_rows == 0) {
                            echo '<div class="empty-state">
                                <img src="../img/notfound.svg" alt="">
                                <p>Nessun appuntamento nei prossimi 7 giorni</p>
                            </div>';
                        } else {
                            while($row = $resultAppo->fetch_assoc()) {
                                echo '<div class="appointment-item">
                                    <div class="appointment-num">'.$row['apponum'].'</div>
                                    <div class="appointment-info">
                                        <h4>'.htmlspecialchars(substr($row['pname'], 0, 25)).'</h4>
                                        <p>'.htmlspecialchars(substr($row['docname'], 0, 20)).' - '.htmlspecialchars(substr($row['title'], 0, 20)).'</p>
                                    </div>
                                </div>';
                            }
                        }
                        ?>
                    </div>
                </div>

                <div class="dashboard-section">
                    <div class="section-header">
                        <h2>Prossime Sessioni</h2>
                        <a href="schedule.php">Vedi tutte</a>
                    </div>
                    <div class="appointment-list">
                        <?php
                        $sqlSess = "SELECT schedule.scheduleid, schedule.title, doctor.docname, schedule.scheduledate, schedule.scheduletime 
                                    FROM schedule 
                                    INNER JOIN doctor ON schedule.docid = doctor.docid 
                                    WHERE schedule.scheduledate >= '".$today."' AND schedule.scheduledate <= '".$nextweek."' 
                                    ORDER BY schedule.scheduledate ASC LIMIT 5";
                        $resultSess = $database->query($sqlSess);
                        
                        if($resultSess->num_rows == 0) {
                            echo '<div class="empty-state">
                                <img src="../img/notfound.svg" alt="">
                                <p>Nessuna sessione programmata nei prossimi 7 giorni</p>
                            </div>';
                        } else {
                            while($row = $resultSess->fetch_assoc()) {
                                echo '<div class="session-item">
                                    <div class="session-icon">
                                        <img src="../img/icons/session.svg" alt="">
                                    </div>
                                    <div class="session-info">
                                        <h4>'.htmlspecialchars(substr($row['title'], 0, 30)).'</h4>
                                        <p>'.htmlspecialchars(substr($row['docname'], 0, 20)).' - '.formatDateItalian($row['scheduledate'], 'short').' '.substr($row['scheduletime'], 0, 5).'</p>
                                    </div>
                                </div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="quick-actions">
                <h2>Azioni Rapide</h2>
                <div class="actions-grid">
                    <a href="doctors.php?action=add&id=none&error=0" class="action-btn" style="background:#10B981;">
                        <div class="icon" style="background:#059669;">
                            <img src="../img/icons/add.svg" alt="" style="filter:brightness(0) invert(1);">
                        </div>
                        <span style="color:white;font-weight:600;">Aggiungi Medico</span>
                    </a>
                    <a href="schedule.php?action=add-session&id=none&error=0" class="action-btn">
                        <div class="icon">
                            <img src="../img/icons/session.svg" alt="">
                        </div>
                        <span>Nuova Sessione</span>
                    </a>
                    <a href="patient.php" class="action-btn">
                        <div class="icon">
                            <img src="../img/icons/patients.svg" alt="">
                        </div>
                        <span>Vedi Pazienti</span>
                    </a>
                    <a href="appointment.php" class="action-btn">
                        <div class="icon">
                            <img src="../img/icons/book.svg" alt="">
                        </div>
                        <span>Vedi Appuntamenti</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
