<?php
require_once 'database.php';

class ForumModel {
    private $conn;

     function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

     function createForum($title, $description) {
        
        $query = "INSERT INTO forums (titre, description_forum) VALUES (:titre, :description_forum)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':titre', $title);
        $stmt->bindParam(':description_forum', $description);
        return $stmt->execute();
    }

     function getForums() {
        $query = "SELECT * FROM forums";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

     function createMessage($forum_id, $user_id, $content) {
        $query = "INSERT INTO discussions (forum_id, utilisateur_id, content, created_at) VALUES (:forum_id, :utilisateur_id, :content, NOW())";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':forum_id', $forum_id);
        $stmt->bindParam(':utilisateur_id', $user_id);
        $stmt->bindParam(':content', $content);
        return $stmt->execute();
    }

     function getMessagesByForumId($forum_id) {
        $query = "SELECT * FROM discussions WHERE forum_id = :forum_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':forum_id', $forum_id);
        $stmt->execute();
        return $stmt;
    }
}
?>
