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
$type_utilisateurs = $_SESSION['type_utilisateurs'];

$evaluations = getEvaluationsByUserId($utilisateur_id, $type_utilisateurs);

require '../views/view_evaluation.php';
?>