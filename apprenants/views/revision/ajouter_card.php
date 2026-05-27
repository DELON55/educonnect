<?php
            include 'C:\xampp\htdocs\educonnect\apprenants\controllers\controller_ajout.php';
        ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajouter une Flash Card</title>
    <link rel="stylesheet" href="../../accueil/views/css/ajout.css">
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
        <a href="../views/profile/test_joakim.php">profil</a>
    </div>
    <div class="form-container">
        <h2>Ajouter une Flash Card</h2>
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
            <div class="form-group">
                <label for="question">Question:</label><br>
                <textarea id="question" name="question" rows="4" required><?php echo $question; ?></textarea>
                <span class="error"><?php echo $question_err; ?></span>
            </div>
            <div class="form-group">
                <label for="answer">Réponse:</label><br>
                <input type="text" id="answer" name="answer" value="<?php echo $answer; ?>" required>
                <span class="error"><?php echo $answer_err; ?></span>
            </div>
            <div class="form-group">
                <input type="submit" value="Ajouter Flash Card">
            </div>
        </form>
    </div>
    
</body>
</html>
