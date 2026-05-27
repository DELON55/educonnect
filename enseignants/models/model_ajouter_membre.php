<?php
require_once "../../accueil/models/model_connexion_bdd.php";

function verifierUtilisateur($nom) {
    global $db;
    $stmt = $db->prepare('SELECT id FROM utilisateurs WHERE nom = ?');
    $stmt->execute([$nom]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function verifierApprenant($utilisateur_id) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM apprenants WHERE fk_utilisateurs = ?');
    $stmt->execute([$utilisateur_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function ajouterMembre($utilisateur_id) {
    global $db;
    $stmt = $db->prepare('INSERT INTO apprenants (fk_utilisateurs, banni) VALUES (?, FALSE)');
    return $stmt->execute([$utilisateur_id]);
}

function reactiverApprenant($utilisateur_id) {
    global $db;
    $stmt = $db->prepare('UPDATE apprenants SET banni = FALSE WHERE fk_utilisateurs = ?');
    return $stmt->execute([$utilisateur_id]);
}
?>
