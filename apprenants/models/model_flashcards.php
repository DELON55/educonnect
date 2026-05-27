<?php
require_once "../../accueil/models/model_connexion_bdd.php";

function getFlashcards() {
    global $db;

    try {
        $sql = "SELECT flashcard_id, question FROM revision";
        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return [];
    }
}
?>
