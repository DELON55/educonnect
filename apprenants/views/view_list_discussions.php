<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/forum_discussion.css">
    <title>Discussions du Forum</title>
</head>
<body>
    <div class="header">
        <h1>Discussions du Forum</h1>
    </div>
    <div class="navbar">
    <a href="../controllers/controller_page_etudiant.php">Accueil</a>
        <a href="../controllers/afficher_les_revision.php">Révision</a>
        <a href="#">Évaluation</a>
        <a href="../controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/profile/controller_accueil_profile.php">profil</a>
    </div>
    <ul>
        <?php foreach ($discussions as $discussion): ?>
            <li>
                <strong><?php echo htmlspecialchars($discussion['utilisateur_nom']); ?>:</strong>
                <?php echo htmlspecialchars($discussion['contenu']); ?>
            </li>
        <?php endforeach; ?>
    </ul>

    <h2>Écrire un nouveau message</h2>
    <form action="discussion_controller.php?action=createDiscussion" method="POST">
        <input type="hidden" name="forum_id" value="<?php echo htmlspecialchars($_GET['id']); ?>">
        <!-- <label for="utilisateur_id">Votre Nom:</label> -->
        <!-- <input type="text" id="utilisateur_id" name="utilisateur_id" required> -->
        <br>
        <label for="content">Message:</label>
        <textarea id="content" name="content" required></textarea>
        <br>
        <input type="submit" value="Envoyer">
    </form>
    <a href="forum_controller.php">Retour aux forums</a>
</body>
</html>
