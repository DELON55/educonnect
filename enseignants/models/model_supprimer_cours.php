<?php

require_once "../../accueil/models/model_connexion_bdd.php";

function verifierCoursExiste($titre) {
    global $db;
    $stmt = $db->prepare('SELECT * FROM cours WHERE titre = ?');
    $stmt->execute([$titre]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

function supprimerCours($titre) {
    global $db;
    $cours = verifierCoursExiste($titre);

    if ($cours) {
        $deleteCours = $db->prepare('DELETE FROM cours WHERE titre = ?');
        $deleteCours->execute([$titre]);
        return "Le cours a bien été supprimé.";
    } else {
        return "Aucun cours trouvé avec ce titre.";
    }
}

?>