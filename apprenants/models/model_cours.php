<?php
require_once "../../accueil/models/model_connexion_bdd.php";

function getCourses($offset, $limit) {
    global $db;

    try {
        $sql = "SELECT * FROM cours LIMIT :limit OFFSET :offset";
        $stmt = $db->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return [];
    }
}

function getTotalCourses() {
    global $db;

    try {
        $sql = "SELECT COUNT(*) FROM cours";
        $stmt = $db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchColumn();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return 0;
    }
}

function suivreCours($id_utilisateur, $id_cours) {
    global $db;

    try {
        $sql = "INSERT INTO cours_suivis (id_utilisateur, id_cours) VALUES (:id_utilisateur, :id_cours)";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id_utilisateur', $id_utilisateur);
        $stmt->bindParam(':id_cours', $id_cours);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>
