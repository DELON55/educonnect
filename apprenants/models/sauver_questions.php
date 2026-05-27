<?php
include 'bdd.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $quiz_id = $_POST['quiz_id'];
    $questions = $_POST['questions'];

    try {
        $pdo->beginTransaction();

        foreach ($questions as $question) {
            $stmt = $pdo->prepare("INSERT INTO quiz_questions (quiz_id, question) VALUES (:quiz_id, :question)");
            $stmt->bindParam(':quiz_id', $quiz_id);
            $stmt->bindParam(':question', $question['question']);
            $stmt->execute();
            
            $question_id = $pdo->lastInsertId();
            
            foreach ($question['answers'] as $index => $answer) {
                $is_correct = ($index == $question['correct']) ? 1 : 0;
                $stmt = $pdo->prepare("INSERT INTO quiz_answers (question_id, answer, is_correct) VALUES (:question_id, :answer, :is_correct)");
                $stmt->bindParam(':question_id', $question_id);
                $stmt->bindParam(':answer', $answer['answer']);
                $stmt->bindParam(':is_correct', $is_correct);
                $stmt->execute();
            }
        }

        $pdo->commit();
        echo "Les questions ont été ajoutées avec succès.";
        // Redirection vers la liste des quiz ou afficher un message de succès
        header("Location: ../views/liste_quiz.php");
        exit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Erreur : " . $e->getMessage();
    }
}
?>
