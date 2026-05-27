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
    <link rel="stylesheet" href="../../accueil/views/css/accueil_cours.css">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/connexion.css">
    <link rel="stylesheet" href="../../accueil/views/css/footer_header.css">
    <title>Accueil Enseignant</title>
</head>
<body>
    <div class="header">
        <h1>Accueil Enseignant</h1>
    </div>
    <div class="navbar">
            <a href="../controllers/controller_ajouter_membre.php">Ajouter un membres</a>
            <a href="../controllers/controller_publier_cours.php">Publier Cours</a>
            <a href="../controllers/controller_supprimer_cours.php">Supprimer Cours</a>
            <a href="../controllers/controller_modifier1_cours.php">Modifier Cours</a>
            <a href="../controllers/controller_evaluation.php">Créer une évaluation</a>
            <a href="../controllers/controller_rendu.php">Noter les rendus</a>
            <a href="../../accueil/controllers/controller_deconnection.php">Déconnexion</a>
            
    </div>
<div class="content">
    <h2>Bienvenue, <?php echo htmlspecialchars($nom); ?></h2>

    <div class="card">
        <h2>Mes Apprenants</h2>
        <p>Voyez vos Apprenants inscrits.</p>
        <a href="../controllers/controller_membre.php">Voir mes Apprenants</a>
    </div>
    <div class="card">
        <h2>Mes cours</h2>
        <p>Visualisez tous vos cours crée.</p>
        <a href="../controllers/controller_afficher_cours.php">Voir mes cours</a>
    </div>
    <div class="card">
        <h2>Mon profil</h2>
        <p>Voir les informations de votre compte.</p>
        <a href="../controllers/controller_profil.php">Accéder</a>
    </div>
</div>
    <footer>
        <?php include '../../accueil/views/footer.php'; ?>
    </footer>

</body>
</html>
