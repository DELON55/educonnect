<?php
session_start();
require_once '../models/model_lecons.php';

// Vérification de la session utilisateur
if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

// Récupération des leçons
$lecons = getLecons();

// Inclure la vue pour afficher les leçons
include '../views/lecons.php';
