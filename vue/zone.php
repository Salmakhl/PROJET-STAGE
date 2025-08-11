<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');  // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
    exit();
}

?>

<!DOCTYPE html>
<html lang='fr'>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <link rel="stylesheet" href='style.css'>
    <style>
        body {
                text-align: center;
            }
    </style>
    
</head>
<body>
    <div id="menu">
                <button class='but' name='cnx' onclick="window.location.href='test_oracle_mysql.php'"><i id='i' class="fa-solid fa-database"></i><p>Vérifier cnx</p></button>
                <button class='but' name='home' onclick="window.location.href='index.php'"><i id='i' class="fa-solid fa-house"></i><p>Acceuil</p></button>
                <button class='but' name='ot' onclick="window.location.href='ot.php'"><i id='i' class="fa-brands fa-creative-commons-nd"></i><p>OT</p></button>
                <button class='but' name='equi' onclick="window.location.href='equipement.php'"><i id='i' class="fa-solid fa-hammer"></i><p>Équipement</p></button>
                <button class='but' name='inter' onclick="window.location.href='inter.php'"><i id='i' class="fa-solid fa-tools"></i><p>Intervention</p></button>
                <button class='but' name='empc' onclick="window.location.href='empc.php'"><i id='i'  class="fa-solid fa-list-check"></i><p>Employés charge</p></button>
                <button class='but' name ='emp' onclick="window.location.href='employes.php'"><i id='i' class="fa-solid fa-user"></i><p>Employés</p></button>
                <button class='but' name ='zone' onclick="window.location.href='zone.php'"><i id='i' class="fa-solid fa-solid fa-thumbtack"></i><p>Zone</p></button> 
                <button class='but' name ='cpt' onclick="window.location.href='vue/compt.php'"><i id='i' class="fa-solid fa-user"></i><p>Compt</p></button> 
                
      </div>
    <form class='p'  method='POST' action=''>
        <button name='excel_bt' disabled>télécharger fichier excel</button>
    </form>
    <div>
        <?php 
            if(isset($_POST['excel_bt'])){
                include '../upload_excel/zone_excel.php';
            }
           
        ?>
        <div class="container">
            <div class="row">
                <!-- First Table: Zones -->
                <div class="col-md-6">
                    <?php include '../model/get_zone.php'; ?>
                </div>

                <!-- Second Table: Ateliers -->
                <div class="col-md-6">
                    <?php include '../model/get_at.php'; ?>
                </div>
            </div>
        </div>
        
    
</body>
</html>