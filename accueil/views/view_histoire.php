<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours d'Histoire</title>
    <link rel="stylesheet" href="../views/css/cours.css">
    <link rel="stylesheet" href="../views/css/page_cours.css">
</head>
<body>
    <header>
        <?php include ("header.php"); ?>
        <h1>Cours d'Histoire</h1>
    </header>
    <main>
        <section class="course-list">
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 1: Préhistoire</a></h2>
                <p>Introduction aux premières sociétés humaines et leurs évolutions.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 2: Antiquité</a></h2>
                <p>Étude des civilisations antiques, notamment la Grèce et Rome.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 3: Moyen Âge</a></h2>
                <p>Exploration des dynasties médiévales et des structures féodales.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 4: Renaissance</a></h2>
                <p>Analyse de la période de la Renaissance et ses impacts culturels.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 5: Époque Moderne</a></h2>
                <p>Étude des grandes révolutions et des changements sociaux de l'époque moderne.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 6: Époque Contemporaine</a></h2>
                <p>Analyse des événements majeurs du XIXe et XXe siècle.</p>
            </div>
        </section>
    </main>
    <footer>
        <?php include('footer.php'); ?>
    </footer>
</body>
</html>
