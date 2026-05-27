<?php
include 'bdd.php';

try {
    $stmt = $pdo->query("SELECT * FROM quiz");
    $quizzes = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Choisir un Quiz</title>
</head>
<body>
    <h1>Choisir un Quiz</h1>
    <ul>
        <?php foreach ($quizzes as $quiz): ?>
            <li>
                <a href="voir_quiz.php?id=<?php echo $quiz['id']; ?>"><?php echo htmlspecialchars($quiz['titre']); ?></a>
                - <?php echo htmlspecialchars($quiz['description_quiz']); ?>
            </li>
        <?php endforeach; ?>
    </ul>
</body>
</html>
