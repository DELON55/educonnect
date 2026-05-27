<?php
session_start();

if (!isset($_SESSION['type_utilisateurs']) || $_SESSION['type_utilisateurs'] !== 'apprenant') {
    header("Location: ../index.php");
    exit;
}

$nom = $_SESSION['nom'];
$email = $_SESSION['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nouveau_nom = $_POST['nom'];
    $nouvel_email = $_POST['email'];
    
    // Mettez à jour les informations utilisateur dans la base de données
    // Assurez-vous d'inclure le fichier de modèle contenant la fonction de mise à jour
    require_once '../models/model_utilisateurs.php';
    $resultat = mettreAJourUtilisateur($utilisateur_id, $nouveau_nom, $nouvel_email);
    
    if ($resultat) {
        // Mettez à jour les informations de session
        $_SESSION['nom'] = $nouveau_nom;
        $_SESSION['email'] = $nouvel_email;
        header("Location: controller_accueil_profile.php");
        exit;
    } else {
        echo "Erreur lors de la mise à jour des informations.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/profile.css">
    <title>EduConnect - Modifier Profil</title>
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
        <h2 class="section-title">Modifier Profil</h2>
        <form method="POST">
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($nom); ?>" required>
            
            <label for="email">Email :</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            
            <button type="submit">Enregistrer les modifications</button>
        </form>
    </div>
</body>
</html>
