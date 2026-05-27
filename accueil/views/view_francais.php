<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours de Français</title>
    <link rel="stylesheet" href="../views/css/cours.css">
    <link rel="stylesheet" href="../views/css/page_cours.css">
</head>
<body>
    <header>
        <?php include ("header.php"); ?>
        <h1>Cours de Français</h1>
    </header>
    <main>
        <section class="course-list">
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 1: Introduction au Français</a></h2>
                <p>Les bases de la langue française et son importance culturelle.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 2: Grammaire Française</a></h2>
                <p>Étude des règles grammaticales spécifiques au français.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 3: Vocabulaire Français</a></h2>
                <p>Enrichissement du vocabulaire et techniques de mémorisation.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 4: Prononciation Française</a></h2>
                <p>Amélioration de la prononciation des mots et des phrases en français.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 5: Compréhension Écrite</a></h2>
                <p>Développement des compétences de lecture et de compréhension des textes français.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 6: Compréhension Orale</a></h2>
                <p>Amélioration des compétences d'écoute et de compréhension des dialogues en français.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 7: Expression Écrite</a></h2>
                <p>Techniques de rédaction et de composition en français.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Cours 8: Expression Orale</a></h2>
                <p>Développement des compétences orales et de la prise de parole en public en français.</p>
            </div>
        </section>
    </main>
    <footer>
        <?php include('footer.php'); ?>
    </footer>
</body>
</html>
