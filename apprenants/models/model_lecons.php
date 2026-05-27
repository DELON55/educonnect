<?php
require_once "../../accueil/models/model_connexion_bdd.php";

function getLecons() {
    global $db;

    try {
        $sql = "SELECT lecons.*, cours.titre AS titre_cours
                FROM lecons
                INNER JOIN cours ON lecons.fk_cours = cours.id
                ORDER BY cours.titre, lecons.ordre_dans_le_cours";

        $stmt = $db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return [];
    }
}
?>
