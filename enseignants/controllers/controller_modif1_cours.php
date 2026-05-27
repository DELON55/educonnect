<?php
require_once "../models/model_modifier_cours.php";
require_once "../models/model_publier_cours.php";

$message = "";
$titre = "";

if (isset($_POST['valider'])) {
    if (!empty($_POST['titre']) && !empty($_POST['description_cours'])) {
        //$newTitre = htmlspecialchars($_POST['titre']);
        //$newDescription = htmlspecialchars($_POST['description_cours']);
        $titre = htmlspecialchars($_POST['titre']);
        $description_cours = nl2br(htmlspecialchars($_POST['description_cours']));

        // Mettre à jour le cours dans la base de données
        if (insererCours($titre, $description_cours)) {
            
            $message = "Le cours a été mis à jour avec succès.";
            exit;
        } else {
            $message = "Une erreur s'est produite lors de la mise à jour du cours.";
        }
    } else {
        $message = "Veuillez compléter tous les champs.";
    }
}
?>