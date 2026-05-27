<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cours de PHP</title>
    <link rel="stylesheet" href="../views/css/cours.css">
    <link rel="stylesheet" href="../views/css/page_cours.css">
</head>
<body>
    <header>
        <?php include ("header.php");?>
        <h1>Cours de PHP</h1>
    </header>
    <main>
        <section class="course-list">
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Introduction à PHP</a></h2>
                <p>Les bases de PHP, y compris la syntaxe et les variables.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Structures de contrôle</a></h2>
                <p>Utilisation des conditions, boucles et autres structures de contrôle en PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Fonctions PHP</a></h2>
                <p>Définition et utilisation des fonctions en PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Formulaires et gestion des données</a></h2>
                <p>Manipulation des formulaires HTML et gestion des données utilisateur avec PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Manipulation des fichiers</a></h2>
                <p>Lecture et écriture de fichiers avec PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Sessions et cookies</a></h2>
                <p>Gestion des sessions et des cookies pour suivre les utilisateurs.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Interagir avec MySQL</a></h2>
                <p>Connexion et manipulation d'une base de données MySQL avec PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">PDO et MySQLi</a></h2>
                <p>Utilisation de PDO et MySQLi pour une interaction sécurisée avec les bases de données.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Programmation orientée objet</a></h2>
                <p>Principes de la programmation orientée objet en PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Sécurité en PHP</a></h2>
                <p>Meilleures pratiques pour sécuriser les applications PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Services web et APIs</a></h2>
                <p>Création et consommation de services web et APIs avec PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Génération dynamique de contenu</a></h2>
                <p>Utilisation de PHP pour générer dynamiquement du contenu HTML.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Travail avec JSON et XML</a></h2>
                <p>Manipulation de données JSON et XML avec PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Bibliothèques et frameworks PHP</a></h2>
                <p>Introduction aux bibliothèques et frameworks populaires pour PHP.</p>
            </div>
            <div class="course">
                <h2><a href="../controllers/controller_afficher_connexion.php">Déploiement d'applications PHP</a></h2>
                <p>Meilleures pratiques pour déployer des applications PHP sur un serveur.</p>
            </div>
        </section>
    </main>
    <footer>
        <?php include('footer.php'); ?>
    </footer>
</body>
</html>
