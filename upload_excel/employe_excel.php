<?php
// Include the required files from PhpSpreadsheet
require '../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

$hostname = "localhost";
$username = "SYSTEM"; // Oracle DB username
$password = "new_password"; // Oracle DB password
$database = "XE"; // Oracle SID or Service name

// Create the Oracle connection
$conn = oci_connect($username, $password, $hostname . "/" . $database);

if (!$conn) {
    $e = oci_error();
    die("Could not connect to Oracle: " . $e['message']);
}

// Path to the Excel file
$filePath = 'C:\Users\kkech\Desktop\EXCEL FOLDER\Sélecteur des employés-0-39863549.xlsx'; // Replace with your Excel file path

// Load the Excel file
$spreadsheet = IOFactory::load($filePath);

// Assuming the data is in the first sheet
$sheet = $spreadsheet->getActiveSheet();

// Loop through each row (starting from row 2 if there is a header)
foreach ($sheet->getRowIterator(0) as $row) {
    $cellIterator = $row->getCellIterator();
    $cellIterator->setIterateOnlyExistingCells(false);

    // Collect values from each column
    $values = [];
    foreach ($cellIterator as $cell) {
        $values[] = $cell->getFormattedValue();
    }



    // Prepare the SQL query
    $sql = "INSERT INTO employes VALUES (:matricule ,:mat_rh , :descri ,:datee , :datef , :ressource )";
    $stid = oci_parse($conn, $sql);

    // Bind the variables to the query
    oci_bind_by_name($stid, ":matricule", $values[0]);
    oci_bind_by_name($stid, ":mat_rh", $values[1]);
    oci_bind_by_name($stid, ":descri", $values[2]);
    oci_bind_by_name($stid, ":ressource", $values[3]);
    oci_bind_by_name($stid, ":datee", $values[4]);
    oci_bind_by_name($stid, ":datef", $values[5]);
    

    // Execute the query
    $result = oci_execute($stid);

    if (!$result) {
        $e = oci_error($stid);
        echo "Error inserting row: " . $e['message'] . "\n";
    }
}

// Close the Oracle connection
oci_free_statement($stid);
oci_close($conn);

echo "Data inserted successfully!";
?>
