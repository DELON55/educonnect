<?php
// Start output buffering
ob_start();

// Start the session
session_start();

// Include the database connection file
require_once 'C:/xampp/htdocs/educonnect/apprenants/models/co_base.php';

// Create a new instance of Database
$database = new Database();
$pdo = $database->getConnection();

// Check if the flashcard ID is passed via GET and is valid
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    // Redirect to the main page if the ID is invalid
    header("Location: /educonnect/apprenants/controllers/voir_flashcards.php");
    exit();
}

try {
    // Prepare and execute the SQL statement to fetch the specific flashcard
    $sql = "SELECT question, answer FROM revision WHERE flashcard_id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(":id", $id, PDO::PARAM_INT);
    $stmt->execute();
    $flashcard = $stmt->fetch(PDO::FETCH_ASSOC);

    // Check if the flashcard exists
    if (!$flashcard) {
        // Redirect to the main page if the flashcard does not exist
        header("Location: /educonnect/apprenants/controllers/voir_flashcards.php");
        exit();
    }

    // Store the current flashcard in the session for answer verification
    $_SESSION['current_flashcard'] = $flashcard;
} catch (PDOException $e) {
    // Handle database errors
    echo "Erreur : " . $e->getMessage();
    exit();
}

// End output buffering and flush output
ob_end_flush();
?>
