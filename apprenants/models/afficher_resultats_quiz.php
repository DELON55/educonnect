<?php
// Inclusion du fichier de connexion à la base de données
include 'bdd.php';

try {
    // Récupérer l'ID du quiz à afficher (vous devez le définir selon votre logique d'application)
    $quiz_id = $_GET['quiz_id']; // Assurez-vous de sécuriser cette variable en pratique

    // Requête SQL pour récupérer les résultats du quiz
    $sql = "SELECT qa.id, q.titre AS quiz_titre, qq.question, qa.answer, qa.is_correct
            FROM quiz_answers_results qa
            INNER JOIN quiz_questions qq ON qa.question_id = qq.id
            INNER JOIN quiz q ON qa.quiz_id = q.id
            WHERE qa.quiz_id = :quiz_id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':quiz_id', $quiz_id, PDO::PARAM_INT);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Affichage des résultats
    if ($stmt->rowCount() > 0) {
        echo "<h2>Résultats du quiz</h2>";
        echo "<p>Voici les résultats pour le quiz ID $quiz_id :</p>";
        echo "<ul>";
        foreach ($results as $result) {
            $question = $result['question'];
            $answer = $result['answer'];
            $is_correct = $result['is_correct'] ? "Correcte" : "Incorrecte";
            echo "<li><strong>$question :</strong> Réponse choisie : $answer ($is_correct)</li>";
        }
        echo "</ul>";
    } else {
        echo "Aucun résultat trouvé pour le quiz ID $quiz_id.";
    }

} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
?>
