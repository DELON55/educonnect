<?php
session_start();
require_once "../models/model_utilisateurs.php";

// Vérifier la soumission du formulaire
if (!isset($_POST['email'], $_POST['mot_de_passe'], $_POST['Btn_connecter'])) {
    header("Location: ../../models/index.php");
    exit;
}

$email = $_POST['email'];
$mot_de_passe_saisi = md5($_POST['mot_de_passe']);

// Récupérer l'utilisateur par email
$resultat = obtenirUtilisateurParEmail($email);

// Vérifier si l'utilisateur existe
if (!$resultat) {
    $erreur = "Utilisateur non trouvé";
    require "../views/view_connexion.php";
    exit;
}

// Comparer les mots de passe
$mot_de_passe_stocke = $resultat['mot_de_passe'];

// Vérifier le mot de passe
if ($mot_de_passe_saisi !== $mot_de_passe_stocke) {
    $erreur = "Mot de passe incorrect";
    require "../views/view_connexion.php";
    exit;
}

// Attribuer les variables de session
$_SESSION['email'] = $resultat['email'];
$_SESSION['type_utilisateurs'] = $resultat['type_utilisateurs'];
$_SESSION['nom'] = $resultat['nom'];
$_SESSION['utilisateur_id'] = $resultat['id'];

// Redirection après une connexion réussie
if ($resultat['type_utilisateurs'] === 'apprenant') {
    header("Location: ../../apprenants/controllers/controller_page_etudiant.php");
    exit;
} elseif ($resultat['type_utilisateurs'] === 'enseignant') {
    header("Location: ../../enseignants/controllers/controller_page_enseignant.php");
    exit;
} else {
    // Redirection par défaut si le type d'utilisateur n'est pas géré
    header("Location: ../../models/index.php");
    exit;
}
?>
