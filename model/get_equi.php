<?php
include '../db/db.php';
include '../db/db_mysql.php';

if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}


$test_query = "SELECT COUNT(*) AS TOTAL FROM equipement";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);

oci_free_statement($test_stmt);

$nb = isset($_POST['nb']) ? (int)$_POST['nb'] : 1; 
$cherche = isset($_POST['cherche']) ? trim($_POST['cherche']) : ""; 


$sql = "SELECT 
        e.code_bar ,
        e.code_equi, 
        e.desc_equi, 
        e.etat, 
        e.niveau, 
        e1.code_equi AS parent_code_equi, 
        f.code_f, 
        e.code_a, 
        e.date_dern_marj, 
        e.repere, 
        e.ty_equi
    FROM equipement e
    LEFT JOIN equipement e1 ON e1.code_bar = e.parent_e
    LEFT JOIN famille f ON f.code_fam = e.code_fam
    ";

$stmt = oci_parse($connection, $sql);
if (!$stmt) {
    $error = oci_error($connection);
    die("Erreur de préparation de la requête : " . $error['message']);
}


if (!oci_execute($stmt)) {
    $error = oci_error($stmt);
    die("Erreur d'exécution : " . $error['message']);
}
if (isset($_POST['supprimer'])) {
    $code_bar = $_POST['supprimer'];
    
    $delete_query = "DELETE FROM EQUIPEMENT WHERE CODE_BAR = :code_bar";
    $delete_stmt = oci_parse($connection, $delete_query);
    
    oci_bind_by_name($delete_stmt, ":code_bar", $code_bar);
    
    // Exécuter la requête
    if (oci_execute($delete_stmt)) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                      <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: '✅  supprimé avec succès.',
                            confirmButtonColor: '#28a745',
                            confirmButtonText: 'OK'
                        }).then(() => {
                            window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                        });
                      </script>";
    } else {
        $error = oci_error($delete_stmt);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                      <script>
                        Swal.fire({
                            icon: 'error',
                            title: 'Erreur',
                            text: " . json_encode('❌ Erreur lors de suppression : ' . $e['message']) . ",
                            confirmButtonColor: '#d33',
                            confirmButtonText: 'OK'
                        });
                      </script>";
    }
}



echo "<p class='equi'>Nombre d'enregistrements dans equipements : " . ($row['TOTAL']) . "<br>";
echo "</p>";
echo "<div class='table-responsive'>
        <table id='datatable' class='table table-bordered table-hover table-striped'>
            <thead class='table-light'>
                <tr>
                    <th>Code equi</th>
                    <th>Description</th>
                    <th>État</th>
                    <th>Niveau</th>
                    <th>Parent</th>
                    <th>Famille</th>
                    <th>Atelier</th>
                    <th>Date dernier maj</th>
                    <th>Repere</th>
                    <th>Type</th>
                    <th>action</th>
                </tr>
            </thead>
            <tbody>";

while ($row = oci_fetch_assoc($stmt)) {
    echo "<tr>
             <td>{$row['CODE_EQUI']}</td>
             <td>{$row['DESC_EQUI']}</td>
             <td>{$row['ETAT']}</td>
             <td>{$row['NIVEAU']}</td>
             <td>{$row['PARENT_CODE_EQUI']}</td> 
             <td>{$row['CODE_F']}</td>
             <td>{$row['CODE_A']}</td>
             <td>{$row['DATE_DERN_MARJ']}</td>
             <td>{$row['REPERE']}</td>
             <td>{$row['TY_EQUI']}</td>
             <td><form method='post' action=''>
             <button class='del_but' onclick='return confirmDeletion();' name='supprimer' value='{$row['CODE_BAR']}'>
                        <i class='fas fa-trash-alt'></i>
                    </button></form>
                    </td>
         </tr>";
}
echo "<script>
    function confirmDeletion() {
        return confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');
    }
</script>";

echo "</tbody></table></div>";

oci_free_statement($stmt);
oci_close($connection);

?>
<?php
include '../db/db.php';

if (isset($_POST['niv'])) {
    $niv = (int) $_POST['niv']; 

    $query = "SELECT desc_equi FROM equipement WHERE niveau = :niv";
    $stmt = oci_parse($connection, $query);
    oci_bind_by_name($stmt, ":niv", $niv);
    oci_execute($stmt);

    $options = "<option value=''>Select equipement</option>";
    while ($row = oci_fetch_assoc($stmt)) {
        $options .= "<option value='{$row['DESC_EQUI']}'>{$row['DESC_EQUI']}</option>";
    }

    // Send the response
    echo $options;
} else {
    echo "<option value=''>Error: No niveau selected</option>";
}
?>


