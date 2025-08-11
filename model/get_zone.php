<?php
include '../db/db.php';

if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}

// Exécuter une requête simple pour voir si la table contient des données
$test_query = "SELECT COUNT(*) AS TOTAL FROM zone";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);
$nb =$row['TOTAL'];
echo "Nombre d'enregistrements dans zone : " .($nb).'<br>';
oci_free_statement($test_stmt);

$sql = "SELECT 
            z.CODE_ZONE, 
            e.NOM 
        FROM zone z 
        LEFT JOIN entite e ON z.CODE_ENTITE = e.CODE_ENTITE";
$stmt = oci_parse($connection, $sql);
oci_execute($stmt);


echo "<div class='table-responsive'>
        <table class='table table-bordered table-hover table-striped'>
            <thead class='table-light'>
                <tr>
                    <th>Code Zone</th>
                    <th>Entité</th>
                </tr>
            </thead>
            <tbody>";

$found = false; // Vérifier s'il y a des résultats

while ($row = oci_fetch_assoc($stmt)){  
    $found = true;
    echo "<tr>
             <td>{$row['CODE_ZONE']}</td>
             <td>{$row['NOM']}</td>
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
