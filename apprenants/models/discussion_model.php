<?php
require_once 'database.php';

class DiscussionModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function createDiscussion($forum_id, $utilisateur_id, $contenu) {
        $query = "INSERT INTO discussions (fk_forum, utilisateur_id, contenu, created_at) 
                  VALUES (:forum_id, :utilisateur_id, :contenu, CURRENT_TIMESTAMP)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":forum_id", $forum_id);
        $stmt->bindParam(":utilisateur_id", $utilisateur_id);
        $stmt->bindParam(":contenu", $contenu);
        $stmt->execute();

        // Mettre à jour le nombre de discussions dans le forum
        $updateQuery = "UPDATE forums SET nombre_discution = nombre_discution + 1 WHERE id = :forum_id";
        $updateStmt = $this->conn->prepare($updateQuery);
        $updateStmt->bindParam(":forum_id", $forum_id);
        return $updateStmt->execute();
    }

    public function getDiscussions($forum_id) {
        $query = "SELECT discussions.id, discussions.contenu, discussions.created_at, utilisateurs.nom AS utilisateur_nom FROM discussions 
                  INNER JOIN utilisateurs ON discussions.utilisateur_id = utilisateurs.id
                  WHERE fk_forum = :forum_id
                  ORDER BY discussions.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":forum_id", $forum_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
