<?php

function recuperer_recompenses($id) {
    require "connexion_bdd.php";
    $requete = $db->prepare("SELECT * FROM apprenants_recompenses  
    INNER JOIN recompenses
    ON  apprenants_recompenses.apprenants_id =  recompenses.id 
    WHERE apprenants_id = ? ;
    ");

    $requete->execute(array($id));
    $resultat = $requete->fetchAll();
    return $resultat;
}