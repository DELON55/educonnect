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

<?php
$active = "lecons";
include_once "C:/xampp/htdocs/educonnect/accueil/views/apprenant_header.php";
?>

<div class="container">
    <?php
    // Afficher le nom de l'utilisateur connecté
    if (isset($_SESSION['nom'])) {
        echo "<header><h1>Bonjour, " . htmlspecialchars($_SESSION['nom']) . "!</h1></header>";
    }

    // Vérifier s'il y a des résultats
    if (sizeof($lecons) > 0) {
        echo "<h2>Toutes les leçons disponibles</h2>";
        $current_cours = null;
        foreach ($lecons as $lecon) {
            // Nouveau titre de cours
            if ($lecon['titre_cours'] !== $current_cours) {
                $current_cours = $lecon['titre_cours'];
                echo "<h3>Cours : " . htmlspecialchars($current_cours) . "</h3>";
            }

            // Affichage de la leçon
            echo "<div class='lecon'>";
            echo "<h4>" . htmlspecialchars($lecon['titre']) . "</h4>";
            echo "<p><strong>Description :</strong> " . htmlspecialchars($lecon['description_lecon']) . "</p>";
            echo "<p><strong>Ordre dans le cours :</strong> " . $lecon['ordre_dans_le_cours'] . "</p>";
            if (!empty($lecon['url_pdf'])) {
                echo "<p><a href='" . htmlspecialchars($lecon['url_pdf']) . "' target='_blank'>Télécharger le PDF</a></p>";
            }
            echo "</div>";
        }
    } else {
        echo "Aucune leçon trouvée.";
    }

    // Lien pour retourner à la liste des cours
    echo "<nav><a href='../controllers/controller_page_etudiant.php'>Retour aux cours</a></nav>";
    ?>
</div>
</body>
</html>
