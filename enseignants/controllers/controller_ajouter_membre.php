<?php
require_once "../models/model_ajouter_membre.php";

$message = '';

if (isset($_POST['ajouter'])) {
    if (!empty($_POST['nom'])) {
        $nom = htmlspecialchars($_POST['nom']);

        try {
            // Vérifier si l'utilisateur existe dans la table utilisateurs
            $utilisateur = verifierUtilisateur($nom);

            if ($utilisateur) {
                $utilisateur_id = $utilisateur['id'];

                // Vérifier si l'utilisateur est déjà dans la table apprenants
                $apprenant = verifierApprenant($utilisateur_id);

                if ($apprenant) {
                    if ($apprenant['banni']) {
                        // Si l'utilisateur est banni, le réactiver
                        if (reactiverApprenant($utilisateur_id)) {
                            $message = "Le membre a été ajouter.";
                        } else {
                            $message = "Une erreur s'est produite lors de la réactivation du membre.";
                        }
                    } else {
                        $message = "Le membre existe déjà.";
                    }
                } else {
                    // Insérer le nouveau membre dans la table apprenants
                    if (ajouterMembre($utilisateur_id)) {
                        $message = "Le membre a bien été ajouté.";
                    } else {
                        $message = "Une erreur s'est produite lors de l'ajout du membre.";
                    }
                }
            } else {
                $message = "L'utilisateur n'existe pas.";
            }
        } catch (Exception $e) {
            $message = 'Erreur : ' . $e->getMessage();
        }
    } else {
        $message = "Veuillez compléter le champ nom.";
    }
}

include "../views/view_ajouter_membre.php";
?>
