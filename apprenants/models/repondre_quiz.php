<?php
include 'bdd.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quiz_id']) && isset($_POST['reponses'])) {
    $quiz_id = $_POST['quiz_id'];
    $user_answers = $_POST['reponses'];

    try {
        // Récupérer les informations sur le quiz spécifié
        $stmt = $pdo->prepare("SELECT * FROM quiz WHERE id = :quiz_id");
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        $quiz = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$quiz) {
            echo "Quiz non trouvé.";
            exit();
        }

        // Récupérer les questions associées à ce quiz depuis la table quiz_questions
        $stmt = $pdo->prepare("SELECT * FROM quiz_questions WHERE quiz_id = :quiz_id");
        $stmt->bindParam(':quiz_id', $quiz_id);
        $stmt->execute();
        $questions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $correct_answers = [];
        $total_questions = count($questions);
        $correct_count = 0;

        foreach ($questions as $question) {
            // Récupérer la réponse correcte pour chaque question
            $stmt = $pdo->prepare("SELECT * FROM quiz_answers WHERE question_id = :question_id AND is_correct = 1");
            $stmt->bindParam(':question_id', $question['id']);
            $stmt->execute();
            $correct_answer = $stmt->fetch(PDO::FETCH_ASSOC);

            $correct_answers[$question['id']] = $correct_answer;

            if (isset($user_answers[$question['id']]) && $user_answers[$question['id']] == $correct_answer['id']) {
                $correct_count++;
            }
        }

        $score = ($correct_count / $total_questions) * 100;
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
        exit();
    }
} else {
    echo "Données du quiz manquantes.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Résultats du Quiz : <?php echo isset($quiz['titre']) ? htmlspecialchars($quiz['titre']) : 'Quiz'; ?></title>
</head>
<body>
    <h1>Résultats du Quiz : <?php echo isset($quiz['titre']) ? htmlspecialchars($quiz['titre']) : 'Quiz'; ?></h1>
    <p><?php echo isset($quiz['description_quiz']) ? htmlspecialchars($quiz['description_quiz']) : ''; ?></p>

    <p>Votre score : <?php echo $correct_count; ?> / <?php echo $total_questions; ?> (<?php echo round($score, 2); ?>%)</p>

    <?php foreach ($questions as $question): ?>
        <fieldset>
            <legend><?php echo htmlspecialchars($question['question']); ?></legend>
            <?php
            $stmt = $pdo->prepare("SELECT * FROM quiz_answers WHERE question_id = :question_id");
            $stmt->bindParam(':question_id', $question['id']);
            $stmt->execute();
            $reponses = $stmt->fetchAll(PDO::FETCH_ASSOC);
            ?>

            <?php foreach ($reponses as $reponse): ?>
                <label>
                    <input type="radio" name="reponses[<?php echo $question['id']; ?>]" value="<?php echo $reponse['id']; ?>" disabled
                        <?php echo isset($user_answers[$question['id']]) && $user_answers[$question['id']] == $reponse['id'] ? 'checked' : ''; ?>
                        <?php echo $reponse['is_correct'] ? 'style="font-weight:bold;"' : ''; ?>>
                    <?php echo htmlspecialchars($reponse['answer']); ?> 
                </label><br>
            <?php endforeach; ?>

            <p>
                <?php if (isset($user_answers[$question['id']]) && $user_answers[$question['id']] == $correct_answers[$question['id']]['id']): ?>
                    <span style="color: green;">Bonne réponse</span>
                <?php else: ?>
                    <span style="color: red;">Mauvaise réponse</span> - La bonne réponse était : <?php echo htmlspecialchars($correct_answers[$question['id']]['answer']); ?>
                <?php endif; ?>
            </p>
        </fieldset>
    <?php endforeach; ?>
</body>
</html>
