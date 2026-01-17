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
        
    <title>Sessioni</title>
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
        <?php $current_page = 'schedule'; include('_nav.php'); ?>
        <?php
                $insertkey = "";
                $q = '';
                $searchtype = "Tutte le";
                
                $orderBy = isset($_GET['order']) ? $_GET['order'] : 'date';
                $orderDir = isset($_GET['dir']) ? $_GET['dir'] : 'desc';
                
                $validOrders = ['title', 'doctor', 'date'];
                $validDirs = ['asc', 'desc'];
                if (!in_array($orderBy, $validOrders)) $orderBy = 'date';
                if (!in_array($orderDir, $validDirs)) $orderDir = 'desc';
                
                $orderColumn = match($orderBy) {
                    'title' => 'schedule.title',
                    'doctor' => 'doctor.docname',
                    'date' => 'schedule.scheduledate',
                    default => 'schedule.scheduledate'
                };
                $orderDirSQL = strtoupper($orderDir);
                
                if($_POST && !empty($_POST["search"])){
                    $keyword = htmlspecialchars($_POST["search"]);
                    $keywordLower = strtolower($keyword);
                    $searchParam = "%" . $keywordLower . "%";
                    
                    $sql = "SELECT * FROM schedule INNER JOIN doctor ON schedule.docid=doctor.docid WHERE (LOWER(doctor.docname) LIKE ? OR LOWER(schedule.title) LIKE ? OR CAST(schedule.scheduledate AS TEXT) LIKE ?) ORDER BY $orderColumn $orderDirSQL";
                    $stmt = $database->prepare($sql);
                    $stmt->bind_param("sss", $searchParam, $searchParam, $searchParam);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    
                    $insertkey = $keyword;
                    $searchtype = "Risultati Ricerca : ";
                    $q = '"';
                } else {
                    $result = $database->query("SELECT * FROM schedule INNER JOIN doctor ON schedule.docid=doctor.docid ORDER BY $orderColumn $orderDirSQL");
                }

                $resultCount = ($result && $result->num_rows) ? $result->num_rows : 0;
                ?>
                  
        <div class="dash-body patient-page">
            <div class="page-header">
                <h1 class="page-title">Sessioni Programmate</h1>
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
            
            <div class="search-card">
                <h2>Cerca una Sessione</h2>
                <form action="" method="post" class="search-form">
                    <input type="search" name="search" class="search-input" placeholder="Cerca per medico, esame o data (AAAA-MM-GG)..." list="doctors" value="<?php echo $insertkey ?>">
                    <?php
                        echo '<datalist id="doctors">';
                        $list11 = $database->query("select DISTINCT * from doctor;");
                        $list12 = $database->query("select DISTINCT * from schedule GROUP BY title;");
                        for ($y=0;$y<$list11->num_rows;$y++){
                            $row00=$list11->fetch_assoc();
                            echo "<option value='".$row00["docname"]."'>";
                        };
                        for ($y=0;$y<$list12->num_rows;$y++){
                            $row00=$list12->fetch_assoc();
                            echo "<option value='".$row00["title"]."'>";
                        };
                        echo '</datalist>';
                    ?>
                    <button type="submit" class="search-btn">Cerca</button>
                </form>
            </div>
            
            <div class="content-card">
                <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:15px;">
                    <h3 class="section-title" style="margin:0;">
                        <?php echo $searchtype; ?> Sessioni 
                        <span class="count-badge"><?php echo $resultCount; ?></span>
                        <?php if($insertkey) echo '<span style="font-weight:400;font-size:14px;color:#666;margin-left:10px;">"'.$insertkey.'"</span>'; ?>
                    </h3>
                    <div class="sort-controls" style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
                        <span style="font-size:13px;color:#666;">Ordina:</span>
                        <a href="?order=title&dir=<?php echo ($orderBy=='title' && $orderDir=='asc') ? 'desc' : 'asc'; ?>" 
                           class="login-btn btn sort-btn <?php echo $orderBy=='title' ? 'btn-primary' : 'btn-primary-soft'; ?>" style="padding:8px 14px;font-size:12px;">
                            Esame <?php echo $orderBy=='title' ? ($orderDir=='asc' ? '↑' : '↓') : ''; ?>
                        </a>
                        <a href="?order=doctor&dir=<?php echo ($orderBy=='doctor' && $orderDir=='asc') ? 'desc' : 'asc'; ?>" 
                           class="login-btn btn sort-btn <?php echo $orderBy=='doctor' ? 'btn-primary' : 'btn-primary-soft'; ?>" style="padding:8px 14px;font-size:12px;">
                            Medico <?php echo $orderBy=='doctor' ? ($orderDir=='asc' ? '↑' : '↓') : ''; ?>
                        </a>
                        <a href="?order=date&dir=<?php echo ($orderBy=='date' && $orderDir=='asc') ? 'desc' : 'asc'; ?>" 
                           class="login-btn btn sort-btn <?php echo $orderBy=='date' ? 'btn-primary' : 'btn-primary-soft'; ?>" style="padding:8px 14px;font-size:12px;">
                            Data <?php echo $orderBy=='date' ? ($orderDir=='asc' ? '↑' : '↓') : ''; ?>
                        </a>
                    </div>
                </div>
            </div>
            
            <table border="0" width="100%" style="border-spacing: 0;margin:0;padding:0;">
                <tr style="display:none;">
                    <td colspan="4"></td>
                </tr>
                
                
                
                <tr>
                   <td colspan="4">
                       <center>
                        <div class="abc scroll">
                        <table width="100%" class="sub-table scrolldown" border="0" style="padding: 50px;border:none">
                            
                        <tbody>
                        
                            <?php

                                if($resultCount==0){
                                    echo '<tr>
                                    <td colspan="4">
                                    <br><br><br><br>
                                    <center>
                                    <img src="../img/notfound.svg" width="25%">
                                    
                                    <br>
                                    <p class="heading-main12" style="margin-left: 45px;font-size:20px;color:rgb(49, 49, 49)">Non abbiamo trovato nulla con le parole chiave inserite!</p>
                                    <a class="non-style-link" href="schedule.php"><button  class="login-btn btn-primary-soft btn"  style="display: flex;justify-content: center;align-items: center;margin-left:20px;">&nbsp; Mostra tutte le Sessioni &nbsp;</font></button>
                                    </a>
                                    </center>
                                    <br><br><br><br>
                                    </td>
                                    </tr>';
                                    
                                }
                                else{
                                for ( $x=0; $x<$resultCount; $x++){
                                    echo "<tr>";
                                    for($q=0;$q<3;$q++){
                                        $row=$result->fetch_assoc();
                                        if (!$row){
                                            break;
                                        }
                                        $scheduleid=$row["scheduleid"];
                                        $title=$row["title"];
                                        $docname=$row["docname"];
                                        $scheduledate=$row["scheduledate"];
                                        $scheduletime=$row["scheduletime"];

                                        if($scheduleid==""){
                                            break;
                                        }

                                        $isPast = $scheduledate < $today;
                                        $cardStyle = $isPast ? 'background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%); opacity: 0.85;' : 'background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);';
                                        $statusBadge = $isPast 
                                            ? '<span style="background:#9ca3af;color:white;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:600;">PASSATA</span>' 
                                            : '<span style="background:#10B981;color:white;padding:3px 10px;border-radius:12px;font-size:11px;font-weight:600;">DISPONIBILE</span>';
                                        $bookBtn = $isPast 
                                            ? '<button class="login-btn btn" style="padding-top:11px;padding-bottom:11px;width:100%;background:#9ca3af;color:white;cursor:not-allowed;" disabled>Non Prenotabile</button>' 
                                            : '<a href="booking.php?id='.$scheduleid.'" ><button class="login-btn btn-primary-soft btn" style="padding-top:11px;padding-bottom:11px;width:100%"><font class="tn-in-text">Prenota Ora</font></button></a>';

                                        echo '
                                        <td style="width: 25%;">
                                                <div  class="dashboard-items search-items" style="'.$cardStyle.'" >
                                                
                                                    <div style="width:100%">
                                                            <div class="h1-search" style="display:flex;justify-content:space-between;align-items:center;">
                                                                '.substr($title,0,21).' '.$statusBadge.'
                                                            </div><br>
                                                            <div class="h3-search">
                                                                '.substr($docname,0,30).'
                                                            </div>
                                                            <div class="h4-search">
                                                                '.formatDateItalian($scheduledate, 'medium').'<br>Inizio: <b>@'.substr($scheduletime,0,5).'</b> (24h)
                                                            </div>
                                                            <br>
                                                            '.$bookBtn.'
                                                    </div>
                                                            
                                                </div>
                                            </td>';

                                    }
                                    echo "</tr>";
                                    
                                    
                                    // echo '<tr>
                                    //     <td> &nbsp;'.
                                    //     substr($title,0,30)
                                    //     .'</td>
                                        
                                    //     <td style="text-align:center;">
                                    //         '.substr($scheduledate,0,10).' '.substr($scheduletime,0,5).'
                                    //     </td>
                                    //     <td style="text-align:center;">
                                    //         '.$nop.'
                                    //     </td>

                                    //     <td>
                                    //     <div style="display:flex;justify-content: center;">
                                        
                                    //     <a href="?action=view&id='.$scheduleid.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-view"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Visualizza</font></button></a>
                                    //    &nbsp;&nbsp;&nbsp;
                                    //    <a href="?action=drop&id='.$scheduleid.'&name='.$title.'" class="non-style-link"><button  class="btn-primary-soft btn button-icon btn-delete"  style="padding-left: 40px;padding-top: 12px;padding-bottom: 12px;margin-top: 10px;"><font class="tn-in-text">Annulla Sessione</font></button></a>
                                    //     </div>
                                    //     </td>
                                    // </tr>';
                                    
                                }
                            }
                                 
                            ?>
 
                            </tbody>

                        </table>
                        </div>
                        </center>
                   </td> 
                </tr>
                       
                        
                        
            </table>
        </div>
    </div>

    </div>

</body>
</html>
