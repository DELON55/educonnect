<?php
require_once "../../accueil/models/model_connexion_bdd.php";
session_start();

// Vérification de la session utilisateur
if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

// Récupération de l'ID de l'utilisateur
$utilisateur_id = $_SESSION['utilisateur_id'];

// Inclure le fichier de connexion à la base de données
require_once 'C:\xampp\htdocs\educonnect\apprenants\models\co_base.php';
$database = new Database();
$pdo = $database->getConnection();

// Traitement du formulaire d'ajout d'évaluation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fk_evaluation = isset($_POST['id_evaluations']) ? $_POST['id_evaluations'] : '';
    $contenue = '';

    // Gestion de l'upload du fichier contenue
    if (isset($_FILES['contenue']) && $_FILES['contenue']['error'] === 0) {
        $uploadDir = "upload/evals/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tempPath = $_FILES['contenue']['tmp_name'];
        $originalFileName = $_FILES['contenue']['name'];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $newFileName = uniqid() . '.' . $fileExtension;
        $destinationPath = $uploadDir . $newFileName;

        if (move_uploaded_file($tempPath, $destinationPath)) {
            $contenue = $destinationPath;
        } else {
            echo "Erreur lors du téléchargement du fichier.";
            exit();
        }
    }

    // Insertion des données dans la base de données
    try {
        $stmt = $pdo->prepare("INSERT INTO rendus 
            (contenue, fk_evaluations, fk_apprenants) 
            VALUES 
            (:contenue, :fk_evaluations, :fk_apprenants)");
        $stmt->bindParam(':contenue', $contenue);
        $stmt->bindParam(':fk_evaluations', $fk_evaluations);
        $stmt->bindParam(':fk_apprenants', $utilisateur_id);
        $stmt->execute();

        // Redirection vers la liste des évaluations après l'ajout
        header("Location: controller_evaluation.php");
        exit();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

include_once "../views/view_soumettre_evaluation.php"

?>