<?php
    include '../db/db.php'; 
    include '../db/db_mysql.php'; 

    $oracle_query = "SELECT * FROM EQUIPEMENT WHERE STATU = 0 FETCH FIRST 1 ROWS ONLY";
    $oracle_stmt = oci_parse($connection, $oracle_query);
    oci_execute($oracle_stmt);

    // Vérifier combien d'EQUIPEMENTS non synchronisés existent
    $oracle_query1 = "SELECT COUNT(*) AS COUNT FROM EQUIPEMENT WHERE STATU = 0";
    $oracle_stmt1 = oci_parse($connection, $oracle_query1);
    
    if (!oci_execute($oracle_stmt1)) {
        $e = oci_error($oracle_stmt1);
        echo "Oracle query execution failed: " . $e['message'] . "<br>";
    } else {
        $row1 = oci_fetch_assoc($oracle_stmt1);
        echo "Nombre d'EQUIPEMENTS non synchronisés : " . $row1['COUNT'] . "<br>";
    }

    oci_free_statement($oracle_stmt1);

    while ($row = oci_fetch_assoc($oracle_stmt)) {
        $check_sql = "SELECT COUNT(*) FROM equipement WHERE Code_equi = ?";
        $stmt_check = $connection_mysql->prepare($check_sql);
        $stmt_check->bind_param("s", $row['CODE_EQUI']);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();
    
        if ($count == 0) {
            // Insérer dans MySQL si l'équipement n'existe pas encore
            $stmt_mysql = $connection_mysql->prepare("INSERT INTO equipement 
                (`Code_equi`, `Description`, `ETAT`, `NIVEAU`, `PARENT`, `FAMILLE`, `ATELIER`, `DATE_DERN_MAJ`, `REPERE`, `TYPE`) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt_mysql->bind_param("ssssssssss", 
                $row['CODE_EQUI'], 
                $row['DESC_EQUI'], 
                $row['ETAT'], 
                $row['NIVEAU'], 
                $row['PARENT_E'], 
                $row['CODE_FAM'], 
                $row['CODE_A'], 
                $row['DATE_DERN_MARJ'], 
                $row['REPERE'], 
                $row['TY_EQUI']
            );
            $stmt_mysql->execute();
            $stmt_mysql->close();

            // Marquer l’EQUIPEMENT comme synchronisé dans Oracle
            $update_oracle = "UPDATE EQUIPEMENT SET STATU = 1 WHERE CODE_EQUI = :code_equi";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":code_equi", $row['CODE_EQUI']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
        } else {
            // Si déjà présent, juste mettre à jour STATU dans Oracle
            $update_oracle = "UPDATE EQUIPEMENT SET STATU = 1 WHERE CODE_EQUI = :code_equi";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":code_equi", $row['CODE_EQUI']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
            echo "L'EQUIPEMENT avec CODE_EQUI " . $row['CODE_EQUI'] . " existe déjà dans MySQL et est marqué comme synchronisé dans Oracle.<br>";
        }
    }

    oci_free_statement($oracle_stmt);
?>

<?php
include '../db/db.php';  // Connexion à Oracle
include '../db/db_mysql.php';  // Connexion à MySQL

// Vérification que le formulaire a été soumis
if (isset($_POST['ajouter'])) {

    $desc_e = $_POST['desc_e'];
    $etat_e = $_POST['etat_e'];
    $niv = floatval($_POST['niv']);  // Convertir en float
    $equi = $_POST['equi'];
    $descf = $_POST['descf'];
    $type_e = $_POST['type_e'];
    $atelier = $_POST['atelier'];
    $dmaj = $_POST['dmaj'];
    

    $sql = "BEGIN ajouter_equipement(:desc_e, :etat_e, :niv, :equi, :descf, :atelier, TO_DATE(:dmaj, 'YYYY-MM-DD'), :type_e); END;";

    // Prepare the statement
    $stmt = oci_parse($connection, $sql);

    // Bind the parameters
    oci_bind_by_name($stmt, ":desc_e", $desc_e);
    oci_bind_by_name($stmt, ":etat_e", $etat_e);
    oci_bind_by_name($stmt, ":niv", $niv);
    oci_bind_by_name($stmt, ":equi", $equi);
    oci_bind_by_name($stmt, ":descf", $descf);
    oci_bind_by_name($stmt, ":atelier", $atelier);
    oci_bind_by_name($stmt, ":dmaj", $dmaj);
    oci_bind_by_name($stmt, ":type_e", $type_e);
    if (oci_execute($stmt)) {
        echo "<script>
        Swal.fire({
            title: 'Succès!',
            text: 'L\'équipement a été ajouté avec succès.',
            icon: 'success',
            confirmButtonText: 'OK'
        }).then(function() {
            window.location = '" . $_SERVER['PHP_SELF'] . "'; 
            
        });
        </script>";
    } else {
        // Si l'exécution échoue
        $e = oci_error($stmt);
        echo "<script>
        Swal.fire({
            title: 'Erreur!',
            text: 'Une erreur s\'est produite lors de l\'ajout de l\'équipement: " . $e['message'] . "',
            icon: 'error',
            confirmButtonText: 'OK'
        }).then(function() {
            window.location = '" . $_SERVER['PHP_SELF'] . "'; // Rediriger vers la même page
        });
        </script>";
    }

    // Libérer la mémoire utilisée
    oci_free_statement($stmt);
}
?>



