<?php
require_once "../../accueil/models/model_connexion_bdd.php";

function insererCours($titre, $description_cours) {
    global $db;
    $stmt = $db->prepare('INSERT INTO cours(titre, description_cours) VALUES (?, ?)');
    $stmt->execute(array($titre, $description_cours));
}

?>