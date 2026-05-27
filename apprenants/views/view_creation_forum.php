<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/forum_creation.css">
    <title>Créer un forum</title>
</head>
<body>
    <div class="header">
        <h1>Créer un forum</h1>
    </div>
    <div class="navbar">
    <a href="../controllers/controller_page_etudiant.php">Accueil</a>
        <a href="../controllers/afficher_les_revision.php">Révision</a>
        <a href="#">Évaluation</a>
        <a href="../controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/profile/controller_accueil_profile.php">profil</a>
        </div>
    <form action="forum_controller.php?action=create" method="POST">
        <label for="title">Titre:</label>
        <input type="text" id="title" name="title" required>
        <label for="description">Description:</label>
        <textarea id="description" name="description" required></textarea>
        <button type="submit">Créer</button>
    </form>
</body>
</html>
