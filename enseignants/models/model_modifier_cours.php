<?php

require_once "../../accueil/models/model_connexion_bdd.php";

function recupererCoursParTitre($titre) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM cours WHERE titre = ?');
    $stmt->execute([$titre]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function mettreAJourCours($newTitre, $newDescription, $oldTitre) {
    global $db;
    $stmt = $db->prepare('UPDATE cours SET titre = ?, description_cours = ? WHERE titre = ?');
    return $stmt->execute([$newTitre, $newDescription, $oldTitre]);
}
?>