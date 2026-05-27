<?php
require_once "../../accueil/models/model_connexion_bdd.php";
session_start();

// Vérification de la session utilisateur
if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

// Inclure le fichier de connexion à la base de données
require_once 'C:\xampp\htdocs\educonnect\apprenants\models\co_base.php';
$database = new Database();
$pdo = $database->getConnection();

// Récupération de l'ID de l'utilisateur
$utilisateur_id = $_SESSION['utilisateur_id'];

// Vérification si l'ID de l'évaluation à supprimer est fourni en POST
if (!isset($_POST['id'])) {
    echo "Erreur : ID de l'évaluation non spécifié.";
    exit();
}

$id_evaluation = $_POST['id'];

// Vérification si l'utilisateur a le droit de supprimer cette évaluation
$stmt = $pdo->prepare("SELECT * FROM evaluations WHERE id = :id AND utilisateur_id = :utilisateur_id");
$stmt->bindParam(':id', $id_evaluation);
$stmt->bindParam(':utilisateur_id', $utilisateur_id);
$stmt->execute();
$evaluation = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$evaluation) {
    echo "Erreur : Évaluation non trouvée ou vous n'avez pas la permission de la supprimer.";
    exit();
}

// Suppression de l'évaluation de la base de données
try {
    $stmt = $pdo->prepare("DELETE FROM evaluations WHERE id = :id AND utilisateur_id = :utilisateur_id");
    $stmt->bindParam(':id', $id_evaluation);
    $stmt->bindParam(':utilisateur_id', $utilisateur_id);
    $stmt->execute();

    // Redirection vers la liste des évaluations après la suppression
    header("Location: controller_evaluation.php");
    exit();
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
