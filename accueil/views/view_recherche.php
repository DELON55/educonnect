<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Recherche LMS</title>
    <link rel="stylesheet" href="../views/css/barre.css">
</head>
<body>
    <?php include('header.php'); ?>

    <main>
        <section>
            <h2>Résultats de la recherche :</h2>
            <?php if (!empty($searchResults)): ?>
                <?php foreach ($searchResults as $result): ?>
                    <div>
                        <h3><?= htmlspecialchars($result['titre']) ?></h3>
                        <p><?= htmlspecialchars($result['description_cours']) ?></p>
                       <!-- <p><img src="<?= htmlspecialchars($result['image']) ?>" alt="Image du cours"></p>-->
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun résultat trouvé.</p>
            <?php endif; ?>
        </section>
    </main>

    <?php include('footer.php'); ?>
</body>
</html>