<?php
require_once "../../accueil/models/model_connexion_bdd.php";
require_once "../models/model_supprimer_cours.php";

if (isset($_POST['envoi'])) {
    if (!empty($_POST['titre'])) {
        $titre = htmlspecialchars($_POST['titre']);
        $message = supprimerCours($titre);
    } else {
        $message = "Veuillez compléter le champ titre.";
    }
}
include "../views/view_supprimer_cours.php";

?>