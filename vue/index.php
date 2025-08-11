<?php
session_start();

if (!isset($_SESSION['username'])) {
    header('Location: login.php');  
    exit();
}
?>

<?php
    include '../db/db.php'; 

    if (!$connection) {
        die("❌ Error connecting to Oracle: " . print_r(oci_error(), true));
    }

    $ot_count_query = "SELECT COUNT(*) AS total_ot FROM ot";
    $ot_count_query_t = "SELECT COUNT(*) AS total_ot_t FROM ot where etat ='T'";
    $ot_count_query_c = "SELECT COUNT(*) AS total_ot_c FROM ot where etat ='C'";
    $ot_count_query_a = "SELECT COUNT(*) AS total_ot_a FROM ot where etat ='A'";
    $equip_count_query = "SELECT COUNT(*) AS total_equip FROM equipement";
    $interv_count_query = "SELECT COUNT(*) AS total_interv FROM intervention";

    $emp_count_query = "SELECT COUNT(*) AS emp FROM employes";
    $empc_count_query = "SELECT COUNT(*) AS empc FROM employe_charge";

    // Fix MTTR query with proper syntax
    $MTTR = "
    SELECT 
        z.code_zone,  
        SUM(ot.temps_arret) / COUNT(ot.n_ot) AS MTTR
    FROM OT
    JOIN EQUIPEMENT equi ON equi.code_bar = ot.code_equi
    JOIN ATELIER a ON a.code_at = equi.code_a
    JOIN ZONE z ON z.code_zone = a.code_zone
    GROUP BY z.code_zone";


    $MTTR_stmt = oci_parse($connection, $MTTR);
    oci_execute($MTTR_stmt);


    $mttr_results = [];
    while ($row = oci_fetch_assoc($MTTR_stmt)) {
        $mttr_results[] = $row;
    }

    $ot_stmt = oci_parse($connection, $ot_count_query);
    $ot_stmt_t = oci_parse($connection, $ot_count_query_t);
    $ot_stmt_c = oci_parse($connection, $ot_count_query_c);
    $ot_stmt_a = oci_parse($connection, $ot_count_query_a);

    $equip_stmt = oci_parse($connection, $equip_count_query);
    $interv_stmt = oci_parse($connection, $interv_count_query);

    $emp_stmt = oci_parse($connection, $emp_count_query);
    $empc_stmt = oci_parse($connection, $empc_count_query);

    // Execute each query
    oci_execute($ot_stmt);
    oci_execute($ot_stmt_t);
    oci_execute($ot_stmt_c);
    oci_execute($ot_stmt_a);

    oci_execute($equip_stmt);
    oci_execute($interv_stmt);

    oci_execute($emp_stmt);
    oci_execute($empc_stmt);


    $ot_count_row = oci_fetch_assoc($ot_stmt);
    $ot_count_row_t = oci_fetch_assoc($ot_stmt_t);
    $ot_count_row_c = oci_fetch_assoc($ot_stmt_c);
    $ot_count_row_a = oci_fetch_assoc($ot_stmt_a);
    $equip_count_row = oci_fetch_assoc($equip_stmt);
    $interv_count_row = oci_fetch_assoc($interv_stmt);
    $emp_count_row = oci_fetch_assoc($emp_stmt);
    $empc_count_row = oci_fetch_assoc($empc_stmt);


    $ot_count = $ot_count_row['TOTAL_OT'];
    $ot_count_t = $ot_count_row_t['TOTAL_OT_T'];
    $ot_count_c = $ot_count_row_c['TOTAL_OT_C'];
    $ot_count_a = $ot_count_row_a['TOTAL_OT_A'];
    $equip_count = $equip_count_row['TOTAL_EQUIP'];
    $interv_count = $interv_count_row['TOTAL_INTERV'];

    $emp_count = $emp_count_row['EMP'];
    $empc_count = $empc_count_row['EMPC'];


    oci_free_statement($ot_stmt);
    oci_free_statement($ot_stmt_t);
    oci_free_statement($ot_stmt_c);
    oci_free_statement($ot_stmt_a);
    oci_free_statement($equip_stmt);
    oci_free_statement($interv_stmt);
    oci_free_statement($emp_stmt);
    oci_free_statement($empc_stmt);
    oci_free_statement($MTTR_stmt);


    oci_close($connection);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/sweetalert2@11'></script>
    <title>Dashboard</title>
    <link rel="stylesheet" href='style.css'>
    <style>
        .dashboard {
            display: flex;
            justify-content: space-around;
            margin-top: 30px;
        }
        .container {
        padding: 30px;
        background-color: #f8f9fa; /* Couleur douce pour le fond */
    }

    /* Style pour chaque card */
    .card {
        border-radius: 10px;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 20px;
        transition: box-shadow 0.3s ease-in-out;
    }

    .card:hover {
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.2);
    }

    .card-body {
        padding: 20px;
    }

    .card-title {
        font-size: 20px;
        font-weight: 600;
        color: #1E3A5F; /* Bleu pour un aspect professionnel */
        margin-bottom: 10px;
    }

    .card-text {
        font-size: 24px;
        font-weight: bold;
        color: #4E73DF; /* Bleu principal pour les nombres */
    }

    /* Style pour la row (alignement) */
    .row {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
    }

    /* Style pour les colonnes */
    .col-md-4 {
        flex: 1;
        margin: 10px;
        max-width: 30%;
    }

    /* Style pour les paragraphes dans les cards */
    .pn {
        font-size: 26px;
        font-weight: normal;
        color: #555;
    }

    /* Style pour le bouton */
    .card-body button {
        background-color: #4E73DF;
        color: #fff;
        padding: 12px 30px;
        font-size: 16px;
        font-weight: 600;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        transition: background-color 0.3s ease, transform 0.3s ease;
        text-align: center;
    }

    .card-body button:hover {
        background-color: #2C5EB8; 
        transform: translateY(-3px); 
    }

    .card-body button a {
        color: #fff;
        text-decoration: none;
    }

    .card-body button a:hover {
        text-decoration: underline;
    }

        @media (max-width: 768px) {
            .dashboard {
                flex-direction: column;
                align-items: center;
            }
            .card {
                width: 80%;
                margin-bottom: 20px;
            }
        }
        
        h1 {
        font-size: 42px;
        font-weight: 600;
        color: #1E3A5F;
        text-transform: capitalize; 
        margin-top: 20px; 
        margin-bottom: 10px; 
        padding: 15px 30px;
        border-left: 5px solid #4E73DF; 
        border-radius: 8px; 
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1); 
        background: #fff; 
        transition: all 0.3s ease; 
        }

        h1:hover {
            transform: translateY(-4px); 
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.2); 
        }
        h1 span {
            color: #4E73DF; 
            font-weight: 700;
        }
    </style>
