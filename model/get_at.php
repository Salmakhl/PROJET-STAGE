<?php
include '../db/db.php';

if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}

// Exécuter une requête simple pour voir si la table contient des données
$test_query = "SELECT COUNT(*) AS TOTAL FROM atelier";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);
echo "Nombre d'enregistrements ateliers  : " . ($row['TOTAL']-1) . "<br>";
oci_free_statement($test_stmt);

$sql = "SELECT * from atelier";
$stmt = oci_parse($connection, $sql);
oci_execute($stmt);


echo "<div class='table-responsive'>
        <table class='table table-bordered table-hover table-striped'>
            <thead class='table-light'>
                <tr>
                    <th>Code atelier</th>
                    <th>Description</th>
                    <th>Code Zone</th>
                </tr>
            </thead>
            <tbody>";


$found = false; // Vérifier s'il y a des résultats

while ($row = oci_fetch_assoc($stmt)) { 
    $found = true;
    echo "<tr>
             <td>{$row['CODE_AT']}</td>
             <td>{$row['DESC_AT']}</td>
             <td>{$row['CODE_ZONE']}</td>
             
         </tr>";
}

// Afficher un message si aucune donnée n'est trouvée
if (!$found) {
    echo "<tr><td colspan='4' class='text-center'>Aucune donnée trouvée.</td></tr>";
}

echo "</tbody>
      </table>
      </div>";

oci_free_statement($stmt);
oci_close($connection);
?>
