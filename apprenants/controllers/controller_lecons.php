<?php
include 'C:\xampp\htdocs\educonnect\apprenants\models\co_base.php';

// Créer une instance de la classe Database
$database = new Database();
$conn = $database->getConnection();

$lessons = [];

if ($conn) {
    $sql = "
        SELECT 
            lecons.id, 
            lecons.titre AS lecon_titre, 
            lecons.description_lecon, 
            lecons.ordre_dans_le_cours, 
            lecons.url_pdf,
            cours.titre AS cours_titre, 
            utilisateurs.nom AS enseignant_nom, 
            utilisateurs.prenom AS enseignant_prenom 
        FROM 
            lecons 
        JOIN 
            cours ON lecons.fk_cours = cours.id 
        LEFT JOIN 
            utilisateurs ON cours.fk_enseignants = utilisateurs.id
    ";

    try {
        $stmt = $conn->query($sql);
        if ($stmt->rowCount() > 0) {
            $lessons = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    } catch(PDOException $e) {
        echo "Erreur lors de l'exécution de la requête : " . $e->getMessage();
    }

    // Fermer la connexion à la base de données
    $conn = null;
} else {
    echo "Erreur de connexion à la base de données.";
}
?>
