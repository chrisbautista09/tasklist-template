<?php

session_start();

require_once "bdd-crud.php";
// TODO Connection Utilisateur via la session


if ($_POST["password"]==$user["password"]){
                $_SESSION["user_id"] = $user["id"];
                header("Location: index.php");
                
            }

get_user($_POST["name"], $_POST["password"]);


?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Connexion</h1>
    <!-- TODO Formulaire de connexion -->

    <form action="" method="post">
    <input type="text" name="name">
    <input type="password" name="password">
    <button>Se connecter</button>

    <a href="inscription.php">Pas de compte ? S'inscrire</a>

    <?php if ($error = null): ?> 
            <pre> Créer un compte</pre>
            <a href="login.php">Se connecter</a>

    <?php endif ?>
</body>
</html>