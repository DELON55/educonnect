<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <title>EduConnect - Flashcards</title>
</head>
<body>
    <div class="header">
        <h1>Flashcards de Révision</h1>
    </div>
    <?php
    $active = "revision";
    include_once "../../accueil/views/apprenant_header.php";
    ?>
    <div class="container">
        <?php
        if (isset($_SESSION['nom'])) {
            echo "<header><h1>Bonjour, " . htmlspecialchars($_SESSION['nom']) . "!</h1></header>";
        }

        if (isset($flashcards) && count($flashcards) > 0) {
            echo "<ul class='flashcards'>";
            foreach ($flashcards as $flashcard) {
                echo "<li class='flashcard'>";
                echo "<h3>Question : " . htmlspecialchars($flashcard['question']) . "</h3>";
                echo "</li>";
            }
            echo "</ul>";
        } else {
            echo "Aucune flashcard trouvée.";
        }
        ?>
    </div>
</body>
</html>
