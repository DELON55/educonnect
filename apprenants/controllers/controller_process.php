<?php 
session_start();

// Vérifier si la méthode de requête est POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier si les données attendues sont reçues
    if (isset($_POST["flashcard_id"], $_POST["answer"])) {
        // Récupérer les données de la session
        if (isset($_SESSION['current_flashcard'])) {
            $flashcard = $_SESSION['current_flashcard'];
            $expected_answer = $flashcard['answer'];
            $user_answer = trim($_POST["answer"]);
            
            // Vérifier la réponse
            if ($user_answer == $expected_answer) {
                // Réponse correcte
                $message = "Félicitations, votre réponse est correcte !";
            } else {
                // Réponse incorrecte
                $message = "Désolé, votre réponse est incorrecte. La réponse correcte est : $expected_answer";
                $retry = true; // Indicateur pour permettre à l'utilisateur de réessayer
            }
            
            // Afficher le message de réponse
            echo "<html><body>";
            echo "<h2>Réponse</h2>";
            echo "<p>$message</p>";
            
            // Bouton pour retourner à la liste des cartes
            echo '<a href="http://localhost/educonnect/apprenants/controllers/voir_flashcards.php">Retourner à la liste des cartes</a>';
            
            
            echo "</body></html>";
        } else {
            echo "Erreur : Aucune flashcard actuelle trouvée.";
        }
    } else {
        echo "Erreur : Données manquantes.";
    }
} else {
    echo "Erreur : Méthode de requête incorrecte. Seule la méthode POST est autorisée.";
}
?> 
