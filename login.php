<?php
session_start();

$_SESSION["user"]="";
$_SESSION["usertype"]="";

date_default_timezone_set('Europe/Rome');
$date = date('Y-m-d');
$_SESSION["date"]=$date;

include("connection.php");

$error='<label for="promter" class="form-label">&nbsp;</label>';

if($_POST && isset($_POST['useremail']) && isset($_POST['userpassword'])){
    $email=$_POST['useremail'];
    $password=$_POST['userpassword'];
    
    $stmt = $database->prepare("select * from webuser where email=?");
    $result = $stmt->execute([$email]);
    
    if($result->num_rows==1){
        $utype=$result->fetch_assoc()['usertype'];
        if ($utype=='p'){
            $stmt = $database->prepare("select * from patient where pemail=? and ppassword=?");
            $checker = $stmt->execute([$email, $password]);
            if ($checker->num_rows==1){
                $_SESSION['user']=$email;
                $_SESSION['usertype']='p';
                header('location: patient/index.php');
                exit;
            }else{
                $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Credenziali errate: Email o password non validi</label>';
            }
        }elseif($utype=='a'){
            $stmt = $database->prepare("select * from admin where aemail=? and apassword=?");
            $checker = $stmt->execute([$email, $password]);
            if ($checker->num_rows==1){
                $_SESSION['user']=$email;
                $_SESSION['usertype']='a';
                header('location: admin/index.php');
                exit;
            }else{
                $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Credenziali errate: Email o password non validi</label>';
            }
        }elseif($utype=='d'){
            $stmt = $database->prepare("select * from doctor where docemail=? and docpassword=?");
            $checker = $stmt->execute([$email, $password]);
            if ($checker->num_rows==1){
                $_SESSION['user']=$email;
                $_SESSION['usertype']='d';
                header('location: doctor/index.php');
                exit;
            }else{
                $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Credenziali errate: Email o password non validi</label>';
            }
        }
    }else{
        $error='<label for="promter" class="form-label" style="color:rgb(255, 62, 62);text-align:center;">Nessun account trovato con questa email.</label>';
    }
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/animations.css">  
    <link rel="stylesheet" href="css/main.css">  
    <link rel="stylesheet" href="css/login.css">
        
    <title>Accedi - MediPrenota</title>
</head>
<body>
    <center>
    <div class="container">
        <table border="0" style="margin: 0;padding: 0;width: 60%;">
            <tr>
                <td>
                    <p class="header-text">Bentornato!</p>
                </td>
            </tr>
        <div class="form-body">
            <tr>
                <td>
                    <p class="sub-text">Accedi con le tue credenziali per continuare</p>
                </td>
            </tr>
            <tr>
                <form action="" method="POST" >
                <td class="label-td">
                    <label for="useremail" class="form-label">Email: </label>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <input type="email" name="useremail" class="input-text" placeholder="Indirizzo Email" required>
                </td>
            </tr>
            <tr>
                <td class="label-td">
                    <label for="userpassword" class="form-label">Password: </label>
                </td>
            </tr>

            <tr>
                <td class="label-td">
                    <input type="Password" name="userpassword" class="input-text" placeholder="Password" required>
                </td>
            </tr>


            <tr>
                <td><br>
                <?php echo $error ?>
                </td>
            </tr>

            <tr>
                <td>
                    <input type="submit" value="Accedi" class="login-btn btn-primary btn">
                </td>
            </tr>
        </div>
            <tr>
                <td>
                    <br>
                    <label for="" class="sub-text" style="font-weight: 280;">Non hai un account? </label>
                    <a href="signup.php" class="hover-link1 non-style-link">Registrati</a>
                    <br><br><br>
                </td>
            </tr>
                    </form>
        </table>

    </div>
</center>
</body>
</html>
