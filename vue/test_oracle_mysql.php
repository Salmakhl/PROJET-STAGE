<?php
    session_start();

    if (!isset($_SESSION['username'])) {
        header('Location: login.php');  // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
        exit();
    }
    include '../db/db.php';
    $message ='';

    if (!$connection) {
        $error = oci_error();
        die( $message = "Échec de la connexion Oracle , erreur : " . $error['message']);
    }

    $message = "Connecté à Oracle avec succès! ╰(*°▽°*)╯";
    oci_close($connection);

    include '../db/db_mysql.php';
    $mes='';
    if ($connection_mysql->connect_error) {
        die("Échec de la connexion MySQL : " . $mysql_conn->connect_error);
    }
    else{ $mes ='Connecté à MySql avec succès! ╰(*°▽°*)╯';}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message au Centre</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <link rel="stylesheet" href='style.css'>
    <style>
       
        .message {
            text-align: center;
            margin-top:100px;
            justify-content:center;
            font-size: 24px;
        }
        .welcome-container {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        height: 100vh;
        padding-left: 20px;
        margin-top: -90px;
        }

        .welcome-container h1 {
            font-size:26px;
            font-weight: 700;
            color: #1E3A5F;
            background: linear-gradient(45deg, #1E3A5F, #4E73DF);
            padding: 20px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .welcome-container h1:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.2);
        }

        .welcome-container h1 span {
            color: #fff;
            font-size: 1em;
        }
        
    </style>
    
</head>
<body>
<div id="menu">
                <button class='but' name='cnx' onclick="window.location.href='test_oracle.php'"><i id='i' class="fa-solid fa-database"></i><p>Vérifier cnx</p></button>
                <button class='but' name='home' onclick="window.location.href='index.php'"><i id='i' class="fa-solid fa-house"></i><p>Acceuil</p></button>
                <button class='but' name='ot' onclick="window.location.href='ot.php'"><i id='i' class="fa-brands fa-creative-commons-nd"></i><p>OT</p></button>
                <button class='but' name='equi' onclick="window.location.href='equipement.php'"><i id='i' class="fa-solid fa-hammer"></i><p>Équipement</p></button>
                <button class='but' name='inter' onclick="window.location.href='inter.php'"><i id='i' class="fa-solid fa-tools"></i><p>Intervention</p></button>
                <button class='but' name='empc' onclick="window.location.href='empc.php'"><i id='i'  class="fa-solid fa-list-check"></i><p>Employés charge</p></button>
                <button class='but' name ='emp' onclick="window.location.href='employes.php'"><i id='i' class="fa-solid fa-user"></i><p>Employés</p></button>
                <button class='but' name ='zone' onclick="window.location.href='zone.php'"><i id='i' class="fa-solid fa-solid fa-thumbtack"></i><p>Zone</p></button>
                <button class='but' name ='cpt' onclick="window.location.href='compt.php'"><i id='i' class="fa-solid fa-user"></i><p>Compt</p></button> 

      </div>
    <div class="message"><?php echo $message ;?></div><br><br>
    <div class="message"><?php echo $mes ;?></div><br><br>
    
</body>
<foot>
<div class="welcome-container">
           <h1>Powered by : <span>Salma Khlifi</span></h1>
        </div>

</foot>
</html>
