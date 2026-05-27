<?php

class model_lecon {
    private $conn;

    function __construct($db) {
        $this->conn = $db;
    }

    public function getPopularlecons() {
        $stmt = $this->conn->query("SELECT id, titre, description_lecon FROM lecons ORDER BY popularite DESC LIMIT 5");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
function getLeconById($db, $id) {
    if (!$db) {
        return null;
    }
    
    $stmt = $db->prepare("SELECT * FROM lecons WHERE id = :id");
    $stmt->execute(['id' => $id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}   
