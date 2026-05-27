<?php
        include '../models/ajouter_questions.php'; ?>


<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <title>Ajouter des Questions</title>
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

    <h1>Ajouter des Questions au Quiz</h1>
    <form action="../models/sauver_questions.php" method="post">
        <input type="hidden" name="quiz_id" value="<?php echo htmlspecialchars($quiz_id); ?>">
        <?php for ($i = 1; $i <= $nombre_questions; $i++): ?>
            <fieldset>
                <legend>Question <?php echo $i; ?></legend>
                <label for="question_<?php echo $i; ?>">Question :</label>
                <textarea id="question_<?php echo $i; ?>" name="questions[<?php echo $i; ?>][question]" required></textarea><br><br>
                <?php for ($j = 1; $j <= 5; $j++): ?>
                    <label for="answer_<?php echo $i; ?>_<?php echo $j; ?>">Réponse <?php echo $j; ?> :</label>
                    <input type="text" id="answer_<?php echo $i; ?>_<?php echo $j; ?>" name="questions[<?php echo $i; ?>][answers][<?php echo $j; ?>][answer]" required>
                    <label><input type="radio" name="questions[<?php echo $i; ?>][correct]" value="<?php echo $j; ?>" required> Correct</label><br><br>
                <?php endfor; ?>
            </fieldset>
        <?php endfor; ?>
        <input type="submit" value="Enregistrer les Questions">
    </form>
</body>
</html>
