<?php
    session_start();
    if (!isset($_SESSION['username'])) {
        header('Location: login.php');  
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
        /* Style global pour le formulaire */
        .fr {
            max-width: 600px;
            margin: 30px ;
            padding: 20px;
            /* background-color: #f4f4f4;  */
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            font-family: 'Arial', sans-serif;
        }
        
        .fr input[type="text"], .fr select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px; 
            border: 1px solid #ddd; 
            border-radius: 4px;
            font-size: 16px; 
            background-color: #fff; 
            transition: border-color 0.3s ease; 
        }

        .fr input[type="text"]:focus, .fr select:focus {
            border-color: #3498db; 
            outline: none; 
        }
        .equi {
            font-size: 16px;
            color: #333; 
            margin-bottom: 10px; 
            padding: 10px;
            background-color: #f9f9f9;
            border-left: 5px solid #3498db; 
            font-family: 'Arial', sans-serif; 
        }

        .equi:first-of-type {
            font-weight: bold; 
            font-size: 18px; 
        }      
        .equi:hover {
            background-color: #e6f2ff; 
        }
        #d1 form{
            display:flex;
            flex-direction:row !important;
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
    <div id='d1'>
    <form method='post' action='../model/get_equi.php'>
    <div class="fr">
        <h3>Ajouter un equipement</h3>
        description d'equipement :
        <input type="text" name='desc_e' required>
        Etat : 
        <select name="etat_e" id="etatSelect" required>
            <option value="urgent">urgent</option>
            <option value="normal">normal</option>
        </select>
        Niveau:
        <select name="niv" id="nivSelect" required>
            <option value="1">1</option>
            <option value="2">2</option>
            <option value="3">3</option>
            <option value="4">4</option>
            <option value="5">5</option>
            <option value="6">6</option>
        </select>

        Parent:
        <select name="equi" class="form-select" style="width: 100%;" id="parentSelect">
            <option value="">Select equipement</option>
        </select>

        date de maj :
        <input type="date" name='dmaj' required>
    </div>
    <div class="fr">
        famille :
        <?php
        include '../db/db.php';
        $query = "SELECT DESC_F FROM famille";  
        $stmt = oci_parse($connection, $query);
        oci_execute($stmt);

        echo "<select name='descf' id='equipementSelect' class='form-select' style='width: 100%;' required>";
        echo "<option value=''>Select famille</option>";  
        while ($row = oci_fetch_assoc($stmt)) {
            echo "<option value='{$row['DESC_F']}'>{$row['DESC_F']}</option>";
        }
        echo "</select>";
        ?>
        Type :
        <select name="type_e" id="typeSelect" required>
            <option value="Technique">Technique</option>
            <option value="Geographique">Geographique</option>
        </select>
        Atelier :
        <?php
        include '../db/db.php';
        $query = "SELECT CODE_AT FROM atelier";  
        $stmt = oci_parse($connection, $query);
        oci_execute($stmt);

        echo "<select name='atelier' id='atSelect' class='form-select' style='width: 100%;' required>";
        echo "<option value=''>Select ATELIER</option>";  
        while ($row = oci_fetch_assoc($stmt)) {
            echo "<option value='{$row['CODE_AT']}'>{$row['CODE_AT']}</option>";
        }
        echo "</select>";
        ?>
        <button class='but' name='ajouter'>Ajouter</button>
    </div>
</form>

    </div>

    <div>
        <?php include '../model/get_equi.php'; ?>
    </div>
                
                    
                
               
                
<script>
    document.getElementById('nivSelect').addEventListener('change', function() {
    var niv = this.value;
    var xhr = new XMLHttpRequest();
    xhr.open('POST', '../model/get_equi.php', true);
    xhr.setRequestHeader('Content-type', 'application/x-www-form-urlencoded');
    
    xhr.onreadystatechange = function() {
        if (xhr.readyState === 4 && xhr.status === 200) {
            document.getElementById('parentSelect').innerHTML = xhr.responseText;

           
            $('#parentSelect').select2({
                allowClear: true
            });
        }
    };
    
    xhr.send('niv=' + encodeURIComponent(niv));
});

</script>
<script>

    $(document).ready(function() {
        $('#equipementSelect').select2({
            placeholder: 'Select equipement', 
            allowClear: true                
        });
    });
    $(document).ready(function() {
        $('#atSelect').select2({
            placeholder: 'Select equipement', 
            allowClear: true                
        });
    });

</script>
</body>
</html>