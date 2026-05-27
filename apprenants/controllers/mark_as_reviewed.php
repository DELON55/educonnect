<?php
session_start();

if (!isset($_SESSION['type_utilisateurs']) || $_SESSION['type_utilisateurs'] !== 'apprenant') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_POST['revision_id'])) {
    header("Location: ../controllers/afficher_les_revision.php");
    exit;
}

require_once '../../accueil/models/model_connexion_bdd.php';
$db = obtenirConnexion();
$revision_id = (int)$_POST['revision_id'];
$utilisateur_id = (int)$_SESSION['utilisateur_id'];

try {
    $sql = "INSERT INTO revisions_suivies (utilisateur_id, revision_id) VALUES (:utilisateur_id, :revision_id)";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':utilisateur_id', $utilisateur_id, PDO::PARAM_INT);
    $stmt->bindParam(':revision_id', $revision_id, PDO::PARAM_INT);
    $stmt->execute();
    header("Location: ../controllers/afficher_les_revision.php");
    exit;
} catch (PDOException $e) {
    echo "Erreur : " . $e->getMessage();
}
