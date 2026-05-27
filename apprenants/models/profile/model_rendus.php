<?php
function recuperer_rendus($id){
    require "connexion_bdd.php";
    $requete = $db->prepare("SELECT notations.note, utilisateurs.nom, utilisateurs.prenom, devoirs.titre, rendus.fk_apprenants, rendus.contenue
    FROM rendus
    INNER JOIN notations
        ON rendus.fk_notations = notations.id
    INNER JOIN devoirs
        ON rendus.fk_devoirs = devoirs.id 
    INNER JOIN utilisateurs
        ON notations.fk_enseignants = utilisateurs.id
        WHERE rendus.fk_apprenants = ? ;");

    $requete->execute(array($id));
    $resultats_rendus = $requete->fetchAll();
    return $resultats_rendus;
}