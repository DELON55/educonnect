<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/accueil_cours.css">
    <title>EduConnect - Leçons</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .header {
            color: white;
            padding: 1rem 0;
            text-align: center;
        }
        .container {
            max-width: 600px;
            margin: 20px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .container h1 {
            color: #333;
            text-align: center;
            margin-top: 20px;
        }
        form {
            margin-top: 20px;
        }
        label {
            display: block;
            margin-top: 10px;
        }
        input[type="text"], input[type="date"], input[type="file"], select, textarea {
            width: calc(100% - 20px);
            padding: 10px;
            margin-top: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 20px;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
<div class="header">
</div>
<div class="container">
    <h1>Soumettre une Note</h1>
    <div class="container">
        <?php
        // Vérification et récupération de l'ID depuis l'URL
        if (isset($_GET['id'])) {
            $id = htmlspecialchars($_GET['id']);
        } else {
            // Redirection ou gestion d'erreur si l'ID n'est pas présent
            exit('ID non spécifié.');
        }
        ?>
        <form action="../controllers/controller_notations.php" method="post" enctype="multipart/form-data">
            <label for="sujet">Sujet de l'évaluation (PDF) :</label>
            <input type="hidden" name="id_rendus" id="id_rendus" value="<?php echo $id; ?>">
            <input type="number" id="note" name="note" accept="application/pdf" required>
            <input type="submit" value="Soumettre la note">
        </form>
    </div>
</div>
</body>
</html>