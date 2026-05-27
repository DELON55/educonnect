<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est un enseignant
if (isset($_SESSION["type_utilisateurs"]) && $_SESSION["type_utilisateurs"] === "enseignants") {
    // Si l'utilisateur est un enseignant, vous pouvez ajouter du contenu spécifique ici
} else {
    echo '<div class="navbar">';
    echo '<a href="../controllers/controller_page_etudiant.php"' . ($active === 'accueil' ? ' class="active"' : '') . '>Accueil</a>';
    echo '<a href="../controllers/afficher_les_revision.php"' . ($active === 'revision' ? ' class="active"' : '') . '>Révision</a>';
    echo '<a href="../controllers/controller_evaluation.php"' . ($active === 'evaluation' ? ' class="active"' : '') . '>Évaluation</a>';
    echo '<a href="../controllers/controller_afficher_page_lecons.php"' . ($active === 'lecons' ? ' class="active"' : '') . '>Leçons</a>';
    echo '<a href="../controllers/forum_controller.php"' . ($active === 'forums' ? ' class="active"' : '') . '>Forums</a>';
    echo '<a href="../controllers/cours_suivis.php"' . ($active === 'cours_suivis' ? ' class="active"' : '') . '>Cours suivis</a>';
    echo '<a href="../controllers/profile/controller_accueil_profile.php"' . ($active === 'profil' ? ' class="active"' : '') . '>Profil</a>';
    echo '</div>';
}
?>
