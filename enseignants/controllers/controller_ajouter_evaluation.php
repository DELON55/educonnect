<?php
require_once "../../accueil/models/model_connexion_bdd.php";
session_start();

// Inclure le fichier de connexion à la base de données
require_once 'C:\xampp\htdocs\educonnect\apprenants\models\co_base.php';
// Instance de la classe Database pour obtenir la connexion PDO
$database = new Database();
$pdo = $database->getConnection();
//
require_once '../models/model_evaluation.php';
//
if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

$utilisateur_id = $_SESSION['utilisateur_id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $type_eval = isset($_POST['type_eval']) ? $_POST['type_eval'] : '';
    $titre = isset($_POST['titre']) ? $_POST['titre'] : '';
    $date_debut = isset($_POST['date_debut']) ? $_POST['date_debut'] : '';
    $date_fin = isset($_POST['date_fin']) ? $_POST['date_fin'] : '';
    $instruction = isset($_POST['instruction']) ? $_POST['instruction'] : '';
    $difficulte = isset($_POST['difficulte']) ? $_POST['difficulte'] : '';
    $sujet = "";
    $isMove = false;

    if (isset($_FILES['sujet']) && $_FILES['sujet']['error'] == 0) {
        $tempPath = $_FILES['sujet']['tmp_name'];
        $originalFileName = $_FILES['sujet']['name'];
        $fileSize = $_FILES['sujet']['size'];
        $fileType = $_FILES['sujet']['type'];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);

        $uploadDir = "upload/evals/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $uniqueId = uniqid();
        $newFileName = $titre . '_' . $uniqueId . '.' . $fileExtension;
        $destinationPath = $uploadDir . basename($newFileName);

        if (move_uploaded_file($tempPath, $destinationPath)) {
            $isMove = true;
        }
        $sujet = $destinationPath;
    }
    try {
        $stmt = $pdo->prepare("INSERT INTO evaluations 
        (type_eval, titre, date_debut, date_fin, instruction, difficulte, sujet, utilisateur_id) VALUES 
        (:type_eval, :titre, :date_debut, :date_fin, :instruction, :difficulte, :sujet, :utilisateur_id)");
        $stmt->bindParam(':type_eval', $type_eval);
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':date_debut', $date_debut);
        $stmt->bindParam(':date_fin', $date_fin);
        $stmt->bindParam(':instruction', $instruction);
        $stmt->bindParam(':difficulte', $difficulte);
        $stmt->bindParam(':sujet', $sujet);
        $stmt->bindParam(':utilisateur_id', $utilisateur_id);
        $stmt->execute();
        echo "<script>window.location.href = 'controller_evaluation.php';</script>";
        exit();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>