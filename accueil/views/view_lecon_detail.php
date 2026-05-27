<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($lecon['titre']); ?></title>
    <link rel="stylesheet" href="../views/css/lecon_detail.css">
</head>
<body>
    <header>
        <?php include("header.php"); ?>
    </header>
    <main>
        <section class="lecon-detail">
            <h1><?= htmlspecialchars($lecon['titre']); ?></h1>
            
            <?php if (!empty($lecon['url_pdf'])): ?>
                <!-- Afficher le lien vers le PDF -->
                <a href="<?= htmlspecialchars($lecon['url_pdf']); ?>" target="_blank">Voir le PDF de la leçon</a>
            <?php else: ?>
                <!-- Afficher un message si aucun PDF n'est disponible -->
                <p>Aucun fichier PDF associé à cette leçon.</p>
            <?php endif; ?>
            
            <p><?= nl2br(htmlspecialchars($lecon['description_lecon'])); ?></p>
        </section>
        <a href="javascript:history.back()" class="btn-retour">Retour</a>
    </main>
    <footer>
        <?php include("footer.php"); ?>
    </footer>
</body>
</html>
