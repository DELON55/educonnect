<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <title>Liste des Quiz</title>
</head>
<body>

    <div class="header">
        <h1>Révisions sur EduConnect</h1>
        </div>
        <div class="navbar">
        <a href="../controllers/controller_page_etudiant.php">Accueil</a>
        <a href="#">Révision</a>
        <a href="/educonnect/apprenants/views/evaluation.php">Évaluation</a>
        <a href="http://localhost/educonnect/apprenants/controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/cours_suivis.php">cours suivis</a>
        <a href="../controllers/profile/controller_accueil_profile.php">profil</a>
    </div>

    <h1>Liste des Quiz</h1>
    <table border="1">
        <tr>
            <th>Titre</th>
            <th>Description</th>
            <th>Niveau de difficulté</th>
            <th>Durée (minutes)</th>
            <th>Actions</th>
        </tr>

        <?php
        include '../models/liste_quiz.php'; ?>

</table>
</body>
</html>