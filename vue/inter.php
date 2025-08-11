<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');  // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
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
        
        #d1{
            display:flex;
            flex-direction:row;
            gap: 50px;;
        }

      .int{
            font-size: 16px;
            color: #333; 
            margin-bottom: 10px; 
            padding: 10px;
            background-color: #f9f9f9;
            border-left: 5px solid #3498db; 
            font-family: 'Arial', sans-serif; 
        }

        .int:first-of-type {
            font-weight: bold; 
            font-size: 18px; 
        }      
        .int:hover {
            background-color: #e6f2ff; 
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
        <button name='excel_bt' disabled>télécharger fichier excel</button>
    </form>

    <BR>
    <div>
        <?php 
            if(isset($_POST['excel_bt'])){
                include '../upload_excel/zone_excel.php';
            }
           
        ?>
        <div class="container">
            <div class="row">
                <div class="col-md-10">
                    <div id='d1'>
                        <form method='post' action='../model/get_intervention.php' id='fr'>
                        <h3>Ajouter  une intervention</h3>
                            type :
                            <select name="ty" id="">
                                <option value="">CD</option>
                                <option value="">CR</option>
                                <option value="">CU</option>
                                <option value="">IP</option>
                                <option value="">PC</option>
                                <option value="">PL</option>
                                <option value="">PR</option>
                                <option value="">PS</option>
                                <option value="">SE</option>
                                <option value="">SP</option>
                                <option value="">TA</option>
                                <option value="">TM</option>
                                <option value="">TN</option>
                                <option value="">TR</option>
                            </select>
                            classe:
                            <select name='cla'>
                                    <option value=''>Toutes</option>
                                    <option value='AUTO'>AUTO</option>
                                    <option value='BTM'>BTM</option>
                                    <option value='CAOU'>CAOU</option>
                                    <option value='CHAU'>CHAU</option>
                                    <option value='ELEC'>ELEC</option>
                                    <option value='ELMC'>ELMC</option>
                                    <option value='ENGN'>ENGN</option>
                                    <option value='GLUB'>GLUB</option>
                                    <option value='GRAI'>GRAI</option>
                                    <option value='INFO'>INFO</option>
                                    <option value='INST'>INST</option>
                                    <option value='MECA'>MECA</option>
                                    <option value='REVT'>REVT</option>
                                    <option value='ROND'>ROND</option>
                                    <option value='SVGN'>SVGN</option>
                                    <option value='THER'>THER</option>
                                    <option value='TUYA'>TUYA</option>
                                </select>
                            famille :
                            <?php
                               include '../db/db.php';
                                $query = "SELECT DESC_F FROM famille";  // Adjust this query to your needs
                                $stmt = oci_parse($connection, $query);
                                oci_execute($stmt);

                                echo "<select name='descf' id='familleSelect' class='form-select' style='width: 100%;'>";
                                echo "<option value=''>Select famille</option>";  // Placeholder
                                while ($row = oci_fetch_assoc($stmt)) {
                                    echo "<option value='{$row['DESC_F']}'>{$row['DESC_F']}</option>";
                                }
                                echo "</select>";
                            ?>
                            Description
                            <input type="text" name='desci'>
                            Gamme :
                            <select name="gamme" id="">
                                <option value="oui">oui</option>
                                <option value="non">non</option>
                            </select>
                            lien vers devis :
                            <select name="lvd" id="">
                                <option value="oui">oui</option>
                                <option value="non">non</option>
                            </select>
                            <button class='but' name='ajouter'>Ajouter</button>
                        </form>
                    </div>
                    
                    
                </div>
            </div>
        </div>
        <div id=''>
            <?php include '../model/get_intervention.php'; ?>
                        
        </div>
        <div id='d1'>
        <?php include '../model/get_cl_ty.php'; ?></div>
<script>
$(document).ready(function() {
    // Initialize Select2 on the dropdown
    $('#familleSelect').select2();
});
</script>

</body>
</html>