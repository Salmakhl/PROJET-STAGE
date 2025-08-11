<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');  
    exit();
}

if (isset($_POST['logout'])) {
    // Détruit la session
    session_start();
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employés en Charge</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <script src="dtable.js"></script>
    <link rel="stylesheet" href='style.css'>
    <style>
        #fr {
            max-width: 600px;
            margin: 30px ;
            padding: 20px;
            /* background-color: #f4f4f4;  */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            font-family: 'Arial', sans-serif;
        }
        
        #fr input[type="text"], #fr select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px; 
            border: 1px solid #ddd; 
            border-radius: 4px;
            font-size: 16px; 
            background-color: #fff; 
            transition: border-color 0.3s ease; 
        }

        #fr input[type="text"]:focus, #fr select:focus {
            border-color: #3498db; 
            outline: none; 
        }
        
        .emp {
            font-size: 16px;
            color: #333; 
            margin-bottom: 10px; 
            padding: 10px;
            background-color: #f9f9f9;
            border-left: 5px solid #3498db; 
            font-family: 'Arial', sans-serif; 
        }

        .emp:first-of-type {
            font-weight: bold; 
            font-size: 18px; 
        }      
        .emp:hover {
            background-color: #e6f2ff; 
        }
        #d1{
            display:flex;
            flex-direction:row;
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
                <button class='but' name ='cpt' onclick="window.location.href='compte.php'"><i id='i' class="fa-solid fa-user"></i><p>Compte</p></button> 
                 
                
      </div>
    <form class='p'  method='POST' action=''>
        <button name='excel_bt'disabled >télécharger fichier excel</button>
    </form><BR>
    <?php
    include '../model/get_empc.php' ;
    ?>


</body>
</html>
