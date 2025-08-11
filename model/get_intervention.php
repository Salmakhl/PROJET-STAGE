<?php
include '../db/db.php';
include '../db/db_mysql.php';

// Vérification de la connexion Oracle
if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}
$test_query = "SELECT COUNT(*) AS TOTAL FROM intervention";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);

oci_free_statement($test_stmt);

$sql = "SELECT * FROM intervention WHERE 1=1";

$stmt = oci_parse($connection, $sql);

if (!oci_execute($stmt)) {
    $e = oci_error($stmt);
    die("❌ Erreur SQL : " . $e['message']);
}

echo "<p class='int'>Nombre d'enregistrements des interventions: " . ($row['TOTAL']) . "</p><br>";
echo "<div class='table-responsive'>
        <table id='datatable' class='table table-bordered table-hover table-striped'>
            <thead>
                <tr>
                    <th>Code int</th>
                    <th>Description</th>
                    <th>Type</th>
                    <th>Classe</th>
                    <th>Gamme</th>
                    <th>Lien vers devis</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>";


while ($row = oci_fetch_assoc($stmt)) {

    echo "<tr>
            <td>" . htmlspecialchars($row['CODE_INTER']) . "</td>
            <td>" . htmlspecialchars($row['DESC_INTER']) . "</td>
            <td>" . htmlspecialchars($row['CODE_TYPE']) . "</td>
            <td>" . htmlspecialchars($row['CODE_CLASSE']) . "</td>
            <td>" . htmlspecialchars($row['GAMME']) . "</td>
            <td>" . htmlspecialchars($row['LIEN_VERS_DEVI']) . "</td>
            <td>
                <form method='post' onsubmit='return confirmDeletion();'>
                    <button class='del_but' name='supprimer' value='" . htmlspecialchars($row['CODE_INTER']) . "'>
                        <i class='fas fa-trash-alt'></i>
                    </button>
                </form>
            </td>
         </tr>";
}

echo "</tbody></table></div>";


echo "<script>
    function confirmDeletion() {
        return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');
    }
</script>";


echo "</tbody>
      </table>
      </div>";


oci_free_statement($stmt);
oci_close($connection);
?>


<?php
include '../db/db.php';
// Add intervention
if (isset($_POST['ajouter'])) {
    $ty = $_POST['ty'] ?? "";
    $clas = $_POST['cla'] ?? "";
    $descf = $_POST['descf'] ?? "";
    $di = $_POST['desci'] ?? "";
    $gamme = $_POST['gamme'] ?? "";
    $lvd = $_POST['lvd'] ?? "";

    // Check if all fields are filled before executing the procedure
    if (empty($ty) || empty($clas) || empty($descf) || empty($di) || empty($gamme) || empty($lvd)) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: '❌ Tous les champs sont obligatoires !',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
              </script>";
    } else {
        // Continue with procedure execution as before
        $sql = "EXEC ajouter_inter(:ty, :cla, :descf , :desci , :gamme , :lvd );";
        $stmt = oci_parse($connection, $sql);

        oci_bind_by_name($stmt, ":ty", $ty);
        oci_bind_by_name($stmt, ":cla", $clas);
        oci_bind_by_name($stmt, ":descf", $descf);
        oci_bind_by_name($stmt, ":desci", $di);
        oci_bind_by_name($stmt, ":gamme", $gamme);
        oci_bind_by_name($stmt, ":lvd", $lvd);

        // Execute the procedure
        if (oci_execute($stmt)) {
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                  <script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: '✅ Intervention ajoutée avec succès.',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                    });
                  </script>";
        } else {
            $e = oci_error($stmt);
            echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                  <script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: " . json_encode('❌ Erreur lors de l\'ajout : ' . $e['message']) . ",
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                  </script>";
        }

        oci_free_statement($stmt);
    }
}

