<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours de Mathématiques</title>
    <link rel="stylesheet" href="../views/css/cours.css">
    <link rel="stylesheet" href="../views/css/page_cours.css">
</head>
<body>
    <header>
        <?php include ("header.php"); ?>
        <h1>Cours de Mathématiques</h1>
    </header>
    <main>
        <section class="course-list">
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 1: Les Fondamentaux</a></h2>
                <p>Introduction aux concepts de base en mathématiques.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 2: Algèbre</a></h2>
                <p>Étude des expressions algébriques et des équations.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 3: Géométrie</a></h2>
                <p>Exploration des formes, des angles et des théorèmes géométriques.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 4: Trigonométrie</a></h2>
                <p>Analyse des fonctions trigonométriques et leurs applications.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 5: Calcul</a></h2>
                <p>Introduction au calcul différentiel et intégral.</p>
            </div>
        </section>
    </main>
    <footer>
        <?php include('footer.php');?>
    </footer>
</body>
</html>
