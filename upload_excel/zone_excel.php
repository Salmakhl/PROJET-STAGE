<?php
require '../../vendor/autoload.php'; 

    use PhpOffice\PhpSpreadsheet\IOFactory;
 
    if (isset($_POST['up'])) {
        $field = $_FILES['excelFile']['tmp_name'];
        echo "<pre>";
        print_r($_FILES);
        echo "</pre>";
   
        if (file_exists($field)) {
            $spreadsheet = IOFactory::load($field);
            $sheet = $spreadsheet->getActiveSheet();
            $data = $sheet->toArray();


            array_shift($data);
    
            $conn = oci_connect('SYSTEM', 'new_password', 'localhost/XE'); 
    
            foreach ($data as $row) {
   
                $sql = "INSERT INTO zone (CODE_ZONE, DESC_ZONE, CODE_ENTITE, GRP_ZONE) 
                        VALUES (:codez, :descz, :code_e, :grp_z)";
                

                $stmt = oci_parse($conn, $sql);
                oci_bind_by_name($stmt, ':codez', $row[0]);
                echo "🟢 hihhihi (before binding DESC_ZONE).<br>";
                oci_bind_by_name($stmt, ':descz', $row[1]);
                oci_bind_by_name($stmt, ':code_e', $code_entite);
                oci_bind_by_name($stmt, ':grp_z', $row[3]);
                
                oci_execute($stmt);
            }
            
    
            oci_close($conn);
            echo "Data inserted successfully!";
            echo count($row[0]);
        } else {
            echo "Le fichier n'existe pas ou n'a pas pu être téléchargé.";
        }
        } else {
            echo "Erreur dans le téléchargement du fichier.";
        }
        
    
    

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import Excel</title>
    <style>
        body {
            text-align: center;
        }
        input[type="file"], button {
            background-color: #1E3A5F;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
        }
        input[type="file"]:hover, button:hover {
            background-color: white;
            color: black;
            border: 2px solid #1E3A5F;
        }
        .bt{
            border: 2px solid #1E3A5F;
        }
    </style>
</head>
<body>

<h2>Importer un fichier Excel</h2>

<form action="" method="POST" enctype="multipart/form-data">
    <input type="file" name="excelFile" id="excelFile" accept=".xls,.xlsx">
    <button type="submit" name="up" class="btn bt">Upload</button>
</form>


</body>
</html>



