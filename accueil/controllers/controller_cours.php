<?php

if (isset($_GET['course'])) {
    $course = $_GET['course'];

    switch ($course) {
        case 'php':
            include '../views/view_php.php';
            break;
        case 'mathematique':
            include '../views/view_mathematique.php';
            break;
        case 'histoire':
            include '../views/view_histoire.php';
            break;
        case 'francais':
            include '../views/view_francais.php';
            break;
        case 'chimie':
            include '../views/view_chimie.php';
            break;
        default:
            echo "Cours non trouvé.";
    }
} else {
    echo "Aucun cours sélectionné.";
}

?>
