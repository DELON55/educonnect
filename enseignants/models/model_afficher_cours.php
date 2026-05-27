<?php
session_start();
require_once "../../accueil/models/model_connexion_bdd.php";

// Requette pour recuperer tous les cours
function afficherCours($db) {
    $recupCours = $db->query('SELECT * FROM cours');
    return $recupCours->fetchAll(PDO::FETCH_ASSOC);
}
?>