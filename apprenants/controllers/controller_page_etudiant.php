<?php
session_start();
require_once '../models/model_cours.php';

// Vérification de la session utilisateur
if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

$id_utilisateur = $_SESSION['utilisateur_id'];

// Gestion de l'ajout d'un cours suivi
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['suivre_cours']) && isset($_POST['id_cours'])) {
    suivreCours($id_utilisateur, $_POST['id_cours']);
    $message = "Le cours a été ajouté à votre liste de cours suivis.";
}

// Pagination
$coursesPerPage = 4;
$totalCourses = getTotalCourses();
$totalPages = ceil($totalCourses / $coursesPerPage);

$currentPage = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($currentPage < 1) $currentPage = 1;
if ($currentPage > $totalPages) $currentPage = $totalPages;

$offset = ($currentPage - 1) * $coursesPerPage;

// Récupération des cours
$courses = getCourses($offset, $coursesPerPage);

// Inclure la vue pour afficher les cours
include '../views/accueil_etudiant.php';
?>
