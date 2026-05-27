<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supprimer un cours</title>
    <link rel="stylesheet" href="../../accueil/views/css/form.css">
</head>
<body>
    <h1>Supprimer un cours</h1>
    <form method="POST" action="">
        <input type="text" name="titre" placeholder="Titre du cours">
        <br><br>
        <input type="submit" name="envoi" value="Supprimer">
        
    </form>

    <?php if (isset($message)) : ?>
        <p><?php echo $message; ?></p>
    <?php endif; ?>
</body>
</html>
