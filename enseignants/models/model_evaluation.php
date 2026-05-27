<?php
require_once 'C:\xampp\htdocs\educonnect\apprenants\models\co_base.php';

function getEvaluationsByUserId($userId, $type) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    try {
        $stmt = null;
        if($type === 'enseignant'){
            $stmt = $pdo->prepare("SELECT * FROM evaluations WHERE utilisateur_id = :userId");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        }else {
            $stmt = $pdo->prepare("SELECT * FROM evaluations");
        }

        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return [];
    }
}


function deleteEvaluation($id) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    try {
        $stmt = $pdo->prepare("DELETE FROM evaluations WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

function getEvaluationById($id) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM evaluations WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return null;
    }
}


function getRendusByUserId($id_utilisateur){
    $database = new Database();
    $pdo = $database->getConnection();

    try {
        $stmt = $pdo->prepare("
            SELECT r.contenue, 
               r.date_soumission, r.id,
               e.type_eval, 
               e.date_debut, 
               e.date_fin, 
               e.titre,
               e.instruction, 
               e.sujet, 
               e.difficulte,
               u.nom,
               u.prenom,
               u.email,
               n.note
            FROM rendus r
            LEFT JOIN evaluations e ON r.fk_evaluations = e.id
            LEFT JOIN apprenants a ON r.fk_apprenants = a.fk_utilisateurs
            LEFT JOIN utilisateurs u ON a.fk_utilisateurs = u.id
            LEFT JOIN notations n ON r.fk_notations = n.id
            WHERE e.utilisateur_id = :userId
        ");
        $stmt->bindParam(':userId', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return [];
    }
}

function updateEvaluation($id, $type_eval, $titre, $date_debut, $date_fin, $instruction, $difficulte, $sujet) {
    $database = new Database();
    $pdo = $database->getConnection();
    
    try {
        $stmt = $pdo->prepare("UPDATE evaluations SET type_eval = :type_eval, titre = :titre, date_debut = :date_debut, date_fin = :date_fin, instruction = :instruction, difficulte = :difficulte, sujet = :sujet WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':type_eval', $type_eval);
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':date_debut', $date_debut);
        $stmt->bindParam(':date_fin', $date_fin);
        $stmt->bindParam(':instruction', $instruction);
        $stmt->bindParam(':difficulte', $difficulte);
        $stmt->bindParam(':sujet', $sujet);
        $stmt->execute();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}


?>
