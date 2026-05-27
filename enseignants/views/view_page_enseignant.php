<?php
session_start();

if (!isset($_SESSION['type_utilisateurs']) || $_SESSION['type_utilisateurs'] !== 'enseignant') {
    header("Location: ../index.php");
    exit;
}

$nom = $_SESSION['nom'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil Enseignant</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f2f2f2;
        }
        nav {
            background-color: #333;
            color: #fff;
            overflow: hidden;
        }
        nav ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
            overflow: hidden;
            display: flex;
            justify-content: space-between;
        }
        nav ul li {
            padding: 15px 20px;
        }
        nav ul li a {
            color: #fff;
            text-decoration: none;
        }
        nav ul li a:hover {
            background-color: #555;
        }
        .content {
            padding: 20px;
        }
        .card {
            background-color: #fff;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
    </style>
</head>
<body>

<nav>
    <ul>
        <li><a href="enseignant.php">Accueil</a></li>
        <li><a href="mon_profil.php">Mon profil</a></li>
        <li><a href="mes_classes.php">Mes classes</a></li>
        <li><a href="mes_cours.php">Mes cours</a></li>
        <li><a href="parametres.php">Paramètres</a></li>
        <li><a href="../../accueil/controllers/controller_deconnection.php">Déconnexion</a></li>
    </ul>
</nav>
<hr>
<nav>
    <ul>
        </br></br><li><a href="../controllers/controller_membre.php">Afficher les membres</a></li>
        </br></br><li><a href="../controllers/controller_ajouter_membre.php">Ajouter un membres</a></li>
        </br></br><li><a href="../controllers/controller_afficher_cours.php">Afficher Cours</a></li>
        </br></br><li><a href="../controllers/controller_publier_cours.php">Publier Cours</a></li>
        </br></br><li><a href="../controllers/controller_supprimer_cours.php">Supprimer Cours</a></li>
        </br></br><li><a href="../controllers/controller_modifier1_cours.php">Modifier Cours</a></li>
    </ul>
</nav>

<div class="content">
    <h1>Bienvenue, <?php echo htmlspecialchars($nom); ?></h1>

    <div class="card">
        <h2>Mes classes</h2>
        <p>Gérez vos classes et voyez les étudiants inscrits.</p>
        <a href="mes_classes.php">Voir mes classes</a>
    </div>
    <div class="card">
        <h2>Mes cours</h2>
        <p>Créez et gérez vos cours.</p>
        <a href="mes_cours.php">Voir mes cours</a>
    </div>
    <div class="card">
        <h2>Paramètres du compte</h2>
        <p>Modifiez les paramètres de votre compte.</p>
        <a href="parametres.php">Accéder aux paramètres</a>
    </div>
</div>

</body>
</html>
