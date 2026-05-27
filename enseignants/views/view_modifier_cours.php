<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un cours</title>
    <link rel="stylesheet" href="../../accueil/views/css/form.css">
</head>
<body>
    <h1>Modifier un cours</h1>
    <form method="POST" action="../controllers/controller_modif1_cours.php">
        
        Titre du cours: <input type="text" name="titre" id="titre" value="<?= htmlspecialchars($titre); ?>" required><br><br>

        Description du cours: <textarea name="description_cours" id="description_cours" required><?= htmlspecialchars($description_cours); ?></textarea><br><br>

        <input type="submit" name="valider" value="Valider">
    </form>
</body>
</html>

