<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/accueil_cours.css">
    <title>EduConnect - Leçons</title>
  
</head>
<body>

<div class="header">
    <h1>Accueil etudiant</h1>
</div>
<?php
session_start();

$active = "cours_suivis";
include_once "C:/xampp\htdocs/educonnect/accueil/views/apprenant_header.php";
?>

<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "educonnect";

// Vérification si le formulaire a été soumis pour retirer un cours suivi
if (isset($_POST['retirer_cours']) && isset($_POST['id_cours'])) {
    $id_cours = $_POST['id_cours'];

    try {
        // Connexion à la base de données avec PDO
        $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Requête SQL pour supprimer le cours suivi de la table `cours_suivis`
        $sql = "DELETE FROM cours_suivis WHERE id_utilisateur = :id_utilisateur AND id_cours = :id_cours";

        // Préparation de la requête
        $stmt = $conn->prepare($sql);

        // Liaison des paramètres
        $stmt->bindParam(':id_utilisateur', $_SESSION['utilisateur_id']);
        $stmt->bindParam(':id_cours', $id_cours);

        // Exécution de la requête
        $stmt->execute();

        echo "Le cours a été retiré de votre liste de cours suivis.";

        // Fermeture de la connexion
        $conn = null;

    } catch(PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
}

// Affichage des cours suivis par l'utilisateur
try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête SQL pour récupérer les cours suivis par l'utilisateur courant
    $sql = "SELECT c.id, c.titre, c.description_cours, c.duree_en_minute, c.matiere, c.date_creation, c.statut, c.image_url
            FROM cours c
            INNER JOIN cours_suivis cs ON c.id = cs.id_cours
            WHERE cs.id_utilisateur = :id_utilisateur";

    // Préparation de la requête
    $stmt = $conn->prepare($sql);

    // Liaison des paramètres
    $stmt->bindParam(':id_utilisateur', $_SESSION['utilisateur_id']);

    // Exécution de la requête
    $stmt->execute();

    // Afficher le nom de l'utilisateur connecté
    if (isset($_SESSION['nom'])) {
        echo "<p>Bonjour, " . htmlspecialchars($_SESSION['nom']) . "!</p>";
    }

    // Vérifier s'il y a des résultats
    if ($stmt->rowCount() > 0) {
        // Affichage des données
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<div style='border: 1px solid #ccc; padding: 10px; margin-bottom: 10px;'>";
            echo "<h3>" . htmlspecialchars($row['titre']) . "</h3>";
            echo "<p><strong>Description :</strong> " . htmlspecialchars($row['description_cours']) . "</p>";
            echo "<p><strong>Durée :</strong> " . $row['duree_en_minute'] . " minutes</p>";
            echo "<p><strong>Matière :</strong> " . htmlspecialchars($row['matiere']) . "</p>";
            echo "<p><strong>Date de création :</strong> " . $row['date_creation'] . "</p>";
            echo "<p><strong>Statut :</strong> " . htmlspecialchars($row['statut']) . "</p>";
            echo "<img src='" . htmlspecialchars($row['image_url']) . "' alt='Image du cours' style='max-width: 150px; max-height: 150px;'>";

            // Formulaire pour retirer le cours
            echo "<form method='post'>";
            echo "<input type='hidden' name='id_cours' value='" . $row['id'] . "'>";
            echo "<button type='submit' name='retirer_cours'>Retirer le cours</button>";
            echo "</form>";

            echo "</div>";
        }
    } else {
        echo "Vous n'avez aucun cours suivi pour le moment.";
    }

    // Fermer la connexion
    $conn = null;

} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
