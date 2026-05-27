<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/accueil_cours.css">
    <title>EduConnect - Accueil étudiant</title>
</head>
<body>
    <div class="header">
        <h1>Accueil étudiant</h1>
    </div>
    <?php
    $active = "accueil";
    include_once "../../accueil/views/apprenant_header.php";
    ?>
    <div class="container">
        <?php
        if (isset($_SESSION['nom'])) {
            echo "<header><h1>Bonjour, " . htmlspecialchars($_SESSION['nom']) . "!</h1></header>";
        }

        if (isset($message)) {
            echo "<p>" . htmlspecialchars($message) . "</p>";
        }

        if (count($courses) > 0) {
            foreach ($courses as $course) {
                echo "<div class='cours'>";
                echo "<h3>" . htmlspecialchars($course['titre']) . "</h3>";
               echo "<p><strong>Matière :</strong> " . htmlspecialchars($course['matiere']) . "</p>";
                echo "<p><strong>Statut :</strong> " . htmlspecialchars($course['statut']) . "</p>";
                echo "<img class='image-cours' src='" . htmlspecialchars($course['image_url']) . "' alt='Image du cours'>";
                echo "<p><a href='controller_page_lecons.php?id_cours=" . $course['id'] . "'>Voir les leçons</a></p>";
                echo "<form method='post'>";
                echo "<input type='hidden' name='id_cours' value='" . $course['id'] . "'>";
                echo "<button type='submit' name='suivre_cours'>Suivre le cours</button>";
                echo "</form>";
                echo "</div>";
            }
        } else {
            echo "Aucun cours trouvé.";
        }

        if ($totalPages > 1) {
            echo '<div class="pagination">';
            if ($currentPage > 1) {
                echo '<a href="?page=' . ($currentPage - 1) . '">&laquo; Précédent</a>';
            }
            for ($i = 1; $i <= $totalPages; $i++) {
                if ($i == $currentPage) {
                    echo '<span class="current-page">' . $i . '</span>';
                } else {
                    echo '<a href="?page=' . $i . '">' . $i . '</a>';
                }
            }
            if ($currentPage < $totalPages) {
                echo '<a href="?page=' . ($currentPage + 1) . '">Suivant &raquo;</a>';
            }
            echo '</div>';
        }
        ?>
    </div>
</body>
</html>
