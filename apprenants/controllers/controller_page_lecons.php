<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/lecons.css">
    <title>EduConnect - Leçons</title>
  
</head>
<body>

<div class="header">
    <h1>Leçons</h1>
</div>
<div class="navbar">
    <a href="../controllers/controller_page_etudiant.php">Accueil</a>
    <a href="../controllers/afficher_les_revision.php">Révision</a>
    <a href="../views/evaluation.php">Évaluation</a>
    <a href="#">Leçons</a>
    <a href="../controllers/forum_controller.php">Forums</a>
    <a href="../controllers/profile/controller_accueil_profile.php">profil</a>
</div>

<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "educonnect";

// Vérification si l'ID du cours est passé en paramètre
if (!isset($_GET['id_cours'])) {
    echo "ID de cours non spécifié.";
    exit;
}

$id_cours = $_GET['id_cours'];

// Affichage des leçons du cours sélectionné
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête SQL pour récupérer les leçons du cours spécifié
    $sql = "SELECT * FROM lecons WHERE fk_cours = :id_cours ORDER BY ordre_dans_le_cours";

    // Préparation de la requête
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':id_cours', $id_cours);

    // Exécution de la requête
    $stmt->execute();

    // Inclusion du fichier CSS
    echo '<link rel="stylesheet" type="text/css" href="styles.css">';

    echo '<div class="container">';

    // Afficher le nom de l'utilisateur connecté
    if (isset($_SESSION['nom'])) {
        echo "<header><h1>Bonjour, " . htmlspecialchars($_SESSION['nom']) . "!</h1></header>";
    }

    // Vérifier s'il y a des résultats
    if ($stmt->rowCount() > 0) {
        // Affichage des données
        echo "<h3>Leçons pour le cours ID: " . htmlspecialchars($id_cours) . "</h3>";
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<div class='lecon'>";
            echo "<h4>" . htmlspecialchars($row['titre']) . "</h4>";
            echo "<p><strong>Description :</strong> " . htmlspecialchars($row['description_lecon']) . "</p>";
            echo "<p><strong>Ordre dans le cours :</strong> " . $row['ordre_dans_le_cours'] . "</p>";
            if (!empty($row['url_pdf'])) {
                echo "<p><a href='" . htmlspecialchars($row['url_pdf']) . "' target='_blank'>Télécharger le PDF</a></p>";
            }
            echo "</div>";
        }
    } else {
        echo "Aucune leçon trouvée pour ce cours.";
    }

    // Lien pour retourner à la liste des cours
    echo "<nav><a href='controller_page_etudiant.php'>Retour aux cours</a></nav>";

    echo '</div>';

    // Fermer la connexion
    $conn = null;

} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
