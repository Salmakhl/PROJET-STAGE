<?php
include '../db/db.php';
include '../db/db_mysql.php';

if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}

$test_query = "SELECT COUNT(*) AS TOTAL FROM EMPLOYES";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);

oci_free_statement($test_stmt);

$sql = "SELECT * FROM employes"; 


$stmt = oci_parse($connection, $sql);
oci_execute($stmt);

echo "<p class='emp'> Nombre des employés : " . ($row['TOTAL']) . "<br></p>";
echo "<div class='table-responsive'>
        <table id='datatable' class='table table-sm table-bordered table-hover table-striped'>
            <thead class='table-light'>
                <tr>
                    <th>Matricule</th>
                    <th>Matricule RH</th>
                    <th>Description</th>
                    <th>Ressource</th>
                    <th>Date Entrée</th>
                    <th>Date Fin Contrat</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>";



while ($row = oci_fetch_assoc($stmt)) { 
   
    echo "<tr>
             <td>{$row['MATRICULE']}</td>
             <td>{$row['MATR_RH']}</td>
             <td>{$row['DESC_EMP']}</td>
             <td>{$row['RESSOURCE']}</td>
             <td>{$row['DATE_ENT']}</td>
             <td>{$row['DATE_FIN_CONTRAT']}</td>
             <td>
                <form method='post' style='display:flex; flex-direction:row;'>
                    <input type='hidden' name='mat' value='{$row['MATRICULE']}' >
                    
                     <button type='button' id='edit-btn-{$row['MATRICULE']}' 
                            class='edit-btn but' 
                            data-matricule='{$row['MATR_RH']}'
                            data-desc-emp='{$row['DESC_EMP']}'
                            data-ressource='{$row['RESSOURCE']}'
                            data-datee='{$row['DATE_ENT']}'
                            data-datef='{$row['DATE_FIN_CONTRAT']}'
                            data-toggle='modal'
                            data-target='#editModal'>
                        <i class='fas fa-edit'></i>
                    </button>

                    <button class='del_but' onclick='return confirmDeletion();' name='supprimer' value='{$row['MATRICULE']}'>
                        <i class='fas fa-trash-alt'></i>
                    </button>           
                </form>
             </td>
        </tr>";
}

echo "</tbody>
      </table>
      </div>
      <script>
        function confirmDeletion() {

            var confirmation = confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');
            return confirmation;
        }
    </script>";

oci_free_statement($stmt);
oci_close($connection);
?>

<?php
    // supp
    include '../db/db.php'; 
    include '../db/db_mysql.php'; 

    if (isset($_POST['supprimer'])) {
        // Get the matricule to delete
        $matricule_to_delete = $_POST['mat'];
    
        // MySQL
        $del_query_mysql = "DELETE FROM employe WHERE matricule = ?";
        $del_stmt_mysql = $connection_mysql->prepare($del_query_mysql);
        $del_stmt_mysql->bind_param('s', $matricule_to_delete);
    
        $del_stmt_mysql->execute();
        $affected_rows_mysql = $del_stmt_mysql->affected_rows;
    
        // Oracle
        $del_query_oracle = "DELETE FROM EMPLOYES WHERE matricule = :matricule";
        $del_stmt_oracle = oci_parse($connection, $del_query_oracle);
        oci_bind_by_name($del_stmt_oracle, ":matricule", $matricule_to_delete);
        $oracle_execution = oci_execute($del_stmt_oracle);
        $oracle_affected_rows = oci_num_rows($del_stmt_oracle);
    
        if ($affected_rows_mysql > 0 && $oracle_execution && $oracle_affected_rows > 0) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Employé supprimé',
                        text: 'L\'employé a été supprimé avec succès.',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Une erreur est survenue lors de la suppression.',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    
        // Free resources and close connections
        oci_free_statement($del_stmt_oracle);
        oci_close($connection);
        $connection_mysql->close();
    }
?>


<?php 
    // ajouter emp
    include '../db/db.php';

    

    if (isset($_POST['ajouter'])) {
        $nom = $_POST['nom'] ?? "";
        $pnom = $_POST['prenom'] ?? "";
        $de = $_POST['datee'] ?? "";
        $df = $_POST['datef'] ?? "";
        $res = $_POST['rsc'] ?? "";

        // oracle
        if ($nom && $pnom && $de && $df && $res) {
            $sql = "BEGIN ajouter_emp(:nom, :prenom, TO_DATE(:datee, 'YYYY-MM-DD'), 
            TO_DATE(:datef, 'YYYY-MM-DD'), :rsc); END;";
            $stmt = oci_parse($connection, $sql);

            // Associer les paramètres
            oci_bind_by_name($stmt, ":nom", $nom);
            oci_bind_by_name($stmt, ":prenom", $pnom);
            oci_bind_by_name($stmt, ":datee", $de);
            oci_bind_by_name($stmt, ":datef", $df);
            oci_bind_by_name($stmt, ":rsc", $res);

            // Exécuter la procédure
            if (oci_execute($stmt)) {
                echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
                      <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Succès',
                            text: '✅ Employé ajouté avec succès.',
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
        } else {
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
        }

        oci_close($connection);
    }
?>



