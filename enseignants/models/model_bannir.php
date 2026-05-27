<?php
require_once "../../accueil/models/model_connexion_bdd.php";

function recupererUtilisateurParId($id) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM apprenants WHERE fk_utilisateurs = ?');
    $stmt->execute([$id]);
    return $stmt;
}

function bannirUtilisateur($id) {
    global $db;
    $stmt = $db->prepare('UPDATE apprenants SET banni = TRUE WHERE fk_utilisateurs = ?');
    return $stmt->execute([$id]);
}

?>