<?php
function afficher_evaluations($db) {
    // Évaluations à venir
    $sqlAvenir = "SELECT * FROM evaluations WHERE date_debut > NOW()";
    try {
        $stmtAvenir = $db->query($sqlAvenir);
        if ($stmtAvenir->rowCount() > 0) {
            echo "<h2>Évaluations à venir</h2>";
            while ($row = $stmtAvenir->fetch(PDO::FETCH_ASSOC)) {
                afficher_evaluation($row);
            }
        } else {
            echo "<p>Aucune évaluation à venir.</p>";
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }


}

function afficher_evaluation($row) {
    echo "<div class='card'>";
    echo "<img src='" . $row["image_url"] . "' alt='Image de l'évaluation'>";
    echo "<h2>" . $row["titre"] . "</h2>";
    echo "<p>" . date("d M Y", strtotime($row["date_debut"])) . " : " . $row["type_eval"] . "</p>";
    echo "<button>Participer</button>";
    echo "</div>";
}

function getEvaluationsByUserId($userId, $type) {
    $database = new Database();
    $pdo = $database->getConnection();

    try {
        // Obtenir les évaluations
        if ($type === 'enseignant') {
            $stmt = $pdo->prepare("SELECT * FROM evaluations WHERE utilisateur_id = :userId");
            $stmt->bindParam(':userId', $userId, PDO::PARAM_INT);
        } else {
            $stmt = $pdo->prepare("SELECT * FROM evaluations");
        }

        $stmt->execute();
        $evaluations = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $evaluations;
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        return [];
    }
}

?>
