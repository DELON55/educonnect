<?php
require_once('../models/model_leçons.php');
require_once('../models/model_connexion_bdd.php');


if (!$db) {
    die("Erreur de connexion à la base de données");
}

// Récupération de l'ID de la leçon depuis l'URL
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$lecon = getLeconById($db, $id);

if (!$lecon) {
    die("Leçon non trouvée");
}

include('../views/view_lecon_detail.php');
