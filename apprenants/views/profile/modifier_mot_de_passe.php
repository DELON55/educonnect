<?php
session_start();

if (!isset($_SESSION['type_utilisateurs']) || $_SESSION['type_utilisateurs'] !== 'apprenant') {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mot_de_passe_actuel = $_POST['mot_de_passe_actuel'];
    $nouveau_mot_de_passe = $_POST['nouveau_mot_de_passe'];
    $confirmation_mot_de_passe = $_POST['confirmation_mot_de_passe'];

    // Vérifiez si les mots de passe correspondent
    if ($nouveau_mot_de_passe !== $confirmation_mot_de_passe) {
        echo "Les mots de passe ne correspondent pas.";
    } else {
        // Mettez à jour le mot de passe utilisateur dans la base de données
        require_once '../models/model_utilisateurs.php';
        $utilisateur_id = $_SESSION['utilisateur_id'];
        $resultat = mettreAJourMotDePasse($utilisateur_id, $mot_de_passe_actuel, $nouveau_mot_de_passe);

        if ($resultat) {
            echo "Mot de passe mis à jour avec succès.";
        } else {
            echo "Erreur lors de la mise à jour du mot de passe.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/profile.css">
    <title>EduConnect - Modifier Mot de Passe</title>
</head>
<body>
    <div class="header">
        <h1>EduConnect</h1>
    </div>
    <div class="navbar">
        <a href="../controllers/controller_page_etudiant.php">Accueil</a>
        <a href="../controllers/afficher_les_revision.php">Révision</a>
        <a href="#">Évaluation</a>
        <a href="../controllers/controller_afficher_page_lecons.php">Leçons</a>
        <a href="../controllers/forum_controller.php">Forums</a>
        <a href="../controllers/profile/controller_accueil_profile.php">Profil</a>
        <a href="../controllers/cours_suivis.php">Mes cours suivis</a>
    </div>

    <div class="profile-container">
        <h2 class="section-title">Modifier Mot de Passe</h2>
        <form method="POST">
            <label for="mot_de_passe_actuel">Mot de Passe Actuel :</label>
            <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" required>
            
            <label for="nouveau_mot_de_passe">Nouveau Mot de Passe :</label>
            <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" required>
            
            <label for="confirmation_mot_de_passe">Confirmer Nouveau Mot de Passe :</label>
            <input type="password" id="confirmation_mot_de_passe" name="confirmation_mot_de_passe" required>
            
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </div>
</body>
</html>
