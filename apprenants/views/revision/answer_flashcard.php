<?php
            include 'C:\xampp\htdocs\educonnect\apprenants\controllers\controller_answer.php';
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Répondre à la Flash Card</title>
    <link rel="stylesheet" href="../../accueil/views/css/reponses.css">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
</head>

<body>
<div class="header">
        <h1>Révisions sur EduConnect</h1>
    </div>
    <div class="navbar">
        <a href="/educonnect/apprenants/controllers/controller_page_etudiant.php">Accueil</a>
        <a href="http://localhost/educonnect/apprenants/controllers/afficher_les_revision.php">Révision</a>
        <a href="/educonnect/apprenants/views/evaluation.php">Évaluation</a>
        <a href="http://localhost/educonnect/apprenants/controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/cours_suivis.php">cours suivis</a>
    </div>
    <div class="flashcard-container">
        <div class="flashcard">
            <h3><?php echo htmlspecialchars($flashcard['question']); ?></h3>
            <form method="POST" action="process_answer.php">
                <input type="hidden" name="flashcard_id" value="<?php echo $id; ?>">
                <label for="answer">Réponse:</label><br>
                <input type="text" id="answer" name="answer" required><br><br>
                <input type="submit" value="Vérifier">
            </form>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
