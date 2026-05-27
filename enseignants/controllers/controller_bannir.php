<?php
session_start();
require "../models/model_bannir.php";

$message = "";

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $Id = htmlspecialchars($_GET['id']);
    $recupUser = recupererUtilisateurParId($Id);
    
    if ($recupUser->rowCount() > 0) {
        if (bannirUtilisateur($Id)) {
            header('Location: ../controllers/controller_membre.php');
            exit();
        } else {
            $message = "Une erreur s'est produite lors de la tentative de bannir l'utilisateur.";
        }
    } else {
        $message = "Aucun membre n'a été trouvé.";
    }
} else {
    $message = "L'identifiant n'a pas été récupéré.";
}

include "../views/view_membre.php";
?>