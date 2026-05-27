<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil enseignant</title>
    <link rel="stylesheet" href="../../accueil/views/css/membre.css">
</head>
<body>
    <header>
        <h1>Mon profil</h1>
    </header>
    <main>
        <?php if (!empty($recupEnseignant)) : ?>
            <div class="member-list">
                <div class="member">
                    <p>ID : <?php echo htmlspecialchars($recupEnseignant['id']); ?></p>
                    <p>Nom : <?php echo htmlspecialchars($recupEnseignant['nom']); ?></p>
                    <p>Prénom : <?php echo htmlspecialchars($recupEnseignant['prenom']); ?></p>
                    <p>Email : <?php echo htmlspecialchars($recupEnseignant['email']); ?></p>
                    <p>Statut : <?php echo htmlspecialchars($recupEnseignant['type_utilisateurs']); ?></p>
                </div>
            </div>
        <?php else : ?>
            <p>Aucune information trouvée pour cet enseignant.</p>
        <?php endif; ?>
    </main>
</body>
</html>
