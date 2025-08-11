 <?php

    // require '../../vendor/autoload.php';

    // use PhpOffice\PhpSpreadsheet\IOFactory;
    // use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
    // use PhpOffice\PhpSpreadsheet\Spreadsheet;

    // $hostname = "localhost";
    // $username = "SYSTEM"; 
    // $password = "new_password"; 
    // $database = "XE"; 

    // // Create the Oracle connection
    // $conn = oci_connect($username, $password, $hostname . "/" . $database);

    // if (!$conn) {
    //     $e = oci_error();
    //     die("Could not connect to Oracle: " . $e['message']);
    // }


    // $filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\famille.xlsx'; 


    // $spreadsheet = IOFactory::load($filePath);

    // $sheet = $spreadsheet->getActiveSheet();


    // foreach ($sheet->getRowIterator(0) as $row) {
    //     $cellIterator = $row->getCellIterator();
    //     $cellIterator->setIterateOnlyExistingCells(false);

    //     // Collect values from each column
    //     $values = [];
    //     foreach ($cellIterator as $cell) {
    //         $values[] = $cell->getFormattedValue();
    //     }

        
    //     $code_fam = $values[0];
    //     $desc_f = $values[1];

        
    //     $sql = "INSERT INTO famille (desc_f , code_f) VALUES (:desc_f  ,:code_f)";
    //     $stid = oci_parse($conn, $sql);

    
    //     oci_bind_by_name($stid, ":code_f", $code_fam);
    //     oci_bind_by_name($stid, ":desc_f", $desc_f);
        

        
    //     $result = oci_execute($stid);

    //     if (!$result) {
    //         $e = oci_error($stid);
    //         echo "Error inserting row: " . $e['message'] . "\n";
    //     }
    // }

    // // Close the Oracle connection
    // oci_free_statement($stid);
    // oci_close($conn);

    // echo "Data inserted successfully!";
?> 
<?php
include '../db/db_mysql.php'; 
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;


$filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\famille.xlsx';


$spreadsheet = IOFactory::load($filePath);
$sheet = $spreadsheet->getActiveSheet();

if (!$connection_mysql) {
    die("Erreur de connexion à MySQL : " . mysqli_connect_error());
}

$insert_query1 = "CREATE TABLE famille (code_f varchar(20), desc_f varchar(200))";
$insert_stmt1 = $connection_mysql->prepare($insert_query1);
$insert_query = "INSERT INTO famille (code_f, desc_f) VALUES (?, ?)";
$insert_stmt = $connection_mysql->prepare($insert_query);

if (!$insert_stmt) {
    die("Erreur lors de la préparation de la requête : " . $connection_mysql->error);
}


foreach ($sheet->getRowIterator(2) as $row) { 
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false);

  
    $values = [];
    foreach ($cellIterator as $cell) {
        $values[] = $cell->getFormattedValue();
    }


    $code_fam = trim($values[0]);
    $desc_f = trim($values[1]);

    if (empty($code_fam) || empty($desc_f)) {
       
    }

    // Exécuter la requête
    $insert_stmt->bind_param("ss", $code_fam, $desc_f);
    $resulte1= $insert_stmt1->execute();
    $result = $insert_stmt->execute();

    if (!$result) {
        echo "Erreur d'insertion : " . $insert_stmt->error . "\n";
    }
}

// Fermer la connexion
$insert_stmt->close();
$connection_mysql->close();

echo "Données insérées avec succès dans MySQL !";
?>

?>
