<?php
require_once '../models/model_connexion_bdd.php';
require_once '../models/model_commentaires.php';
require_once '../models/model_leçons.php';
require_once '../models/model_cours.php';

class ControllerAfficherAccueil {
    private $model_lecon;
    private $model_commentaire;
    private $model_cours;

    public function __construct($model_lecon, $model_commentaire, $model_cours) {
        $this->model_lecon = $model_lecon;
        $this->model_commentaire = $model_commentaire;
        $this->model_cours = $model_cours;
    }
    public function index() {
        $lecons = $this->model_lecon->getPopularlecons();
        $commentaires = $this->model_commentaire->getUserCommentaires();
        
        // Vérifier si une recherche a été effectuée
        if (isset($_GET['query'])) {
            $query = $_GET['query'];
            $searchResults = $this->model_cours->rechercherCours($query);
        } else {
            $searchResults = [];
        }

        include '../views/view_accueil.php';

    }
}


// Initialiser les modèles et le contrôleur
$model_lecon = new model_lecon($db);
$model_commentaire = new model_Commentaire($db);
$model_cours = new model_cours($db);
$controller = new ControllerAfficherAccueil($model_lecon, $model_commentaire, $model_cours);

// Appeler la méthode index
$controller->index();


?>