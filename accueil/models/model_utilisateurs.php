<?php
    function obtenirUtilisateurParEmail($email) {
        require_once "../models/model_connexion_bdd.php";
        $select_query = $db->prepare("SELECT id, nom, email, mot_de_passe, type_utilisateurs FROM utilisateurs WHERE email = ?");
        $select_query->execute([$email]);
        return $select_query->fetch();
    }

