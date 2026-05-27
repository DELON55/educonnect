<?php

require_once "../models/model_modifier1_cours.php";

$message = "";
$coursInfos = null;

if (isset($_POST['envoyer'])) {
    if (!empty($_POST['titre'])) {
        $titre = htmlspecialchars($_POST['titre']);
        
        // Vérifier si le titre existe dans la base de données
        $cours = verifierCours($titre);
        
        if ($cours) {
            $titre = $cours['titre'];
            $description_cours = $cours['description_cours'];
            
            // Inclure la vue de modification du cours avec les informations récupérées
            include "../views/view_modifier_cours.php";
            exit;
        } else {
            $message = "Aucun cours trouvé avec ce titre.";
        }
    } else {
        $message = "Veuillez compléter le champ titre.";
    }
} else {
    $message = "Bouton pas appuyé.";
}

?>