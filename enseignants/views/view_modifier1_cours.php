<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérifier un cours</title>
    <link rel="stylesheet" href="../../accueil/views/css/form.css">
</head>
<body>
    <h1>Titre du Cours à modifier</h1>
    <form method="POST" action="../controllers/controller_modifier_cours.php">
        <label for="titre">Titre du cours:</label>
        <input type="text" name="titre" id="titre" required><br><br>
        <input type="submit" name="envoyer" value="Envoyer">
    </form>

    <?php if (isset($message)) : ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>
