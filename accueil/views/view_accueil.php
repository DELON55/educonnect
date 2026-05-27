<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Educonnect</title>
    <link rel="stylesheet" href="../views/css/accueil.css">
    <link rel="stylesheet" href="../views/css/Avis.css">
    <link rel="stylesheet" href="../views/css/barre.css">
</head>
<body>
    <header>
        <nav>
            <?php include("header.php"); ?>
            <div class="menu-toggle">
                <div class="bar"></div>
                <div class="bar"></div>
                <div class="bar"></div>
            </div>
            <ul class="nav-links">
                <li class="dropdown">
                    <a href="#">Cours</a>
                    <ul class="dropdown-menu">
                        <li><a href="../controllers/controller_cours.php?course=mathematique">Mathématiques</a></li>
                        <li><a href="../controllers/controller_cours.php?course=chimie">Chimie</a></li>
                        <li><a href="../controllers/controller_cours.php?course=php">PHP</a></li>
                        <li><a href="../controllers/controller_cours.php?course=histoire">Histoire</a></li>
                        <li><a href="../controllers/controller_cours.php?course=francais">Français</a></li>
                    </ul>
                </li>
                <li><a href="#">À propos</a></li>
                <li><a href="../controllers/controller_afficher_connexion.php">Connexion</a></li>
            </ul>
        </nav>

        <!-- Barre de recherche -->
        <form action="../controllers/controller_afficher_accueil.php" method="GET">
            <input type="text" name="query" placeholder="Rechercher des cours, des documents..." required>
            <button type="submit">Rechercher</button>
        </form>

        <!-- Affichage des résultats de recherche -->
        <?php if (!empty($searchResults)): ?>
            <div class="section">
                <h2>Résultats de la recherche pour "<?php echo htmlspecialchars($_GET['query']); ?>" :</h2>
                <div class="lecon-container">
                    <?php foreach ($searchResults as $result): ?>
                        <div class="lecon">
                            <h3><?php echo htmlspecialchars($result['titre']); ?></h3>
                            <p><?php echo htmlspecialchars($result['description_cours']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <main>
        <section class="hero">
            <h1>Bienvenue sur Educonnect</h1>
            <p>Votre plateforme d'apprentissage en ligne.</p>
            <a href="../controllers/controller_afficher_connexion.php" class="btn">Commencez maintenant</a>
        </section>

        <!-- Section "Cours Populaires" -->
        <div class="section">
        <h1> <div class="section-titre">Leçons Populaires</div> </h1>
            <div class="lecon-container">
                <?php foreach ($lecons as $lecon): ?>
                    <div class="lecon">
                        <a href="../controllers/controller_lecon_detail.php?id=<?= $lecon['id']; ?>">
                            <h2 class="lecon-titre"><?= htmlspecialchars($lecon['titre']) ?></h2>
                            <p><?= htmlspecialchars($lecon['description_lecon']) ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Section "Avis des Utilisateurs" -->
        <div class="section">
           <h1> <div class="section-titre">Avis des Utilisateurs</div></h1>
            <div class="commentaire-container">
                <?php foreach ($commentaires as $commentaire): ?>
                    <div class="commentaire">
                        <h3 class="commentaire-nom"><?= $commentaire['nom'] ?></h3>
                        <p class="commentaire-text"><?= $commentaire['contenu'] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>

    <footer>
        <?php include("footer.php"); ?>
    </footer>
</body>
</html>
