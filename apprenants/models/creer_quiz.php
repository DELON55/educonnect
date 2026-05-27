<?php
include 'bdd.php'; 



if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $difficulte = $_POST['difficulte'];
    $duree = $_POST['duree'];
    $nombre_questions = $_POST['nombre_questions'];

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO quiz (titre, date_creation, description_quiz, niveau_difficulte, duree_minute) VALUES (:titre, CURDATE(), :description, :difficulte, :duree)");
        $stmt->bindParam(':titre', $titre);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':difficulte', $difficulte);
        $stmt->bindParam(':duree', $duree);
        $stmt->execute();

        $quiz_id = $pdo->lastInsertId();

        $pdo->commit();

        // Rediriger vers la page pour ajouter des questions avec l'ID du quiz créé
        header("Location: ajouter_questions.php?quiz_id=" . $quiz_id . "&nombre_questions=" . $nombre_questions);
        exit();
    } catch (PDOException $e) {
        $pdo->rollBack();
        echo "Erreur : " . $e->getMessage();
    }
} else {
    echo "Méthode de requête non prise en charge.";
}
?>


