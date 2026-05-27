<?php

require "../../models/profile/model_utilisateur.php";
require "../../models/profile/model_forums.php";
require "../../models/profile/model_rendus.php";
require "../../models/profile/model_recompenses.php";
require "../../models/profile/model_lecons.php";


if(!isset($_GET["profile"]) == false){
    exit;
};


session_start();



$resultats_utilisateurs = recuperer_utilisateur_informations($_SESSION['email']);
$forum = recuperer_forums_informations ($resultats_utilisateurs['id']);
$recompenses = recuperer_recompenses($resultats_utilisateurs['id']);
$rendus = recuperer_rendus($resultats_utilisateurs['id']);
$lecons = recuperer_lecons($resultats_utilisateurs['id']);









require "../../views/profile/view_accueil_profile.php";