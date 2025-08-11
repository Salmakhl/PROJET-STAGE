<?php
    require '../../vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\IOFactory;
    use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

    $hostname = "localhost";
    $username = "SYSTEM"; 
    $password = "new_password"; 
    $database = "XE"; 


    $conn = oci_connect($username, $password, $hostname . "/" . $database);

    if (!$conn) {
        $e = oci_error();
        die("Could not connect to Oracle: " . $e['message']);
    }


    $filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\Sélecteur des interventions-0-30968958.xlsx'; 


    $spreadsheet = IOFactory::load($filePath);


    $sheet = $spreadsheet->getActiveSheet();


    foreach ($sheet->getRowIterator(0) as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        
        $values = [];
        foreach ($cellIterator as $cell) {
            $values[] = $cell->getFormattedValue();
        }



        $sql = "INSERT INTO intervention (CODE_INTER, DESC_INTER, CODE_TYPE, CODE_CLASSE, GAMME, LIEN_VERS_DEVI) 
        VALUES (:CODE_INTER, :DESC_INTER, :CODE_TYPE, :CODE_CLASSE, :GAMME, :LIEN_VERS_DEVI)";
        $stid = oci_parse($conn, $sql);

        // Ensure each value is bound correctly
        oci_bind_by_name($stid, ":CODE_INTER", $values[0]);
        oci_bind_by_name($stid, ":DESC_INTER", $values[1]);  
        oci_bind_by_name($stid, ":CODE_TYPE", $values[2]);
        oci_bind_by_name($stid, ":CODE_CLASSE", $values[3]);
        oci_bind_by_name($stid, ":GAMME", $values[4]);
        oci_bind_by_name($stid, ":LIEN_VERS_DEVI", $values[5]);

        // Execute the query
        $success = oci_execute($stid);
    }
        if (!$success) {
            $error = oci_error($stid);
            echo "Error inserting row: " . $error['message'];
        } else {
            echo "Row inserted successfully!";
        }

    // Close the Oracle connection
    oci_free_statement($stid);
    oci_close($conn);

    echo "Data inserted successfully!";
?>
