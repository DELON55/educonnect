<?php
function supprimer_forums ($id){

    require "connexion_bdd.php";
    $requete = $db->prepare("DELETE *
    FROM utilisateurs_forums
    INNER JOIN forums
    ON utilisateurs_forums.forums_id = forums.id
    WHERE forums_id = ? ;
    ");

    $requete->execute(array($id));

   
   $resultats_forum = $requete->fetchAll();

    return $resultats_forum;
}