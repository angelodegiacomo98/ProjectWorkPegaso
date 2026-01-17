<?php
session_start();

if(isset($_SESSION["user"])){
    if(($_SESSION["user"])=="" or $_SESSION['usertype']!='p'){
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

$stmt = $database->prepare("select * from patient where pemail=?");
$userrow = $stmt->execute([$useremail]);
$userfetch=$userrow->fetch_assoc();

$userid= $userfetch["pid"];
$username=$userfetch["pname"];

date_default_timezone_set('Europe/Rome');
$today = date('Y-m-d');

$doctorrow = $database->query("select count(*) as cnt from doctor;");
$doctorcount = $doctorrow->fetch_assoc()['cnt'];

$stmt_appo = $database->prepare("select count(*) as cnt from appointment where pid=?");
$appointmentrow = $stmt_appo->execute([$userid]);
$appointmentcount = $appointmentrow->fetch_assoc()['cnt'];

$stmt_upcoming = $database->prepare("select count(*) as cnt from appointment inner join schedule on appointment.scheduleid=schedule.scheduleid where appointment.pid=? and schedule.scheduledate>=?");
$upcomingrow = $stmt_upcoming->execute([$userid, $today]);
$upcomingcount = $upcomingrow->fetch_assoc()['cnt'];

$stmt_available = $database->query("select count(*) as cnt from schedule where scheduledate>='".$today."'");
$availablecount = $stmt_available->fetch_assoc()['cnt'];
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
        }

        .welcome-card h1 {
            font-size: 32px;
            font-weight: 700;
            margin: 0 0 15px 0;
        }

        .welcome-card p {
            font-size: 15px;
            opacity: 0.85;
            line-height: 1.6;
            margin: 0 0 25px 0;
            max-width: 600px;
        }

        .search-form {
            display: flex;
            gap: 12px;
            position: relative;
            z-index: 1;
            flex-wrap: wrap;
        }

        .search-form input[type="search"] {
            flex: 1;
            min-width: 250px;
            padding: 14px 20px;
            border: none;
            border-radius: 12px;
            font-size: 15px;
            background: rgba(255, 255, 255, 0.95);
            color: var(--text-dark);
        }

        .search-form input[type="search"]::placeholder {
            color: var(--text-muted);
        }

        .search-form input[type="submit"] {
            background: var(--text-dark);
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, background 0.2s;
        }

        .search-form input[type="submit"]:hover {
            background: #0f172a;
            transform: translateY(-2px);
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

        .appo-doctor {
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
            margin: 0;
            font-weight: 500;
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state img {
            width: 120px;
            opacity: 0.7;
            margin-bottom: 20px;
        }

        .empty-state h3 {
            font-size: 18px;
            color: var(--text-dark);
            margin: 0 0 10px 0;
        }

        .empty-state p {
            font-size: 14px;
            color: var(--text-muted);
            margin: 0 0 20px 0;
        }

        .empty-state .btn-book {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary);
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: background 0.2s, transform 0.2s;
        }

        .empty-state .btn-book:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .quick-actions {
            display: flex;
            gap: 15px;
            margin-top: 25px;
        }

        .quick-action {
            flex: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 15px 20px;
            background: var(--bg-light);
            border-radius: 12px;
            text-decoration: none;
            color: var(--text-dark);
            transition: all 0.2s;
        }

        .quick-action:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .quick-action .icon {
            width: 40px;
            height: 40px;
            background: var(--white);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .quick-action .icon img {
            width: 22px;
            height: 22px;
        }

        .quick-action span {
            font-weight: 600;
            font-size: 14px;
        }

        @media screen and (max-width: 992px) {
            .patient-dashboard {
                padding: 15px 20px;
            }

            .dashboard-grid {
                grid-template-columns: 1fr;
            }

            .welcome-card {
                padding: 25px;
            }

            .welcome-card h1 {
                font-size: 26px;
            }

            .welcome-card p {
                font-size: 14px;
            }

            .search-form input[type="search"] {
                min-width: 100%;
            }
        }

        @media screen and (max-width: 576px) {
            .patient-dashboard {
                padding: 10px 15px;
            }

            .dashboard-header {
                flex-direction: column;
                align-items: flex-start;
            }

            .date-display {
                width: 100%;
                justify-content: space-between;
            }

            .page-title {
                font-size: 24px;
            }

            .welcome-card {
                padding: 20px;
                border-radius: 16px;
            }

            .welcome-card h1 {
                font-size: 22px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-info h2 {
                font-size: 24px;
            }

            .quick-actions {
                flex-direction: column;
            }

            .appo-datetime {
                display: none;
            }

            .appo-details .appo-title::after {
                content: '';
                display: block;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php $current_page = 'home'; include('_nav.php'); ?>
        <div class="dash-body">
            <div class="patient-dashboard">
                <div class="dashboard-header">
                    <h1 class="page-title">Bacheca</h1>
                    <div class="date-display">
                        <div class="date-icon">
                            <img src="../img/icons/session.svg" alt="Calendario">
                        </div>
                        <div class="date-text">
                            <div class="date-label">Data Odierna</div>
                            <div class="date-value"><?php echo formatDateItalian($today, 'medium'); ?></div>
                        </div>
                    </div>
                </div>

                <div class="welcome-card">
                    <h3>Benvenuto!</h3>
                    <h1><?php echo htmlspecialchars($username); ?></h1>
                    <p>Prenota facilmente le tue visite mediche online. Cerca un medico per specializzazione o nome e trova subito le sessioni disponibili.</p>
                    <form action="schedule.php" method="post" class="search-form">
                        <input type="search" name="search" placeholder="Cerca un medico per nome o specializzazione..." list="doctors">
                        <?php
                            echo '<datalist id="doctors">';
                            $list11 = $database->query("select docname, docemail from doctor;");
                            while($row00 = $list11->fetch_assoc()){
                                $d = $row00["docname"];
                                echo "<option value='$d'>";
                            }
                            echo '</datalist>';
                        ?>
                        <input type="submit" value="Cerca">
                    </form>
                </div>

                <div class="dashboard-grid">
                    <div class="stats-section">
                        <h2 class="section-title">Panoramica</h2>
                        <div class="stats-grid">
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <img src="../img/icons/doctors-hover.svg" alt="Medici">
                                </div>
                                <div class="stat-info">
                                    <h2><?php echo $doctorcount; ?></h2>
                                    <p>Medici Disponibili</p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <img src="../img/icons/session-iceblue.svg" alt="Sessioni">
                                </div>
                                <div class="stat-info">
                                    <h2><?php echo $availablecount; ?></h2>
                                    <p>Sessioni Prenotabili</p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon">
                                    <img src="../img/icons/book-hover.svg" alt="Prenotazioni">
                                </div>
                                <div class="stat-info">
                                    <h2><?php echo $appointmentcount; ?></h2>
                                    <p>Prenotazioni Totali</p>
                                </div>
                            </div>
                            <div class="stat-card">
                                <div class="stat-icon" style="background: #FEF3C7;">
                                    <img src="../img/icons/schedule-hover.svg" alt="In Arrivo">
                                </div>
                                <div class="stat-info">
                                    <h2><?php echo $upcomingcount; ?></h2>
                                    <p>Appuntamenti in Arrivo</p>
                                </div>
                            </div>
                        </div>
                        <div class="quick-actions">
                            <a href="doctors.php" class="quick-action">
                                <div class="icon">
                                    <img src="../img/icons/doctors-hover.svg" alt="">
                                </div>
                                <span>Tutti i Medici</span>
                            </a>
                            <a href="schedule.php" class="quick-action">
                                <div class="icon">
                                    <img src="../img/icons/session-iceblue.svg" alt="">
                                </div>
                                <span>Sessioni Disponibili</span>
                            </a>
                        </div>
                    </div>

                    <div class="appointments-section">
                        <h2 class="section-title">Prossime Prenotazioni</h2>
                        <div class="appointments-list">
                            <?php
                            $stmt_main = $database->prepare("SELECT * FROM schedule 
                                        INNER JOIN appointment ON schedule.scheduleid=appointment.scheduleid 
                                        INNER JOIN patient ON patient.pid=appointment.pid 
                                        INNER JOIN doctor ON schedule.docid=doctor.docid 
                                        WHERE patient.pid=? AND schedule.scheduledate>=? 
                                        ORDER BY schedule.scheduledate ASC LIMIT 5");
                            $result = $stmt_main->execute([$userid, $today]);
                            
                            if($result->num_rows == 0){
                                echo '<div class="empty-state">
                                    <img src="../img/notfound.svg" alt="Nessuna prenotazione">
                                    <h3>Nessuna prenotazione</h3>
                                    <p>Non hai ancora prenotazioni in programma</p>
                                    <a href="schedule.php" class="btn-book">Prenota Ora</a>
                                </div>';
                            } else {
                                while($row = $result->fetch_assoc()){
                                    $apponum = $row["apponum"];
                                    $title = $row["title"];
                                    $docname = $row["docname"];
                                    $scheduledate = $row["scheduledate"];
                                    $scheduletime = $row["scheduletime"];
                                    
                                    echo '<div class="appointment-item">
                                        <div class="appo-number">'.$apponum.'</div>
                                        <div class="appo-details">
                                            <p class="appo-title">'.htmlspecialchars(substr($title, 0, 35)).'</p>
                                            <p class="appo-doctor">Dr. '.htmlspecialchars(substr($docname, 0, 25)).'</p>
                                        </div>
                                        <div class="appo-datetime">
                                            <p class="appo-date">'.formatDateItalian($scheduledate, 'short').'</p>
                                            <p class="appo-time">'.substr($scheduletime, 0, 5).'</p>
                                        </div>
                                    </div>';
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
