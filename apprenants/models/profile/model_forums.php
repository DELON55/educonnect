<?php
function recuperer_forums_informations ($id){

    require "connexion_bdd.php";
    $requete = $db->prepare("SELECT * 
    FROM utilisateurs_forums
    INNER JOIN forums
    ON utilisateurs_forums.forums_id = forums.id
    WHERE utilisateurs_id = ? ;
    ");

    $requete->execute(array($id));

   
   $resultats_forum = $requete->fetchAll();

    return $resultats_forum;
}