</head>
<body>
        <div id="menu" >
                <button class='but' name='cnx' onclick="window.location.href='test_oracle_mysql.php'"><i id='i' class="fa-solid fa-database"></i><p>Vérifier cnx</p></button>
                <button class='but' name='home' onclick="window.location.href='index.php'"><i id='i' class="fa-solid fa-house"></i><p>Acceuil</p></button>
                <button class='but' name='ot' onclick="window.location.href='ot.php'"><i id='i' class="fa-brands fa-creative-commons-nd"></i><p>OT</p></button>
                <button class='but' name='equi' onclick="window.location.href='equipement.php'"><i id='i' class="fa-solid fa-hammer"></i><p>Équipement</p></button>
                <button class='but' name='inter' onclick="window.location.href='inter.php'"><i id='i' class="fa-solid fa-tools"></i><p>Intervention</p></button>
                <button class='but' name='empc' onclick="window.location.href='empc.php'"><i id='i'  class="fa-solid fa-list-check"></i><p>Employés charge</p></button>
                <button class='but' name ='emp' onclick="window.location.href='employes.php'"><i id='i' class="fa-solid fa-user"></i><p>Employés</p></button>
                <button class='but' name ='zone' onclick="window.location.href='zone.php'"><i id='i' class="fa-solid fa-solid fa-thumbtack"></i><p>Zone</p></button>
                <button class='but' name ='cpt' onclick="window.location.href='compte.php'"><i id='i' class="fa-solid fa-user"></i><p>Compte</p></button> 
        </div>
        <div class="welcome-container">
           <h1>Bonjour <span><?php echo $_SESSION['username']; ?></span></h1>
        </div>
        <div class="container">
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total OTs</h5>
                    <p class="card-text"><?= $ot_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Equipements</h5>
                    <p class="card-text"><?= $equip_count ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Total Interventions</h5>
                    <p class="card-text"><?= $interv_count ?></p>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="pn"><em>Nombre des OT terminés :</em><p class="card-text"> <?= $ot_count_t ?></p></p><br>
                    <p class="pn"><em>Nombre des OT en cours :</em><p class="card-text"> <?= $ot_count_c ?></p></p><br>
                    <p class="pn"><em>Nombre des OT en attente :</em><p class="card-text"> <?= $ot_count_a ?></p></p><br>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <p class="pn"><em>Total Employés :</em><br> <p class="card-text"><?= $emp_count ?></p></p><br>
                    <p class="pn"><em>Total Employés charge :</em> <p class="card-text"><?= $empc_count ?></p></p><br>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h4>Pour une visualisation complète des données</h4><br>
                    <button>
                        <a href="https://ofpptcasa-my.sharepoint.com/:u:/g/personal/2003052400402_ofppt-edu_ma/EX2yaSfWXU1Dr2D9-8UjBRoBjxxubN9LObANUZE01aioyw?e=670amE" target="_blank">
                            Afficher le rapport
                        </a>
                    </button><br><br>
                    <button>
                        <a href="https://app.powerbi.com/links/DU6_o66bFh?ctid=dae54ad7-43df-47b7-ae86-4ac13ae567af&pbi_source=linkShare&bookmarkGuid=f0926013-b4a7-49b8-bc17-6e6a8dbfe71b" target="_blank">
                            Afficher le rapport dans power bi service
                        </a>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
      </div>

    


</div>
</body>
</html>
