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


    $filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\Sélecteur des équipements.xlsx'; 


    $spreadsheet = IOFactory::load($filePath);


    $sheet = $spreadsheet->getActiveSheet();


    foreach ($sheet->getRowIterator(0) as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        
        $values = [];
        foreach ($cellIterator as $cell) {
            $values[] = $cell->getFormattedValue();
        }

        $date_value = date('d-M-Y', strtotime($values[10])); // Convert to Oracle-friendly format




        $sql = "BEGIN ajouter_equipement(:CODE_BAR, :DESC_EQUI, :ETAT, :NIV, :PARENT, :DESC_P, :CODE_F, :DESCF, :CODE_A, :CODE_EQUI, :DATE_DERN, :REP, :TY_EQ); END;";
        $stid = oci_parse($conn, $sql);

        // Ensure each value is bound correctly
        oci_bind_by_name($stid, ":CODE_BAR", $values[0]);
        oci_bind_by_name($stid, ":DESC_EQUI", $values[1]);  
        oci_bind_by_name($stid, ":ETAT", $values[2]);
        oci_bind_by_name($stid, ":NIV", $values[3]);
        oci_bind_by_name($stid, ":PARENT", $values[4]);
        oci_bind_by_name($stid, ":DESC_P", $values[5]);
        oci_bind_by_name($stid, ":CODE_F", $values[6]);
        echo $values[6];
        oci_bind_by_name($stid, ":DESCF", $values[7]);
        oci_bind_by_name($stid, ":CODE_A", $values[8]);
        echo $values[8];
        oci_bind_by_name($stid, ":CODE_EQUI", $values[9]);
        oci_bind_by_name($stid, ":DATE_DERN", $date_value);
        oci_bind_by_name($stid, ":REP", $values[11]);
        oci_bind_by_name($stid, ":TY_EQ", $values[12]);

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
