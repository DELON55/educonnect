<?php

function recuperer_lecons($id) {
    require "connexion_bdd.php";
    $requete = $db->prepare("SELECT * FROM apprenants_lecons  
    INNER JOIN lecons
    ON  apprenants_lecons.lecons_id =  lecons.id 
    WHERE apprenants_id = ? ;
    ");

    $requete->execute(array($id));
    $resultat = $requete->fetchAll();
    return $resultat;
}