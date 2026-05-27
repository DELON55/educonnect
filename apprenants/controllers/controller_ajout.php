<?php
ob_start(); // Démarre la mise en mémoire tampon de sortie

session_start();

// Inclure le fichier de connexion à la base de données
require_once 'C:\xampp\htdocs\educonnect\apprenants\models\co_base.php';

// Instance de la classe Database pour obtenir la connexion PDO
$database = new Database();
$pdo = $database->getConnection();

// Définir des variables et initialiser avec des valeurs vides
$question = $answer = '';
$question_err = $answer_err = '';

// Traitement du formulaire lorsqu'il est soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Valider la question
    if (empty(trim($_POST["question"]))) {
        $question_err = "Veuillez saisir la question.";
    } else {
        $question = trim($_POST["question"]);
    }

    // Valider la réponse
    if (empty(trim($_POST["answer"]))) {
        $answer_err = "Veuillez saisir la réponse.";
    } else {
        $answer = trim($_POST["answer"]);
    }

    // Vérifier s'il n'y a pas d'erreurs de validation
    if (empty($question_err) && empty($answer_err)) {
        try {
            // Préparer une instruction d'insertion SQL avec le nouveau nom de champ
            $sql = "INSERT INTO revision (question, answer) VALUES (:question, :answer)";
            
            if ($stmt = $pdo->prepare($sql)) {
                // Liaison des variables à l'instruction préparée en tant que paramètres
                $stmt->bindParam(":question", $question, PDO::PARAM_STR);
                $stmt->bindParam(":answer", $answer, PDO::PARAM_STR);
                
                // Exécuter l'instruction préparée
                if ($stmt->execute()) {
                    // Redirection vers la page principale après l'ajout
                    header("Location: http://localhost/educonnect/apprenants/controllers/voir_flashcards.php");
                    exit(); // Terminer le script après la redirection
                } else {
                    echo "Oops! Une erreur s'est produite. Veuillez réessayer plus tard.";
                }
            }
        } catch (PDOException $e) {
            echo "Erreur d'exécution de la requête: " . $e->getMessage();
        }
    }
    
    // Fermer l'instruction et la connexion
    unset($stmt);
    unset($pdo);
}

ob_end_flush(); // Vide le tampon de sortie et envoie la sortie mise en mémoire tampon
?>
