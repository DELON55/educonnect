<?php
class model_commentaire {
    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getUserCommentaires() {
        $stmt = $this->db->query("SELECT utilisateurs.nom, commentaires.contenu, commentaires.date_creation
        FROM commentaires
        JOIN utilisateurs ON commentaires.fk_utilisateurs = utilisateurs.id
        ORDER BY commentaires.date_creation DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
