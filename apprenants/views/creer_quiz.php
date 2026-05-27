<?php
        include 'C:\xampp\htdocs\educonnect\apprenants\models\creer_quiz.php'; 
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <title>Créer un Quiz</title>
</head>
<body>

    <div class="header">
        <h1>Révisions sur EduConnect</h1>
        </div>
        <div class="navbar">
        <a href="../controllers/controller_page_etudiant.php">Accueil</a>
        <a href="#">Révision</a>
        <a href="/educonnect/apprenants/views/evaluation.php">Évaluation</a>
        <a href="http://localhost/educonnect/apprenants/controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/cours_suivis.php">cours suivis</a>
        <a href="../controllers/profile/controller_accueil_profile.php">profil</a>
    </div>

    <h1>Créer un Quiz</h1>
    <form action="creer_quiz.php" method="post">
        <label for="titre">Titre du Quiz :</label>
        <input type="text" id="titre" name="titre" required><br><br>
        
        <label for="description">Description :</label><br>
        <textarea id="description" name="description" rows="4" cols="50"></textarea><br><br>
        
        <label for="difficulte">Difficulté :</label>
        <select id="difficulte" name="difficulte">
            <option value="1">Facile</option>
            <option value="2">Moyen</option>
            <option value="3">Difficile</option>
        </select><br><br>
        
        <label for="duree">Durée en minutes :</label>
        <input type="number" id="duree" name="duree" min="1" required><br><br>
        
        <label for="nombre_questions">Nombre de questions :</label>
        <input type="number" id="nombre_questions" name="nombre_questions" min="1" required><br><br>
        
        <input type="submit" value="Créer le Quiz">
    </form>
</body>
</html>
