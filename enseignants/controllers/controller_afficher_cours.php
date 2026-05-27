<?php
require_once "../models/model_afficher_cours.php";

// Afficher les utilisateurs
$cours = afficherCours($db);

include "../views/view_afficher_cours.php";

?>