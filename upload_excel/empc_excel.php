
<?php
    require '../../vendor/autoload.php';

    use PhpOffice\PhpSpreadsheet\IOFactory;
    use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
    use PhpOffice\PhpSpreadsheet\Spreadsheet;

    $hostname = "localhost";
    $username = "SYSTEM"; 
    $password = "0000"; 
    $database = "XE"; 


    $conn = oci_connect($username, $password, $hostname . "/" . $database);

    if (!$conn) {
        $e = oci_error();
        die("Could not connect to Oracle: " . $e['message']);
    }


    $filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\empc_charge.xlsx'; 


    $spreadsheet = IOFactory::load($filePath);


    $sheet = $spreadsheet->getActiveSheet();


    foreach ($sheet->getRowIterator(1) as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        
        $values = [];
        foreach ($cellIterator as $cell) {
            $values[] = $cell->getFormattedValue();
        }


        $sql = "BEGIN inserer_empc(:date_e ,:usine ,:matr_rh ,:ts ,:cout ,:ts_cout ,:n_ot); END;";        
        $stid = oci_parse($conn, $sql);

        oci_bind_by_name($stid, ":date_e", $values[0]);
        oci_bind_by_name($stid, ":usine", $values[1]); 
        oci_bind_by_name($stid, ":matr_rh", $values[2]); 
        oci_bind_by_name($stid, ":ts", $values[3]); 
        oci_bind_by_name($stid, ":cout", $values[4]); 
        oci_bind_by_name($stid, ":ts_cout", $values[5]); 
        oci_bind_by_name($stid, ":n_ot", $values[6]); 
 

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
