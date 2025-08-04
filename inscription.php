<?php

session_start();

require_once "bdd-crud.php";


connect_database();
$isSuccess = false;

if (
    isset($_POST["name"]) &&
    isset($_POST["password"]))
    {

create_user($_POST["name"],
        password_hash($_POST["password"],PASSWORD_DEFAULT)
    );
    }
 
?>


<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription</title>
</head>

<body>
   <!-- TODO Formulaire pour s'inscrire (créer un utilisateur) -->

    <h1>Créer un compte</h1>   

    <form action="" method="post">
    <input type="text" name="name">
    <input type="password" name="password">
    <button>S'incrire</button>

    <a href="login.php">Se connecter</a>


    <?php if($isSuccess):?>
        <p>Création du compte réussi.</p>
        <a href="index.php">Se connecter</a>

    <?php endif;?>


</form>


</body>

</html>