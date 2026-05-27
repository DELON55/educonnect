<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/forum_list.css">
    <title>Liste des forums</title>
</head>
<body>
    <div class="header">
        <h1>Liste des forums</h1>
    </div>
    <div class="navbar">
    <a href="../controllers/controller_page_etudiant.php">Accueil</a>
        <a href="../controllers/afficher_les_revision.php">Révision</a>
        <a href="evaluation.php">Évaluation</a>
        <a href="../controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/profile/controller_accueil_profile.php">profil</a>
    </div>
    <a href="forum_controller.php?action=create">créer un nouveau Forum</a>
    <div class="container">
        <ul>
            <?php while ($row = $forums->fetch(PDO::FETCH_ASSOC)): ?>
                <li>
                    <h2><?php echo htmlspecialchars($row['titre']); ?></h2>

                    <p><?php echo htmlspecialchars($row['description_forum']); ?></p>

                    <a href="discussion_controller.php?action=view&id=<?php echo $row['id']; ?>">Voir Discussions</a>
                </li>
            <?php endwhile; ?>
        </ul>
    </div>
</body>
</html>
