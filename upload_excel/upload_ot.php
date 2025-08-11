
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


    $filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\Sélecteur des OT 2 .xlsx'; 


    $spreadsheet = IOFactory::load($filePath);


    $sheet = $spreadsheet->getActiveSheet();


    foreach ($sheet->getRowIterator(1) as $row) {
        $cellIterator = $row->getCellIterator();
        $cellIterator->setIterateOnlyExistingCells(false);

        
        $values = [];
        foreach ($cellIterator as $cell) {
            $values[] = $cell->getFormattedValue();
        }

        // Convert to Oracle-friendly format




        $sql = "BEGIN AJOUTER_OT(
            :n_ot, :Etat, :Des, :equi, :Des_equi, :code_i, TO_DATE(:d_deb,'DD/MM/YYYY HH24:MI:SS'), TO_DATE(:d_prev,'DD/MM/YYYY HH24:MI:SS'), 
            :Nplan, :cout_ajust, :res, :Teps_arr, :perte, :Backlog, :Createur, 
            TO_DATE(:date_fin,'DD/MM/YYYY HH24:MI:SS'), :prio, :ndi, TO_DATE(:date_rap,'DD/MM/YYYY HH24:MI:SS'), :d_plan, TO_DATE(:date_dern_maj,'DD/MM/YYYY HH24:MI:SS'), 
            TO_DATE(:date_fin_prevue,'DD/MM/YYYY HH24:MI:SS'), TO_DATE(:date_dern_imp ,'DD/MM/YYYY HH24:MI:SS'), TO_DATE(:date_dern_feed,'DD/MM/YYYY HH24:MI:SS')); END;";        
        $stid = oci_parse($conn, $sql);

        oci_bind_by_name($stid, ":n_ot", $values[0]);
        oci_bind_by_name($stid, ":Etat", $values[1]); 
        oci_bind_by_name($stid, ":Des", $values[2]); 
        oci_bind_by_name($stid, ":equi", $values[3]); 
        oci_bind_by_name($stid, ":Des_equi", $values[4]); 
        oci_bind_by_name($stid, ":code_i", $values[5]); 
        oci_bind_by_name($stid, ":d_deb", $date_debut);
        oci_bind_by_name($stid, ":d_prev", $date_prev);
        oci_bind_by_name($stid, ":Nplan", $n_plan);
        oci_bind_by_name($stid, ":cout_ajust", $values[9]); 
        oci_bind_by_name($stid, ":res", $values[10]); 
        oci_bind_by_name($stid, ":Teps_arr", $values[11]); 
        oci_bind_by_name($stid, ":perte", $values[12]); 
        oci_bind_by_name($stid, ":Backlog", $values[13]); 
        oci_bind_by_name($stid, ":Createur", $values[14]); 
        oci_bind_by_name($stid, ":date_fin", $date_fin);
        oci_bind_by_name($stid, ":prio", $values[16]); 
        oci_bind_by_name($stid, ":ndi", $values[17]); 
        oci_bind_by_name($stid, ":date_rap", $values[18]);
        oci_bind_by_name($stid, ":d_plan", $values[19]);
        oci_bind_by_name($stid, ":date_dern_maj", $values[20]);
        oci_bind_by_name($stid, ":date_fin_prevue", $values[21]);
        oci_bind_by_name($stid, ":date_dern_imp", $values[22]);
        oci_bind_by_name($stid, ":date_dern_feed", $values[23]);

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
