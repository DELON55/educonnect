<?php
session_start();

require_once "../models/model_membre.php";

/* Vérifiez si l'utilisateur est connecté et si son ID est disponible dans la session
if (!isset($_SESSION['id'])) {
    header("Location: ../index.php");
    exit();
}
*/
$userId = $_SESSION['utilisateur_id']; // ID de l'utilisateur connecté

// Récupérez les informations de l'enseignant connecté
$recupEnseignant = getEnseignant($db, $userId);

include "../views/view_profil.php";
?>
