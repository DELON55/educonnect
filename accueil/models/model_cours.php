<?php
// model_cours.php

class model_cours {
    private $conn;

     function __construct($db) {
        $this->conn = $db;
    }

     function rechercherCours($query) {
        $query = "%$query%";
        $sql = "SELECT * FROM cours WHERE titre LIKE :query OR description_cours LIKE :query";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':query', $query, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>