// Delete intervention
if (isset($_POST['supprimer'])) {
    $code_inter = $_POST['supprimer'];  // Get the code_inter from the delete button
    $delete_query = "DELETE FROM INTERVENTION WHERE CODE_INTER = :code_inter";
    $delete_stmt = oci_parse($connection, $delete_query);

    // Suppression dans MySQL
    $delete_query_mysql = "DELETE FROM INTERVENTION WHERE CODE_INT = ?";
    $delete_stmt_mysql = $connection_mysql->prepare($delete_query_mysql);
    $delete_stmt_mysql->bind_param("s", $code_inter);
    $success_mysql = $delete_stmt_mysql->execute();
    
    // Bind the value and execute
    oci_bind_by_name($delete_stmt, ":code_inter", $code_inter);
    if (oci_execute($delete_stmt)) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '✅ Intervention supprimée avec succès.',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                });
              </script>";
    } else {
        $e = oci_error($delete_stmt);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: " . json_encode('❌ Erreur lors de la suppression : ' . $e['message']) . ",
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
              </script>";
    }

    oci_free_statement($delete_stmt);
}
?>
<?php
    include '../db/db.php'; 
    include '../db/db_mysql.php'; 

    // Sélectionner une INTERVENTION non synchronisée dans Oracle
    $oracle_query = "SELECT * FROM INTERVENTION WHERE STATU = 0 FETCH FIRST 1 ROWS ONLY";
    $oracle_stmt = oci_parse($connection, $oracle_query);
    oci_execute($oracle_stmt);

    // Vérifier combien d'INTERVENTIONS non synchronisées existent
    $oracle_query1 = "SELECT COUNT(*) AS COUNT FROM INTERVENTION WHERE STATU = 0";
    $oracle_stmt1 = oci_parse($connection, $oracle_query1);
    
    if (!oci_execute($oracle_stmt1)) {
        $e = oci_error($oracle_stmt1);
        echo "Oracle query execution failed: " . $e['message'] . "<br>";
    } else {
        $row1 = oci_fetch_assoc($oracle_stmt1);
        echo "Nombre d'INTERVENTIONS non synchronisées : " . $row1['COUNT'] . "<br>";
    }

    oci_free_statement($oracle_stmt1);

    while ($row = oci_fetch_assoc($oracle_stmt)) {
        // Vérifier si l’INTERVENTION est déjà dans MySQL
        $check_sql = "SELECT COUNT(*) FROM intervention WHERE Code_int = ?";
        $stmt_check = $connection_mysql->prepare($check_sql);
        $stmt_check->bind_param("s", $row['CODE_INTER']);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();
    
        if ($count == 0) {
            // Insérer dans MySQL si l'intervention n'existe pas encore
            $stmt_mysql = $connection_mysql->prepare("INSERT INTO intervention 
                (Code_int, description, type, classe, Gamme, Lien_vd) 
                VALUES (?, ?, ?, ?, ?, ?)");
            
            $stmt_mysql->bind_param("ssssss", 
                $row['CODE_INTER'], 
                $row['DESC_INTER'], 
                $row['CODE_TYPE'], 
                $row['CODE_CLASSE'], 
                $row['GAMME'], 
                $row['LIEN_VERS_DEVI']
            );
            $stmt_mysql->execute();
            $stmt_mysql->close();

            // Marquer l’INTERVENTION comme synchronisée dans Oracle
            $update_oracle = "UPDATE INTERVENTION SET STATU = 1 WHERE CODE_INTER = :code_inter";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":code_inter", $row['CODE_INTER']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
        } else {
            // Si déjà présent, juste mettre à jour STATU dans Oracle
            $update_oracle = "UPDATE INTERVENTION SET STATU = 1 WHERE CODE_INTER = :code_inter";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":code_inter", $row['CODE_INTER']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
            echo "L'INTERVENTION avec CODE_INTER " . $row['CODE_INTER'] . " existe déjà dans MySQL et est marquée comme synchronisée dans Oracle.<br>";
        }
    }

    oci_free_statement($oracle_stmt);
?>

