<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours de Chimie</title>
    <link rel="stylesheet" href="../views/css/cours.css">
    <link rel="stylesheet" href="../views/css/page_cours.css">
</head>
<body>
    <header>
        <?php include ("header.php"); ?>
        <h1>Cours de Chimie</h1>
    </header>
    <main>
        <section class="course-list">
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Introduction à la Chimie</a></h2>
                <p>Les bases de la chimie, y compris les éléments, les atomes, et les réactions chimiques.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Chimie Organique</a></h2>
                <p>Étude des composés organiques et des réactions chimiques qui les impliquent.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Chimie Inorganique</a></h2>
                <p>Exploration des composés inorganiques, y compris les métaux et les minéraux.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Chimie Physique</a></h2>
                <p>Comprendre les principes physiques sous-jacents aux réactions chimiques.</p>
            </div>
        </section>
    </main>
    <footer>
        <?php include('footer.php');?>
    </footer>
</body>
</html>
