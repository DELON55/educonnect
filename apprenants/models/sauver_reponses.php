<?php
include 'bdd.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quiz_id = $_POST['quiz_id'];
    $answers = $_POST['answers'];

    try {
        $pdo->beginTransaction();

        foreach ($answers as $question_id => $answer_id) {
            $stmt = $pdo->prepare("INSERT INTO user_answers (quiz_id, question_id, answer_id) VALUES (:quiz_id, :question_id, :answer_id)");
            $stmt->bindParam(':quiz_id', $quiz_id);
            $stmt->bindParam(':question_id', $question_id);
            $stmt->bindParam(':answer_id', $answer_id);
            $stmt->execute();
        }

        $pdo->commit();
        echo "Vos réponses ont été enregistrées avec succès.";
        // Redirection vers une page de résultats ou afficher un message de succès
        header("Location: resultat_quiz.php?quiz_id=" . $quiz_id);
        exit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Erreur : " . $e->getMessage();
    }
}
?>
