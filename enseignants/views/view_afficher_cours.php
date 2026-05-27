<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Afficher les cours</title>
    <link rel="stylesheet" href="../../accueil/views/css/page_cours.css">
</head>
<body>
    <header>
        <h1>Liste des Cours</h1>
    </header>

    <main>
        <section class="course-list">
            <?php if (!empty($cours)) : ?>
                <?php foreach ($cours as $cour) : ?>
                    <div class="course">
                        <h2><?php echo htmlspecialchars($cour['titre']); ?></h2>
                        <p><?php echo htmlspecialchars($cour['description_cours']); ?></p>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
