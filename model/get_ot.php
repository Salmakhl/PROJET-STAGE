<?php 
include '../db/db.php';
include '../db/db_mysql.php';
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}



if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}

$test_query = "SELECT COUNT(*) AS TOTAL FROM ot";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);

oci_free_statement($test_stmt);

// insertion complet dakchi li f oracle
// $insert_query = "INSERT INTO ot  VALUES (?, ?, ?, ?, ?, ? ,?, ?, ?, ?, ?, ? ,?, ?, ?, ?, ?, ? ,?, ?, ?, ?, ?)";
// $insert_stmt = $connection_mysql->prepare($insert_query);

$sql = "SELECT 
        o.N_OT,
        o.ETAT,
        o.DESC_OT,
        e.code_equi,
        o.code_inter,
        o.DATE_DEBUT,
        o.DATE_DEBUT_PREV,
        o.TEMPS_ARRET,
        o.PERTE_PRO,
        emp.desc_emp,
        o.DATE_FIN,
        o.PRIORITE,
        o.DATE_RAPPORT
        FROM 
            ot o
            LEFT JOIN equipement e ON e.code_bar = o.code_equi
            LEFT JOIN employes emp ON emp.matricule = o.createur
        ";

$stmt = oci_parse($connection, $sql);

if (!oci_execute($stmt)) {
    $error = oci_error($stmt);
    die("Erreur d'exécution : " . $error['message']);
}

echo "<p class='ot'>Nombre d'enregistrements des ot : " . ($row['TOTAL']) . "<br>";
echo "</p>";
echo "<div class='table-responsive'>
        <table id='datatable' class='table table-bordered table-hover table-striped'>
            <thead class='table-light'>
                <tr>
                    <th>N_OT</th>
                    <th>ETAT</th>
                    <th>DESC_OT</th>
                    <th>CODE_EQUI</th>
                    <th>CODE_INTER</th>
                    <th>DATE_DEBUT</th>
                    <th>DATE_DEBUT_PREV</th>
                    <th>TEMPS_ARRET</th>
                    <th>PERTE_PRO</th>
                    <th>CREATEUR</th>
                    <th>DATE_FIN</th>
                    <th>PRIORITE</th>
                    <th>DATE_RAPPORT</th>
                    <th>action</th>
                </tr>
                
            </thead>
            <tbody>";


while ($row = oci_fetch_assoc($stmt)) {
    echo "<tr>
    <td>{$row['N_OT']}</td>
    <td>{$row['ETAT']}</td>
    <td>{$row['DESC_OT']}</td>
    <td>{$row['CODE_EQUI']}</td>
    <td>{$row['CODE_INTER']}</td>
    <td>{$row['DATE_DEBUT']}</td>
    <td>{$row['DATE_DEBUT_PREV']}</td>
    <td>{$row['TEMPS_ARRET']}</td>
    <td>{$row['PERTE_PRO']}</td>
    <td>{$row['DESC_EMP']}</td>
    <td>{$row['DATE_FIN']}</td>
    <td>{$row['PRIORITE']}</td>
    <td>{$row['DATE_RAPPORT']}</td>
    <td>
    <form method='POST' onsubmit='return confirmDeletion();'>
        <input type='hidden' name='n_ot' value='{$row['N_OT']}'>
        <button type='submit' name='supprimer' class='del_but'>
            <i class='fas fa-trash-alt'></i>
        </button>
    </form>
</td>

</tr> 

";
}



echo "</tbody>
      </table>
      </div>";
echo"<script>
      function confirmDeletion() {
          var confirmation = confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');
          return confirmation;
      }
  </script>";

oci_free_statement($stmt);
oci_close($connection);
?>

<?php
include '../db/db.php';
include '../db/db_mysql.php';
if (isset($_POST['supprimer'])) {
    $n_ot = $_POST['n_ot'];

    // 🔍 Vérification de la valeur reçue
    if (empty($n_ot)) {
        echo "<script>alert('❌ Erreur : aucune OT reçue.');</script>";
        exit;
    }

    // 🗑 Suppression dans MySQL
    $delete_query_mysql = "DELETE FROM ot WHERE N_OT = ?";
    $del_stmt_mysql = $connection_mysql->prepare($delete_query_mysql);
    $del_stmt_mysql->bind_param("s", $n_ot);
    $mysql_success = $del_stmt_mysql->execute();
    $del_stmt_mysql->close();

    // 🗑 Suppression dans Oracle
    $delete_query_oracle = "DELETE FROM ot WHERE N_OT = :n_ot";
    $delete_stmt_oracle = oci_parse($connection, $delete_query_oracle);
    oci_bind_by_name($delete_stmt_oracle, ":n_ot", $n_ot);
    $oracle_success = oci_execute($delete_stmt_oracle);
    oci_free_statement($delete_stmt_oracle);

    // ✅ Affichage du résultat avec SweetAlert
    if ($mysql_success && $oracle_success) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '✅ OT supprimé avec succès.',
                    confirmButtonColor: '#28a745',
                    confirmButtonText: 'OK'
                }).then(() => {
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                });
              </script>";
    } else {
        $e = oci_error($delete_stmt_oracle);
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                Swal.fire({
                    icon: 'error',
                    title: 'Erreur',
                    text: '❌ Erreur lors de la suppression : " . json_encode($e['message']) . "',
                    confirmButtonColor: '#d33',
                    confirmButtonText: 'OK'
                });
              </script>";
    }
}

