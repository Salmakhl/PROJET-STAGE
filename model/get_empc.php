<?php

include '../db/db.php';
include '../db/db_mysql.php';

if (!$connection) {
    die("❌ Erreur de connexion à Oracle: " . print_r(oci_error(), true));
}

$test_query = "SELECT COUNT(*) AS TOTAL FROM ot";
$test_stmt = oci_parse($connection, $test_query);
oci_execute($test_stmt);
$row = oci_fetch_assoc($test_stmt);

oci_free_statement($test_stmt);


$sql = "SELECT 
            empc.id_empc,
            empc.date_e,
            empc.usine,
            emp.desc_emp,
            equi.code_equi,
            equi.desc_equi AS EQUI_DESC,
            empc.n_ot,
            empc.ts,
            empc.cout_inter,
            empc.ts_cou_inter,
            i.desc_inter AS DESC_INTER,
            i.code_type,
            i.code_classe
        FROM employe_charge empc
        LEFT JOIN ot o ON o.n_ot = empc.n_ot
        LEFT JOIN intervention i ON i.code_inter = o.code_inter
        LEFT JOIN equipement equi ON equi.code_bar = o.code_equi
        LEFT JOIN employes emp ON emp.matricule = empc.matricule_emp  WHERE ROWNUM <= 50";

$stmt = oci_parse($connection, $sql);
if (!oci_execute($stmt)) {
    $error = oci_error($stmt);
    die("❌ Erreur SQL: " . $error['message']);
}


// $insert_query = "INSERT INTO employe_charge  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
// $insert_stmt = $connection_mysql->prepare($insert_query);
echo "<p class='emp'> Nombre des employes_charge: " . ($row['TOTAL']) . "<br>";
echo "</p>";
echo "<div class='table-responsive'>
        <table id='datatable' class='table table-sm table-bordered table-hover table-striped'>
            <thead class='table-light'>
                <tr>
                    <th>Date</th>
                    <th>Usine</th>
                    <th>Employé</th>
                    <th>Code Équipement</th>
                    <th>Description Équipement</th>
                    <th>N° OT</th>
                    <th>TS</th>
                    <th>Coût Intervention</th>
                    <th>TS Coût</th>
                    <th>Intervention</th>
                    <th>Classe</th>
                    <th>Type</th>
                    <th>Entité</th>
                    <th>actions</th>
                </tr>
            </thead>
            <tbody>";
if (isset($_POST['supprimer'])) {
    $id_empc = $_POST['supprimer']; // Récupérer l'ID à supprimer

    if (!empty($id_empc)) {
        $delete_query = "DELETE FROM employes WHERE ID_empc = :id_empc";
        $delete_stmt = oci_parse($connection, $delete_query);
        oci_bind_by_name($delete_stmt, ":id_empc", $id_empc);
        
        if (oci_execute($delete_stmt)) {
            echo "<script>alert('Employé supprimé avec succès.');</script>";
        } else {
            $e = oci_error($delete_stmt);
            echo "<script>alert('Erreur lors de la suppression : " . $e['message'] . "');</script>";
        }
    }
}
            
while ($row = oci_fetch_assoc($stmt)) {
        echo "<tr>
                    <td>{$row['DATE_E']}</td>
                    <td>{$row['USINE']}</td>
                    <td>{$row['DESC_EMP']}</td>
                    <td>{$row['CODE_EQUI']}</td>
                    <td>{$row['EQUI_DESC']}</td>
                    <td>{$row['N_OT']}</td>
                    <td>{$row['TS']}</td>
                    <td>{$row['COUT_INTER']}</td>
                    <td>{$row['TS_COU_INTER']}</td>
                    <td>{$row['DESC_INTER']}</td>
                    <td>{$row['CODE_CLASSE']}</td>
                    <td>{$row['CODE_TYPE']}</td>
                    <td>CTT GUEMASSA</td>
                    <td>
                        <form method='post' style='display:flex; flex-direction:row;'>
                            <input type='hidden' name='mat' value='{$row['ID_EMPC']}'>
                            <button class='del_but' onclick='return confirmDeletion();' name='supprimer' value='{$row['ID_EMPC']}'>
                                <i class='fas fa-trash-alt'></i>
                            </button>
                        </form>
                    </td>
                </tr>";
            }
            
    // $date_e = $row['DATE_E'];
    // $usine = $row['USINE'];
    // $desc_emp = $row['DESC_EMP'];
    // $code_equi = $row['CODE_EQUI'];
    // $equi_desc = $row['EQUI_DESC'];
    // $n_ot = $row['N_OT'];
    // $ts = $row['TS'];
    // $cout_inter = $row['COUT_INTER'];
    // $ts_cou_inter = $row['TS_COU_INTER'];
    // $desc_inter = $row['DESC_INTER'];
    // $code_classe = $row['CODE_CLASSE'];
    // $code_type = $row['CODE_TYPE'];
    // $entite = "CTT GUEMASSA";
    // $insert_stmt->bind_param(
    //     "sssssidddssss", 
    //         $date_e, 
    //         $usine, 
    //         $desc_emp, 
    //         $code_equi, 
    //         $equi_desc, 
    //         $n_ot, 
    //         $ts, 
    //         $cout_inter, 
    //         $ts_cou_inter, 
    //         $desc_inter, 
    //         $code_classe, 
    //         $code_type, 
    //         $entite 
    // );
    // Exécution de l'insertion
    // $insert_stmt->execute();
    


echo "</tbody>
      </table>
      </div>
      <script>
        function confirmDeletion() {

            var confirmation = confirm('Êtes-vous sûr de vouloir supprimer cet enregistrement ?');
            return confirmation;
        }
    </script>";

// Libération des ressources et fermeture de la connexion
oci_free_statement($stmt);
oci_close($connection);
?>
