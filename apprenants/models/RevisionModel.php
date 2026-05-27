<?php
// RevisionModel.php
require_once 'co_base.php';

class RevisionModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getCourses() {
        $query = "SELECT id, titre FROM cours";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRevisions() {
        $query = "SELECT r.id, r.method_type, r.description, r.resource_url, c.titre as cours_titre
                  FROM revision r
                  JOIN cours c ON r.cours_id = c.id";
        $stmt = $this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