<?php
    include '../db/db.php'; 
    include '../db/db_mysql.php';  

    if (isset($_POST['update'])) {
        // Capture form data
        $matr_rh = $_POST['matr_rh'];
        $desce = $_POST['descemp'];
        $datee = $_POST['datee'];
        $datef = $_POST['datef'];
        $ressource = $_POST['rsc'];

        // 1. Get the old matricule before updating
        $old_matricule_query = "SELECT matricule FROM employes WHERE MATR_RH = :matr_rh";
        $stmt_old_matricule = oci_parse($connection, $old_matricule_query);
        oci_bind_by_name($stmt_old_matricule, ":matr_rh", $matr_rh);
        oci_execute($stmt_old_matricule);
        $row = oci_fetch_assoc($stmt_old_matricule);
        $old_matricule = $row['MATRICULE'];
        oci_free_statement($stmt_old_matricule);

        // 2. Execute the procedure to update the employee in Oracle
        $update_query_oracle = "BEGIN modifier_emp(:desce, :rsc, TO_DATE(:datee, 'YYYY-MM-DD'), TO_DATE(:datef, 'YYYY-MM-DD'), :matr_rh); END;";
        $update_stmt_oracle = oci_parse($connection, $update_query_oracle);
        
        oci_bind_by_name($update_stmt_oracle, ":matr_rh", $matr_rh);
        oci_bind_by_name($update_stmt_oracle, ":desce", $desce);
        oci_bind_by_name($update_stmt_oracle, ":rsc", $ressource);
        oci_bind_by_name($update_stmt_oracle, ":datee", $datee);
        oci_bind_by_name($update_stmt_oracle, ":datef", $datef);

        $oracle_success = oci_execute($update_stmt_oracle);
        oci_free_statement($update_stmt_oracle);

        // 3. Get the new matricule after updating
        $new_matricule_query = "SELECT matricule FROM employes WHERE MATR_RH = :matr_rh";
        $stmt_new_matricule = oci_parse($connection, $new_matricule_query);
        oci_bind_by_name($stmt_new_matricule, ":matr_rh", $matr_rh);
        oci_execute($stmt_new_matricule);
        $row = oci_fetch_assoc($stmt_new_matricule);
        $new_matricule = $row['MATRICULE'];
        oci_free_statement($stmt_new_matricule);

        // 4. If the matricule has changed, update it in MySQL
        if ($old_matricule !== $new_matricule) {
            $update_matricule_mysql = "UPDATE employe SET matricule = ? WHERE matricule = ?";
            $stmt_matricule_mysql = $connection_mysql->prepare($update_matricule_mysql);
            $stmt_matricule_mysql->bind_param("ss", $new_matricule, $old_matricule);
            $stmt_matricule_mysql->execute();
            $stmt_matricule_mysql->close();
        }

        // 5. Update other fields in MySQL
        $update_query_mysql = "UPDATE employes SET description_emp = ?, ressource = ?, date_entree = ?, date_fin = ? WHERE matricule = ?";
        $stmt_mysql = $connection_mysql->prepare($update_query_mysql);
        $stmt_mysql->bind_param("sssss", $desce, $ressource, $datee, $datef, $new_matricule);

        $mysql_success = $stmt_mysql->execute();
        $stmt_mysql->close();

        // Success message
        if ($oracle_success && $mysql_success) {
            echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Succès',
                        text: 'Les informations de l\'employé ont été mises à jour avec le nouveau matricule.',
                        confirmButtonColor: '#28a745',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                    });
                </script>";
        } else {
            echo "<script>
                    Swal.fire({
                        icon: 'error',
                        title: 'Erreur',
                        text: 'Erreur lors de la mise à jour.',
                        confirmButtonColor: '#d33',
                        confirmButtonText: 'OK'
                    });
                </script>";
        }
    }
?>


<?php
    include '../db/db.php'; 
    include '../db/db_mysql.php'; 

    // les employes li tzadoo f oracle kaytzadoo f mysql
    $oracle_query = "SELECT * FROM EMPLOYES WHERE STATU = 0 FETCH FIRST 1 ROWS ONLY";
    $oracle_stmt = oci_parse($connection, $oracle_query);
    oci_execute($oracle_stmt);
    
    while ($row = oci_fetch_assoc($oracle_stmt)) {
        // Vérifier si l’employé est déjà dans MySQL
        $check_sql = "SELECT COUNT(*) FROM employe WHERE MATRICULE = ?";
        $stmt_check = $connection_mysql->prepare($check_sql);
        $stmt_check->bind_param("s", $row['MATRICULE']);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();
    
        if ($count == 0) { 
            $stmt_mysql = $connection_mysql->prepare("INSERT INTO employe (MATRICULE, MATRI_RH, DESCRIPTION, date_entré , date_fin_contart, RESSOURCE) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt_mysql->bind_param("ssssss", $row['MATRICULE'], $row['MATR_RH'], $row['DESC_EMP'], $row['DATE_ENT'], $row['DATE_FIN_CONTRAT'], $row['RESSOURCE']);
            $stmt_mysql->execute();
            $stmt_mysql->close();
    
            // Marquer l’employé comme synchronisé dans Oracle
            $update_oracle = "UPDATE EMPLOYES SET STATU = 1 WHERE MATRICULE = :matricule";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":matricule", $row['MATRICULE']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
        }
    }
    
?>
