<?php
session_start();


if (isset($_SESSION['username'])) {
    header('Location: accueil.php');  
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    $correct_username = 'ADMIN';
    $correct_password = '0000';

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username == $correct_username && $password == $correct_password) {
        $_SESSION['username'] = $username;
        
        header('Location: index.php');
        exit();
    } else {
        $error_message = "Nom d'utilisateur ou mot de passe incorrect.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <style>
        /* Style global */
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #1E3A5F; /* Couleur de fond */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-image: url('https://via.placeholder.com/1500x1500'); /* Ajouter un fond léger */
            background-size: cover;
            background-position: center;
            color: #fff;
        }

        .login-container {
            background-color: rgba(255, 255, 255, 0.9); /* Fond semi-transparent pour l'aspect pro */
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 420px;
        }

        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 24px;
            letter-spacing: 1px;
        }

        .login-container div {
            margin-bottom: 20px;
        }

        label {
            font-size: 14px;
            color: #444;
            margin-bottom: 5px;
            display: block;
        }

        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            font-size: 16px;
            border: 2px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
            background-color: #f9f9f9;
            transition: border-color 0.3s ease;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            border-color: #1E3A5F;
            outline: none;
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: #1E3A5F;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
            transition: background-color 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        button:hover {
            background-color: #163c54;
        }

        button i {
            margin-right: 10px;
        }

        .error-message {
            color: red;
            text-align: center;
            margin-bottom: 15px;
        }

        /* Icônes et design */
        .login-container::before {
            content: "\f2d1";  /* Icône de maintenance */
            font-family: 'Font Awesome 5 Free';
            font-weight: 900;
            font-size: 50px;
            text-align: center;
            display: block;
            margin-bottom: 20px;
            color: #1E3A5F;
        }
    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="login-container">
        <h2>Connexion à l'Espace Maintenance</h2>
        <?php if (isset($error_message)) { echo "<p class='error-message'>$error_message</p>"; } ?>
        <form method="post">
            <div>
                <label for="username">Nom d'utilisateur :</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div>
                <label for="password">Mot de passe :</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit"><i class="fas fa-tools"></i>Se connecter</button>
        </form>
    </div>
</body>
</html>

