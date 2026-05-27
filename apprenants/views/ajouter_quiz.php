<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <title>Créer un Quiz</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            max-width: 500px;
            margin: auto;
        }
        label, input, textarea, select {
            margin-bottom: 10px;
        }
        button {
            align-self: flex-start;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>Créer un Quiz</h1>
    <form action="creer_quiz.php" method="POST">
        <label for="titre">Titre du Quiz:</label>
        <input type="text" id="titre" name="titre" required>
        
        <label for="description">Description du Quiz:</label>
        <textarea id="description" name="description" required></textarea>
        
        <label for="nombre_questions">Nombre de Questions:</label>
        <input type="number" id="nombre_questions" name="nombre_questions" min="1" required>
        
        <label for="difficulte">Niveau de Difficulté:</label>
        <select id="difficulte" name="difficulte" required>
            <option value="1">Facile</option>
            <option value="2">Moyen</option>
            <option value="3">Difficile</option>
        </select>
        
        <label for="duree">Durée en Minutes:</label>
        <input type="number" id="duree" name="duree" min="1" required>
        
        <button type="submit">Créer le Quiz</button>
    </form>
</body>
</html>


