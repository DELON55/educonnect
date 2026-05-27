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
    $id_rendus = isset($_POST['id_rendus']) ? $_POST['id_rendus'] : '';
    $note = isset($_POST['note']) ? $_POST['note'] : '';


    // Insertion des données dans la base de données
    try {
        // Commencer une transaction
        $pdo->beginTransaction();

        // Préparer et exécuter l'insertion dans la table `notations`
        $notation = $pdo->prepare("
            INSERT INTO notations (note, fk_enseignants)
            VALUES (:note, :fk_enseignants)
        ");
        $notation->bindParam(':note', $note, PDO::PARAM_INT);
        $notation->bindParam(':fk_enseignants', $utilisateur_id, PDO::PARAM_INT);
        $notation->execute();

        // Récupérer l'ID de la nouvelle notation
        $notation_id = $pdo->lastInsertId();

        // Mettre à jour la table `rendus` avec l'ID de la nouvelle notation
        $updateRendus = $pdo->prepare("
            UPDATE rendus
            SET fk_notations = :notation_id
            WHERE id = :id_rendus
        ");
        $updateRendus->bindParam(':notation_id', $notation_id, PDO::PARAM_INT);
        $updateRendus->bindParam(':id_rendus', $id_rendus, PDO::PARAM_INT);
        $updateRendus->execute();

        // Valider la transaction
        $pdo->commit();

        // Redirection vers la liste des évaluations après l'ajout
        header("Location: controller_rendu.php");
        exit();
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

include_once "../views/view_notations_form.php"

?>

