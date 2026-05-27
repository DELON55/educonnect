<?php
include_once('../../accueil/models/model_connexion_bdd.php');
include_once('../models/model_evaluation.php');

// Appel de la fonction du modèle pour afficher les évaluations
afficher_evaluations($db);
?>
