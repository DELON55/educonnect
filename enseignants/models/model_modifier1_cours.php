<?php


require_once "../../accueil/models/model_connexion_bdd.php";

function verifierCours($titre) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM cours WHERE titre = ?');
    $stmt->execute([$titre]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>