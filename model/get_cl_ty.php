<?php
    include '../db/db.php';

    if (!$connection) {
        die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
    }

    // Exécuter une requête simple pour voir si la table contient des données
    $test_query = "SELECT COUNT(*) AS TOTAL FROM type_inter";
    $test_stmt = oci_parse($connection, $test_query);
    oci_execute($test_stmt);
    $row = oci_fetch_assoc($test_stmt);
    
    oci_free_statement($test_stmt);

    $sql = "SELECT * FROM  type_inter ";
    $stmt = oci_parse($connection, $sql);
    oci_execute($stmt);


    echo "
    <div class='table-responsive'>
     <p class='int'>Nombre d'enregistrements dans type  : " . $row['TOTAL'] . "</p><br>
            <table class='table table-bordered table-hover table-striped'>
                <thead class='table-light'>
                    <tr>
                        <th>type</th>
                        <th>description</th>
                    </tr>
                </thead>
                <tbody>";

    $found = false; // Vérifier s'il y a des résultats

    while ($row = oci_fetch_assoc($stmt)) { 
        $found = true;
        echo "<tr>
                <td>{$row['CODE_TY']}</td>
                <td>{$row['DESC_TY']}</td>      
            </tr>";
    }

    // Afficher un message si aucune donnée n'est trouvée
    if (!$found) {
        echo "<tr><td colspan='2' class='text-center'>Aucune donnée trouvée.</td></tr>";
    }

    echo "</tbody>
        </table>
        </div>";

    oci_free_statement($stmt);
    oci_close($connection);
?>

<?php
    include '../db/db.php';

    if (!$connection) {
        die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
    }

    // Exécuter une requête simple pour voir si la table contient des données
    $test_query = "SELECT COUNT(*) AS TOTAL FROM classe_inter";
    $test_stmt = oci_parse($connection, $test_query);
    oci_execute($test_stmt);
    $row = oci_fetch_assoc($test_stmt);

    oci_free_statement($test_stmt);

    $sql = "SELECT * FROM  classe_inter ";
    $stmt = oci_parse($connection, $sql);
    oci_execute($stmt);


    echo "<div class='table-responsive'>
           <p class='int'>Nombre d'enregistrements dans classe  : " . $row['TOTAL'] . "</p><br>
            <table class='table table-bordered table-hover table-striped'>
                <thead class='table-light'>
                    <tr>
                        <th>type</th>
                        <th>description</th>
                    </tr>
                </thead>
                <tbody>";

    $found = false; // Vérifier s'il y a des résultats

    while ($row = oci_fetch_assoc($stmt)) { 
        $found = true;
        echo "<tr>
                <td>{$row['CODE_CLASS']}</td>
                <td>{$row['DESC_CLASS']}</td>      
            </tr>";
    }

    // Afficher un message si aucune donnée n'est trouvée
    if (!$found) {
        echo "<tr><td colspan='2' class='text-center'>Aucune donnée trouvée.</td></tr>";
    }

    echo "</tbody>
        </table>
        </div>";

    oci_free_statement($stmt);
    oci_close($connection);
?>


