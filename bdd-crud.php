<?php
/**
 * Ce fichier contient les fonctions de CRUD pour les utilisateurs et les tâches.
 * Il est utilisé pour interagir avec la base de données.
 * Presque toutes les pages de l'application utilisent ce fichier.
 * 
 * A vous de remplir ces fonction pour qu'elles fonctionnent correctement.
 * 
 * Vous pourrez ainsi facilement les utiliser dans les autres fichiers et construire votre site sans plus vous soucier du SQL.
 */

use Dom\Text;

session_start();









function connect_database() : PDO{
    $database = new PDO("mysql:host=127.0.0.1;dbname=app-database","root","root");
    return $database;
}

// CRUD User
// Create (signin)
function create_user($name,$password)   {
    $database = connect_database();

    $request = $database->prepare("INSERT INTO User (name,password) VALUES (?,?)");
    $isSuccess = $request->execute([
        $_POST["name"],
        password_hash($_POST["password"],PASSWORD_DEFAULT)
    ]);

    if ($isSuccess) {
        return (int) $database->lastInsertId(); // Récupère l'ID de l'utilisateur créé
        } else {
            return null;
        }
}

    // TODO

    return $user_id;

// Read (login)
function get_user(int $id) : array | null {

   
    $database = connect_database();

           // 1. request
    $request = $database->prepare("SELECT * FROM User WHERE name=?");
    $request->execute([
        $_POST["name"]
    ]);
    $user = $request->fetch(PDO::FETCH_ASSOC);
    $_SESSION["user_id"] = $user["id"];
                header("Location: index.php");

    
    // TODO 

    return $user;
}



// CRUD Task
// Create
function add_task(string $name,string $description) : int | null {
    $database = connect_database();

    
    return $task_id;
}

//Read
function get_task(int $id) : array | null {
    $database = connect_database();
    // TODO
    return $task;
}

function get_all_task() : array | null {
    $database = connect_database();
    // TODO
    return $tasks;
}

// Delete (BONUS)
function delete_task(int $id) : bool{
    $database = connect_database();
    // TODO
    return $isSuccessful;
}