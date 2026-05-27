<?php
session_start();

if (!isset($_SESSION['utilisateur_id'])) {
    echo "Erreur : Utilisateur non connecté.";
    exit();
}

require_once '../models/model_evaluation.php';


if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    $id = $_POST['id'];
    
    if ($action == 'Supprimer') {
        deleteEvaluation($id);
    } elseif ($action == 'Modifier') {
        $evaluation = getEvaluationById($id);
        if ($evaluation) {
            require '../views/view_modifier_evaluation.php';
        } else {
            echo "Évaluation non trouvée.";
        }
        exit();
    }
}
