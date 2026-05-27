<?php

require_once "../models/model_modifier_cours.php";

$message = "";
$titre = "";
$coursInfos = null;

if (isset($_GET['titre']) && !empty($_GET['titre'])) {
    $titre = htmlspecialchars($_GET['titre']);

    // Récupérer les informations du cours
    $coursInfos = recupererCoursParTitre($titre);

    if ($coursInfos) {
        $titre = $coursInfos['titre'];
        $description_cours = $coursInfos['description_cours'];
    } else {
        $message = "Aucun cours trouvé";
    }
} else {
    $message = "Aucun titre fourni";
}

include "../views/view_modifier_cours.php";

?>