<?php
session_start();
require_once '../models/model_flashcards.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

// Récupérer les flashcards
$flashcards = getFlashcards();

// Inclure la vue pour afficher les flashcards
include '../views/revision/view_flashcards.php';
?>
