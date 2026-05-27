<?php

function recuperer_utilisateur_informations($id) {
    require "connexion_bdd.php";
    $requete = $db->prepare("SELECT * FROM utilisateurs WHERE email = ? ");
    $requete->execute(array($id));
    $resultat = $requete->fetch();
    return $resultat;
}