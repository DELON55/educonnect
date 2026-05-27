<?php
include 'bdd.php';

if (isset($_GET['quiz_id']) && isset($_GET['nombre_questions'])) {
    $quiz_id = $_GET['quiz_id'];
    $nombre_questions = $_GET['nombre_questions'];
} else {
    echo "Paramètres manquants.";
    exit();
}
?>
