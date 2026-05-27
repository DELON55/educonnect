<?php

require_once "../models/model_publier_cours.php";

$message = "";

if (isset($_POST['envoi'])) {
    if (!empty($_POST['titre']) && !empty($_POST['description_cours'])) {
        $titre = htmlspecialchars($_POST['titre']);
        $description_cours = nl2br(htmlspecialchars($_POST['description_cours']));

        insererCours($titre, $description_cours);

        $message = "Le cours a bien été ajouté";
        header('Location: ../controllers/controller_publier_cours.php');
        exit();
    } else {
        $message = "Veuillez compléter tous les champs...";
    }
}

include "../views/view_publier_cours.php";

?>