if (isset($_POST['ajouter'])) {
    $desco = $_POST['desco'];
    $equi = $_POST['equi'];
    $inter = $_POST['inter'];
    $etat = $_POST['etat'];
    $date_debut = $_POST['datee'];
    $date_debut_prev = $_POST['dateep'];
    $temps_arret = (float) $_POST['ta']; // Conversion en nombre
    $perte_pro = (float) $_POST['ppd'];  
    $date_fin = $_POST['datef'];
    $priorite = $_POST['prio'];
    $ts = (float) $_POST['ts']; // Conversion en nombre
    $date_rapport = $_POST['daterap'];
    $createur = $_SESSION['username'];

    // Call the stored procedure
    $query = "BEGIN ajouter_ot(:etat, :desco, :equi, :inter, 
                               TO_DATE(:date_debut, 'YYYY-MM-DD'), 
                               TO_DATE(:date_debut_prev, 'YYYY-MM-DD'), 
                               :temps_arret, :perte_pro, :createur, 
                               TO_DATE(:date_fin, 'YYYY-MM-DD'), 
                               :priorite, TO_DATE(:date_rapport, 'YYYY-MM-DD'), 
                               :ts); END;";

    $stmt = oci_parse($connection, $query);
    
    // Bind variables
    oci_bind_by_name($stmt, ":desco", $desco);
    oci_bind_by_name($stmt, ":etat", $etat);
    oci_bind_by_name($stmt, ":equi", $equi);
    oci_bind_by_name($stmt, ":inter", $inter);
    oci_bind_by_name($stmt, ":date_debut", $date_debut);
    oci_bind_by_name($stmt, ":date_debut_prev", $date_debut_prev);
    oci_bind_by_name($stmt, ":temps_arret", $temps_arret);
    oci_bind_by_name($stmt, ":perte_pro", $perte_pro);
    oci_bind_by_name($stmt, ":createur", $createur);
    oci_bind_by_name($stmt, ":date_fin", $date_fin);
    oci_bind_by_name($stmt, ":priorite", $priorite);
    oci_bind_by_name($stmt, ":date_rapport", $date_rapport);
    oci_bind_by_name($stmt, ":ts", $ts);
    

    oci_execute($stmt);
    if (oci_execute($stmt)) {
        echo "<script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
              <script>
                Swal.fire({
                    icon: 'success',
                    title: 'Succès',
                    text: '✅ OT ajouté avec succès.',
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
}

?>

<?php
    include '../db/db.php'; 
    include '../db/db_mysql.php'; 

    // les ot li tzadoo f oracle kaytzadoo f mysql
    $oracle_query = "SELECT * FROM ot WHERE STATU = 0 FETCH FIRST 1 ROWS ONLY";
    $oracle_stmt = oci_parse($connection, $oracle_query);
    oci_execute($oracle_stmt);

    $oracle_query1 = "SELECT count(*) AS COUNT FROM ot WHERE STATU = 0";
    $oracle_stmt1 = oci_parse($connection, $oracle_query1);

    if (!oci_execute($oracle_stmt1)) {
        $e = oci_error($oracle_stmt1);
        echo "Oracle query execution failed: " . $e['message'] . "<br>";
    } else {
        // Récupérer le résultat
        $row1 = oci_fetch_assoc($oracle_stmt1);
        echo "Count of rows with STATU = 0: " . $row1['COUNT'] . "<br>";
    }

    oci_free_statement($oracle_stmt1);
    while ($row = oci_fetch_assoc($oracle_stmt)) {
        // Vérifier si l’employé est déjà dans MySQL
        $check_sql = "SELECT COUNT(*) FROM ot WHERE n_ot = ?";
        $stmt_check = $connection_mysql->prepare($check_sql);
        $stmt_check->bind_param("s", $row['N_OT']);
        $stmt_check->execute();
        $stmt_check->bind_result($count);
        $stmt_check->fetch();
        $stmt_check->close();
    
        if ($count == 0) {
            // Si la ligne n'est pas dans MySQL, insérer dans MySQL
            $stmt_mysql = $connection_mysql->prepare("INSERT INTO ot VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt_mysql->bind_param("sssssssiissss", $row['N_OT'], $row['ETAT'], $row['DESC_OT'], $row['CODE_EQUI'],
                $row['CODE_INTER'], $row['DATE_DEBUT'], $row['DATE_DEBUT_PREV'], $row['TEMPS_ARRET'],
                $row['PERTE_PRO'], $row['CREATEUR'], $row['DATE_FIN'], $row['PRIORITE'], $row['DATE_RAPPORT']);
            $stmt_mysql->execute();
            $stmt_mysql->close();

            // Marquer l’employé comme synchronisé dans Oracle
            $update_oracle = "UPDATE EMPLOYES SET STATU = 1 WHERE MATRICULE = :matricule";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":matricule", $row['MATRICULE']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
        } else {
            // Si la ligne existe déjà dans MySQL, marquer comme synchronisée dans Oracle
            $update_oracle = "UPDATE EMPLOYES SET STATU = 1 WHERE MATRICULE = :matricule";
            $update_stmt = oci_parse($connection, $update_oracle);
            oci_bind_by_name($update_stmt, ":matricule", $row['MATRICULE']);
            oci_execute($update_stmt);
            oci_free_statement($update_stmt);
            echo "Row with N_OT " . $row['N_OT'] . " already exists in MySQL and is marked as synchronized in Oracle.<br>";
        }
    }

    
?>