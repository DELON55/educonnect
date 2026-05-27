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
    $type_eval = isset($_POST['type_eval']) ? $_POST['type_eval'] : '';
    $titre = isset($_POST['titre']) ? $_POST['titre'] : '';
    $date_debut = isset($_POST['date_debut']) ? $_POST['date_debut'] : '';
    $date_fin = isset($_POST['date_fin']) ? $_POST['date_fin'] : '';
    $instruction = isset($_POST['instruction']) ? $_POST['instruction'] : '';
    $difficulte = isset($_POST['difficulte']) ? $_POST['difficulte'] : '';
    $sujet = '';

    // Gestion de l'upload du fichier sujet
    if (isset($_FILES['sujet']) && $_FILES['sujet']['error'] === 0) {
        $uploadDir = "upload/evals/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $tempPath = $_FILES['sujet']['tmp_name'];
        $originalFileName = $_FILES['sujet']['name'];
        $fileExtension = pathinfo($originalFileName, PATHINFO_EXTENSION);
        $newFileName = uniqid() . '.' . $fileExtension;
        $destinationPath = $uploadDir . $newFileName;

        if (move_uploaded_file($tempPath, $destinationPath)) {
            $sujet = $destinationPath;
        } else {
            echo "Erreur lors du téléchargement du fichier.";
            exit();
        }
    }

    // Insertion des données dans la base de données
    try {
        $stmt = $pdo->prepare("INSERT INTO evaluations 
            (type_eval, titre, date_debut, date_fin, instruction, difficulte, sujet, utilisateur_id) 
            VALUES 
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

        // Redirection vers la liste des évaluations après l'ajout
        header("Location: index.php");
        exit();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <title>Ajouter une Évaluation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 1rem 0;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
            text-align: center;
            margin-top: 20px;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="date"], input[type="file"], select, textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<div class="header">
    <header>
        <nav>
            <?php include('../../accueil/views/header.php'); ?>
        </nav>
    </header>
    <h1>Ajouter une Évaluation</h1>
    </div>
    <div class="navbar">
            <a href="../controllers/controller_ajouter_membre.php">Ajouter un membres</a>
            <a href="../controllers/controller_publier_cours.php">Publier Cours</a>
            <a href="../controllers/controller_supprimer_cours.php">Supprimer Cours</a>
            <a href="../controllers/controller_modifier1_cours.php">Modifier Cours</a>
            <a href="../controllers/controller_evaluation.php">Créer une évaluation</a>
            <a href="../controllers/controller_rendu.php">Noter les rendus</a>
            <a href="../../accueil/controllers/controller_deconnection.php">Déconnexion</a>
            
    </div>
</div>

<div class="container">
    <form action="../controllers/controller_ajouter_evaluation.php" method="post" enctype="multipart/form-data">
        <label for="type_eval">Type d'évaluation :</label>
        <input type="text" id="type_eval" name="type_eval" required>

        <label for="titre">Titre de l'évaluation :</label>
        <input type="text" id="titre" name="titre" required>

        <label for="date_debut">Date de début :</label>
        <input type="date" id="date_debut" name="date_debut" required>

        <label for="date_fin">Date de fin :</label>
        <input type="date" id="date_fin" name="date_fin" required>

        <label for="instruction">Instruction(s) :</label>
        <textarea id="instruction" name="instruction" rows="4" cols="50"></textarea>

        <label for="difficulte">Difficulté :</label>
        <select id="difficulte" name="difficulte">
            <option value="1">Facile</option>
            <option value="2">Moyen</option>
            <option value="3">Difficile</option>
        </select>

        <label for="sujet">Sujet de l'évaluation (PDF) :</label>
        <input type="file" id="sujet" name="sujet" accept="application/pdf" required>

        <input type="submit" value="Ajouter l'évaluation">
    </form>
</div>

</body>
</html>
