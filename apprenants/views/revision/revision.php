<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/bouton.css">
    <title>EduConnect - Révision</title>
</head>
<body>
    <div class="header">
        <h1>Révisions sur EduConnect</h1>
        </div>
    <?php
    session_start();
    $active = "revision";
    include_once "C:/xampp\htdocs/educonnect/accueil/views/apprenant_header.php";
    ?>
    <div class="content">
        <h2 class="section-title">Relisez vos cours</h2>
        <div class="courses-container">
       <?php
            if (count($courses) > 0) {
                // Affichage des cours
                foreach ($courses as $row) {
                    echo "<div class='card'>
                            <h2>" . htmlspecialchars($row["titre"]) . "</h2>
                            <a href='course_detail.php?id=" . htmlspecialchars($row["id"]) . "'>Lire le cours</a>
                        </div>";
                }
            } else {
                echo "<p>Aucun cours disponible pour le moment.</p>";
            }
            ?>

            
        </div>
        <h2 class="section-title">Autres méthodes de révision</h2>
        <div class="revision-methods-container">
       
        </div>
        <div class="button-container">
        <form>
            <button type="button" onclick="window.location.href='../controllers/controller_view_card.php'">Voir les Cartes</button>
            <button type="button" onclick="window.location.href='../controllers/ajouter_card.php'">Ajouter une carte</button>
            <button type="button" onclick="window.location.href='../controllers/ajouter_quiz.php'">Ajouter un quiz</button>
            <button type="button" onclick="window.location.href='../controllers/liste_quiz.php'">Voir la liste des Quiz</button>
        </form>
    </div>  
    </div>
 

</body>
</html>
