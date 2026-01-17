<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='d'){
        header("location: ../login.php");
        exit;
    }else{
        $useremail=$_SESSION["user"];
    }
}else{
    header("location: ../login.php");
    exit;
}

include("../connection.php");
$stmt = $database->prepare("select * from doctor where docemail=?");
$userrow = $stmt->execute([$useremail]);
$userfetch=$userrow->fetch_assoc();
$userid= $userfetch["docid"];
$username=$userfetch["docname"];
$specialty = $userfetch["specialties"];

date_default_timezone_set('Europe/Rome');
$today = date('Y-m-d');

$patientcount = $database->query("select count(DISTINCT appointment.pid) as cnt from appointment inner join schedule on appointment.scheduleid=schedule.scheduleid where schedule.docid=$userid")->fetch_assoc()['cnt'];
$appointmentcount = $database->query("select count(*) as cnt from appointment inner join schedule on appointment.scheduleid=schedule.scheduleid where schedule.docid=$userid")->fetch_assoc()['cnt'];
$upcomingcount = $database->query("select count(*) as cnt from appointment inner join schedule on appointment.scheduleid=schedule.scheduleid where schedule.docid=$userid and schedule.scheduledate>='$today'")->fetch_assoc()['cnt'];
$sessioncount = $database->query("select count(*) as cnt from schedule where docid=$userid and scheduledate>='$today'")->fetch_assoc()['cnt'];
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
    <title>Bacheca - MediPrenota</title>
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

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
        }

        .date-display {
            display: flex;
            align-items: center;
            gap: 12px;
            background: var(--white);
            padding: 12px 20px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            position: relative;
            z-index: 1;
        }

        .date-display .date-icon {
            width: 40px;
            height: 40px;
            background: var(--primary-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .date-display .date-icon img {
            width: 22px;
            height: 22px;
        }

        .date-display .date-text {
            text-align: right;
        }

        .date-display .date-label {
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 2px;
        }

        .date-display .date-value {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-dark);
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

        .welcome-card::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -10%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
        }

        .welcome-card h3 {
            font-size: 16px;
            font-weight: 400;
            opacity: 0.9;
            margin: 0 0 5px 0;
            position: relative;
            z-index: 1;
        }

        .welcome-card h1 {
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 15px 0;
            position: relative;
            z-index: 1;
        }

        .welcome-card p {
            font-size: 15px;
            opacity: 0.85;
            line-height: 1.6;
            margin: 0 0 25px 0;
            max-width: 600px;
            position: relative;
            z-index: 1;
        }

        .welcome-card .btn-welcome {
            background: white;
            color: var(--primary-dark);
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            z-index: 1;
            text-decoration: none;
            display: inline-block;
        }

        .welcome-card .btn-welcome:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-bottom: 30px;
        }

        .stats-section {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 20px 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: var(--primary);
            border-radius: 2px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .stat-card {
            background: var(--bg-light);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-light);
        }

        .stat-icon img {
            width: 26px;
            height: 26px;
        }

        .stat-info h2 {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            line-height: 1;
        }

        .stat-info p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 5px 0 0 0;
        }

        .appointments-section {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            box-shadow: var(--shadow);
        }

        .appointments-list {
            max-height: 280px;
            overflow-y: auto;
        }

        .appointment-item {
            display: flex;
            align-items: center;
            padding: 15px;
            background: var(--bg-light);
            border-radius: 12px;
            margin-bottom: 12px;
            gap: 15px;
            transition: transform 0.2s;
        }

        .appointment-item:hover {
            transform: translateX(5px);
        }

        .appointment-item:last-child {
            margin-bottom: 0;
        }

        .appo-number {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .appo-details {
            flex: 1;
            min-width: 0;
        }

        .appo-title {
            font-size: 15px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 4px 0;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .appo-patient {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .appo-datetime {
            text-align: right;
            flex-shrink: 0;
        }

        .appo-date {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 2px 0;
        }

        .appo-time {
            font-size: 12px;
            color: var(--primary);
            font-weight: 500;
            margin: 0;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-top: 30px;
        }

        .action-card {
            background: var(--white);
            border-radius: 16px;
            padding: 25px;
            text-align: center;
            box-shadow: var(--shadow);
            text-decoration: none;
            color: var(--text-dark);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .action-card .action-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-light);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px auto;
        }

        .action-card .action-icon img {
            width: 30px;
            height: 30px;
        }

        .action-card h3 {
            font-size: 16px;
            font-weight: 600;
            margin: 0 0 5px 0;
        }

        .action-card p {
            font-size: 13px;
            color: var(--text-muted);
            margin: 0;
        }

        .no-appointments {
            text-align: center;
            padding: 40px 20px;
        }

        .no-appointments img {
            width: 80px;
            opacity: 0.5;
            margin-bottom: 15px;
        }

        .no-appointments p {
            color: var(--text-muted);
            font-size: 14px;
            margin: 0;
        }

        @media screen and (max-width: 992px) {
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
            .quick-actions {
                grid-template-columns: 1fr;
            }
        }

        @media screen and (max-width: 768px) {
            .doctor-dashboard {
                padding: 15px;
            }
            .dashboard-header {
                flex-direction: column;
                text-align: center;
            }
            .welcome-card {
                padding: 25px 20px;
            }
            .welcome-card h1 {
                font-size: 24px;
            }
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'home'; $docname = $username; $docemail = $useremail; include('_nav.php'); ?>
        <div class="dash-body patient-dashboard">
            <div class="dashboard-header">
                <h1 class="page-title">Bacheca</h1>
                <div class="date-display">
                    <div class="date-icon">
                        <img src="../img/icons/session.svg" alt="">
                    </div>
                    <div class="date-text">
                        <div class="date-label">Data Odierna</div>
                        <div class="date-value"><?php echo formatDateItalian($today, 'medium'); ?></div>
                    </div>
                </div>
            </div>

            <div class="welcome-card">
                <h3>Benvenuto!</h3>
                <h1>Dr. <?php echo $username; ?></h1>
                <p>Grazie per essere parte del team MediPrenota. Da qui puoi gestire i tuoi appuntamenti, visualizzare i pazienti e controllare le tue sessioni programmate.</p>
                <a href="appointment.php" class="btn-welcome">Visualizza I Miei Appuntamenti</a>
            </div>

            <div class="dashboard-grid">
                <div class="stats-section">
                    <h2 class="section-title">Le Tue Statistiche</h2>
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">
                                <img src="../img/icons/patients-hover.svg" alt="">
                            </div>
                            <div class="stat-info">
                                <h2><?php echo $patientcount; ?></h2>
                                <p>I Tuoi Pazienti</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <img src="../img/icons/book-hover.svg" alt="">
                            </div>
                            <div class="stat-info">
                                <h2><?php echo $appointmentcount; ?></h2>
                                <p>Totale Appuntamenti</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <img src="../img/icons/session-iceblue.svg" alt="">
                            </div>
                            <div class="stat-info">
                                <h2><?php echo $upcomingcount; ?></h2>
                                <p>Prossimi Appuntamenti</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">
                                <img src="../img/icons/session.svg" alt="">
                            </div>
                            <div class="stat-info">
                                <h2><?php echo $sessioncount; ?></h2>
                                <p>Sessioni Attive</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="appointments-section">
                    <h2 class="section-title">Prossimi Appuntamenti</h2>
                    <div class="appointments-list">
                        <?php
                        $nextweek = date("Y-m-d", strtotime("+1 week"));
                        $sqlupcoming = "SELECT appointment.appoid, appointment.apponum, schedule.title, schedule.scheduledate, schedule.scheduletime, patient.pname 
                                        FROM appointment 
                                        INNER JOIN schedule ON appointment.scheduleid=schedule.scheduleid 
                                        INNER JOIN patient ON appointment.pid=patient.pid 
                                        WHERE schedule.docid=$userid AND schedule.scheduledate>='$today' AND schedule.scheduledate<='$nextweek' 
                                        ORDER BY schedule.scheduledate ASC, schedule.scheduletime ASC 
                                        LIMIT 5";
                        $upcoming = $database->query($sqlupcoming);
                        
                        if($upcoming->num_rows == 0) {
                            echo '<div class="no-appointments">
                                    <img src="../img/icons/session.svg" alt="">
                                    <p>Nessun appuntamento in programma per la prossima settimana</p>
                                  </div>';
                        } else {
                            while($row = $upcoming->fetch_assoc()) {
                                echo '<div class="appointment-item">
                                        <div class="appo-number">'.$row["apponum"].'</div>
                                        <div class="appo-details">
                                            <p class="appo-title">'.htmlspecialchars($row["title"]).'</p>
                                            <p class="appo-patient">Paziente: '.htmlspecialchars($row["pname"]).'</p>
                                        </div>
                                        <div class="appo-datetime">
                                            <p class="appo-date">'.formatDateItalian($row["scheduledate"], 'short').'</p>
                                            <p class="appo-time">'.substr($row["scheduletime"], 0, 5).'</p>
                                        </div>
                                      </div>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="quick-actions">
                <a href="appointment.php" class="action-card">
                    <div class="action-icon">
                        <img src="../img/icons/book-hover.svg" alt="">
                    </div>
                    <h3>I Miei Appuntamenti</h3>
                    <p>Gestisci le prenotazioni</p>
                </a>
                <a href="schedule.php" class="action-card">
                    <div class="action-icon">
                        <img src="../img/icons/session.svg" alt="">
                    </div>
                    <h3>Le Mie Sessioni</h3>
                    <p>Visualizza la programmazione</p>
                </a>
                <a href="patient.php" class="action-card">
                    <div class="action-icon">
                        <img src="../img/icons/patients-hover.svg" alt="">
                    </div>
                    <h3>I Miei Pazienti</h3>
                    <p>Consulta i dati pazienti</p>
                </a>
            </div>
        </div>
    </div>
</body>
</html>
