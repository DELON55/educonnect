<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter un membre</title>
    <link rel="stylesheet" href="../../accueil/views/css/form.css">
</head>
<body>
    <h1>Ajouter un membre</h1></br>
    <form method="POST" action="">
        <label for="nom">Nom du membre:</label>
        <input type="text" name="nom" id="nom" required><br><br>

        <input type="submit" name="ajouter" value="Ajouter">
    </form>

    <?php if (isset($message)) : ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>
