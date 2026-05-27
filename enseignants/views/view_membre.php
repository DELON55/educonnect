<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afficher les membres</title>
    <link rel="stylesheet" href="../../accueil/views/css/membre.css">
</head>
<body>
    <header>
        <h1>Liste des Apprenants</h1>
    </header>
    <main>
        <?php if (!empty($apprenants)) : ?>
            <div class="member-list">
                <?php foreach ($apprenants as $apprenant) : ?>
                    <div class="member">
                        <p>ID: <?php echo htmlspecialchars($apprenant['id']); ?></p>
                        <p>Nom: <?php echo htmlspecialchars($apprenant['nom']); ?></p>
                        <p>Prénom: <?php echo htmlspecialchars($apprenant['prenom']); ?></p>
                        <p>Email: <?php echo htmlspecialchars($apprenant['email']); ?></p>
                        <div class="ban-link">
                        <a href="controller_bannir.php?id=<?= $apprenant['id']; ?>">Bannir</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p>Aucun utilisateur trouvé.</p>
        <?php endif; ?>
    </main>
</body>
</html>
