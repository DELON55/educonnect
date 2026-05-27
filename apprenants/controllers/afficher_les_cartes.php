<?php
include_once('../../accueil/models/model_connexion_bdd.php');
session_start();

$coursParPage = 3;
$pageActuelle = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($pageActuelle - 1) * $coursParPage;

$sql = "SELECT * FROM cours LIMIT :offset, :coursParPage";
try {
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->bindParam(':coursParPage', $coursParPage, PDO::PARAM_INT);
    $stmt->execute();

    if ($stmt !== false) {
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<div class='course-card'>";
            echo "<img src='" . htmlspecialchars($row["image_url"]) . "' alt='Image du cours'>";
            echo "<h3>" . htmlspecialchars($row["titre"]) . "</h3>";
            echo "<p>" . htmlspecialchars($row["description_cours"]) . "</p>";
            echo "<button>Suivre</button>";
            echo "</div>";
        }

        if ($stmt->rowCount() == $coursParPage) {
            $lienVersPlus = "?page=" . ($pageActuelle + 1);
            echo "<div class='button-container'>
                    <a href='$lienVersPlus'><button>Voir plus</button></a>
                </div>";
        }
    } else {
        echo "<p>Aucun cours disponible pour le moment.</p>";
    }
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
